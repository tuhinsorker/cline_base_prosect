<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/** Sign-in is at /login. Runs against the local database inside a transaction. */
class LoginTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'http://localhost']);
        URL::forceRootUrl('http://localhost');
    }

    public function test_the_adminlogin_address_is_gone(): void
    {
        $this->get('/adminlogin')->assertNotFound();
    }

    public function test_the_sign_in_page_is_at_login(): void
    {
        $this->assertSame('http://localhost/login', route('login'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('action="http://localhost/login"', false);
    }

    public function test_signing_in_at_login(): void
    {
        $user = User::where('user_type_id', 1)->where('is_active', 1)->first();
        if (!$user) {
            $this->markTestSkipped('Needs an active admin user.');
        }
        $user->forceFill(['password' => Hash::make('Secret#12345')])->save();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect()
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'Secret#12345'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('http://localhost/login');
    }
}
