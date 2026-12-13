<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Runs against the local database inside a transaction that is rolled back. */
class ActivityLogTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $admin = User::where('user_type_id', 1)->get()->first(fn(User $u) => $u->can('read_activity_log') && $u->can('delete_activity_log'));
        if (!$admin) {
            $this->markTestSkipped('Needs an admin who may read and delete the activity log.');
        }
        $this->admin = $admin;
    }

    private function path(string $name, array $params = []): string
    {
        return preg_replace('#^/tuhin/newtelemedicine#', '', route($name, $params, false));
    }

    private function rows(array $query = []): array
    {
        app()->forgetInstance('datatables.request');

        return $this->actingAs($this->admin)->withHeaders(['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'])
            ->get($this->path('activity_log') . '?' . http_build_query(array_merge(['draw' => 1, 'start' => 0, 'length' => 500], $query)))
            ->assertOk()->json();
    }

    private function log(array $values): int
    {
        return DB::table('activity_log')->insertGetId(array_merge([
            'log_name' => 'Test', 'description' => 'test entry', 'event' => 'updated',
            'subject_type' => 'App\\Models\\User', 'subject_id' => 1, 'causer_type' => 'App\\Models\\User',
            'causer_id' => $this->admin->id, 'properties' => '[]', 'created_at' => now(), 'updated_at' => now(),
        ], $values));
    }

    public function test_a_log_without_a_user_no_longer_breaks_the_list(): void
    {
        // A system entry and one by a user who no longer exists: these used to stop the whole list loading
        $system = $this->log(['causer_id' => null, 'causer_type' => null, 'description' => 'system entry']);
        $gone = $this->log(['causer_id' => 99999999, 'description' => 'deleted user entry']);

        $json = $this->rows();
        $this->assertArrayNotHasKey('error', $json);
        $this->assertSame(DB::table('activity_log')->count(), $json['recordsTotal']);

        $byId = collect($json['data'])->keyBy('id');
        $this->assertSame('System', $byId[$system]['done_by']);
        $this->assertStringContainsString('#99999999', $byId[$gone]['done_by']);
    }

    public function test_changes_list_what_changed_and_hide_secrets(): void
    {
        $id = $this->log(['properties' => json_encode([
            'attributes' => ['name' => 'New name', 'phone' => '017', 'password' => 'hash-new', 'updated_at' => 'x'],
            'old' => ['name' => 'Old name', 'phone' => '017', 'password' => 'hash-old', 'updated_at' => 'y'],
        ])]);

        $changes = collect($this->rows()['data'])->firstWhere('id', $id)['changes'];

        $this->assertStringContainsString('1 field', $changes, 'only the name changed');
        $this->assertStringContainsString('Old name', $changes);
        $this->assertStringContainsString('New name', $changes);
        $this->assertStringNotContainsString('hash-', $changes, 'passwords are never shown');
        $this->assertStringNotContainsString('phone', $changes, 'unchanged fields are left out');
    }

    public function test_filters_and_search_work(): void
    {
        $created = $this->log(['event' => 'created', 'created_at' => '2001-02-03 10:00:00']);
        $this->log(['event' => 'updated', 'created_at' => '2001-02-04 10:00:00']);

        $ids = fn(array $q) => collect($this->rows($q)['data'])->pluck('id');

        // the date range has dashes inside the dates and between them
        $this->assertCount(2, $ids(['log_date' => '2001-02-03 - 2001-02-04']));
        $this->assertEquals([$created], $ids(['log_date' => '2001-02-03 - 2001-02-04', 'event' => 'created'])->all());
        $this->assertTrue($ids(['user_name' => $this->admin->id])->contains($created));

        // searching by who did it
        $found = $ids(['search' => ['value' => $this->admin->full_name, 'regex' => 'false'],
            'columns' => [['data' => 'done_by', 'name' => 'done_by', 'searchable' => 'true', 'orderable' => 'false', 'search' => ['value' => '', 'regex' => 'false']]]]);
        $this->assertTrue($found->contains($created));
    }

    public function test_deleting_one_or_many(): void
    {
        $one = $this->log([]);
        [$a, $b] = [$this->log([]), $this->log([])];

        $this->actingAs($this->admin)->delete($this->path('activity_log_destroy', ['id' => $one]))->assertJson(['status' => true]);
        $this->assertNull(DB::table('activity_log')->find($one));

        $this->actingAs($this->admin)->delete($this->path('multiple_delete_activity_log'), ['ids' => "$a,$b"])->assertJson(['status' => true]);
        $this->assertSame(0, DB::table('activity_log')->whereIn('id', [$a, $b])->count());

        $this->actingAs($this->admin)->delete($this->path('multiple_delete_activity_log'), ['ids' => ''])->assertJson(['status' => false]);
    }

    public function test_reading_and_deleting_need_their_permission(): void
    {
        $user = User::where('user_type_id', '!=', 1)->get()->first(fn(User $u) => !$u->can('read_activity_log') && !$u->can('delete_activity_log'));
        if (!$user) {
            $this->markTestSkipped('Needs a user without activity log permissions.');
        }
        $id = $this->log([]);

        $this->actingAs($user)->get($this->path('activity_log'))->assertForbidden();
        $this->actingAs($user)->delete($this->path('activity_log_destroy', ['id' => $id]))->assertForbidden();
        $this->actingAs($user)->delete($this->path('multiple_delete_activity_log'), ['ids' => (string) $id])->assertForbidden();
        $this->assertNotNull(DB::table('activity_log')->find($id));
    }
}
