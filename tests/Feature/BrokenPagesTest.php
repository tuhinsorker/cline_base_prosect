<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Every route has a controller method, and the main admin pages open. Local database, in a transaction. */
class BrokenPagesTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');
    }

    private function superAdmin(): User
    {
        $user = User::role('Super Admin')->where('is_active', 1)->first();
        if (!$user) {
            $this->markTestSkipped('Needs an active Super Admin (php artisan db:seed).');
        }

        return $user;
    }

    public function test_every_route_points_at_a_method_that_exists(): void
    {
        $broken = [];
        foreach (Route::getRoutes()->getRoutes() as $route) {
            $action = $route->getActionName();
            if (!str_contains($action, '@')) {
                continue;
            }
            [$class, $method] = explode('@', $action);
            if (!class_exists($class) || !method_exists($class, $method)) {
                $broken[] = implode('|', $route->methods()) . ' /' . $route->uri() . ' -> ' . $action;
            }
        }

        $this->assertSame([], $broken);
    }

    public function test_the_password_confirm_page_renders(): void
    {
        $this->actingAs($this->superAdmin())->get('/password/confirm')
            ->assertOk()
            ->assertSee('name="password"', false);
    }

    public function test_the_admin_pages_open_for_a_super_admin(): void
    {
        $this->actingAs($this->superAdmin());

        foreach (['/dashboard', '/profile', '/applications', '/currencies', '/countries', '/mails', '/sms',
                  '/role-list', '/role-add', '/user-list', '/menu-list', '/permission-list', '/user-types',
                  '/password-settings', '/activity-log', '/database-backup',
                  '/localize/language-list', '/localize/language-string-list'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
