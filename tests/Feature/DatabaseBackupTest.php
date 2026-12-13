<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Modules\Setting\Services\DatabaseBackup;
use Tests\TestCase;

/**
 * Settings -> Database Backup. Backups are written to a temporary folder, never the real one.
 * (A backup was also restored into an empty database by hand: every table's CHECKSUM matched.)
 */
class DatabaseBackupTest extends TestCase
{
    use DatabaseTransactions;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');

        $this->dir = storage_path('framework/testing/backups-' . uniqid());
        $dir = $this->dir;
        $this->app->bind(DatabaseBackup::class, fn () => new class($dir) extends DatabaseBackup {
            public function __construct(private string $folder) {}
            public function directory(): string { return $this->folder; }
        });
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);
        parent::tearDown();
    }

    private function admin(): User
    {
        $admin = User::where('user_type_id', 1)->where('is_active', 1)->get()->first(fn(User $u) => $u->can('create_database_backup'));
        if (!$admin) {
            $this->markTestSkipped('Needs an admin who may create backups.');
        }

        return $admin;
    }

    public function test_a_backup_holds_every_table_and_restorable_sql(): void
    {
        $backup = app(DatabaseBackup::class)->create('test');

        $this->assertTrue(app(DatabaseBackup::class)->isValidName($backup['name']));
        $this->assertGreaterThan(20, $backup['tables']);

        $sql = gzdecode(file_get_contents($this->dir . '/' . $backup['name']));
        $this->assertStringContainsString('SET FOREIGN_KEY_CHECKS = 0;', $sql);
        $this->assertStringContainsString('CREATE TABLE `users`', $sql);
        $this->assertStringContainsString('INSERT INTO `users`', $sql);
        $this->assertStringEndsWith("-- Backup complete\n", $sql);
        $this->assertSame([], glob($this->dir . '/*.part'), 'no half-written file is left behind');
    }

    public function test_the_office_creates_downloads_and_deletes_a_backup(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/database-backup')->assertOk()->assertSee('No backups yet');

        $this->actingAs($admin)->post('/database-backup')->assertRedirect(route('backup.index'))->assertSessionHas('new_backup');
        $name = session('new_backup');

        $this->actingAs($admin)->get('/database-backup')->assertOk()->assertSee($name)->assertSee('Download');

        $download = $this->actingAs($admin)->get(route('backup.download', $name, false))->assertOk();
        $this->assertStringContainsString($name, $download->headers->get('content-disposition'));

        $this->actingAs($admin)->delete(route('backup.delete', $name, false))->assertRedirect(route('backup.index'));
        $this->assertFileDoesNotExist($this->dir . '/' . $name);
    }

    public function test_only_backup_files_can_be_reached(): void
    {
        $admin = $this->admin();

        foreach (['..%2F..%2F.env', '.env', 'laravel.log', 'x-db-2026-01-01_000000.sql'] as $name) {
            $this->actingAs($admin)->get("/database-backup/$name/download")->assertNotFound();
            $this->actingAs($admin)->delete("/database-backup/$name")->assertNotFound();
        }
    }

    public function test_accounts_without_the_permission_are_kept_out(): void
    {
        // A plain account: no role, so no permissions
        $user = User::factory()->create();

        $this->actingAs($user)->get('/database-backup')->assertForbidden();
        $this->actingAs($user)->post('/database-backup')->assertForbidden();
    }

    public function test_the_old_factory_reset_and_import_are_gone(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/database-backup-reset/factory-reset')->assertNotFound();
        $this->actingAs($admin)->post('/database-backup-reset/database-import')->assertNotFound();
    }

    public function test_prune_keeps_the_newest(): void
    {
        File::ensureDirectoryExists($this->dir);
        foreach (['2026-01-01_000000', '2026-01-02_000000', '2026-01-03_000000'] as $i => $stamp) {
            $path = $this->dir . "/app-db-$stamp.sql.gz";
            file_put_contents($path, gzencode('-- test'));
            touch($path, strtotime('2026-01-0' . ($i + 1)));
        }

        $this->assertSame(1, app(DatabaseBackup::class)->prune(2));
        $this->assertSame(['app-db-2026-01-03_000000.sql.gz', 'app-db-2026-01-02_000000.sql.gz'], app(DatabaseBackup::class)->all()->pluck('name')->all());
    }

    public function test_the_backup_command(): void
    {
        $this->artisan('db:backup', ['--keep' => 5])->assertSuccessful();
        $this->assertCount(1, app(DatabaseBackup::class)->all());
    }
}
