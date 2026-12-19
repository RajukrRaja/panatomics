<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_admin_routes_redirect_to_dedicated_sign_in(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Administrator sign-in')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_active_administrator_can_sign_in_and_out(): void
    {
        $admin = User::factory()->create(['role'=>'admin', 'status'=>'active']);
        $this->post('/admin/login', ['email'=>$admin->email, 'password'=>'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
        $this->get('/admin/dashboard')->assertOk();
        $this->post('/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_client_credentials_do_not_grant_admin_access(): void
    {
        $client = User::factory()->create(['role'=>'client','status'=>'active']);
        $this->from('/admin/login')->post('/admin/login', ['email'=>$client->email, 'password'=>'password'])
            ->assertRedirect('/admin/login')->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->actingAs($client)->get('/admin/dashboard')->assertForbidden();
        $this->get('/admin/login')->assertOk()->assertSee('Sign out before attempting administrator access');
    }

    public function test_admin_signin_is_throttled(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->from('/admin/login')->post('/admin/login', ['email'=>'invalid@example.com','password'=>'invalid'])
                ->assertRedirect('/admin/login');
        }
        $this->post('/admin/login', ['email'=>'invalid@example.com','password'=>'invalid'])->assertStatus(429);
        $this->assertGuest();
    }
}
