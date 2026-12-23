<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_and_login_with_valid_credentials(): void
    {
        $user = User::factory()->admin()->create(['password' => bcrypt('secret-password')]);

        $this->get('/login')->assertOk()->assertSee('Login Portal Pengelola');

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->admin()->create(['password' => bcrypt('secret-password')]);

        $this->from('/login')->post('/login', ['email' => 'admin@example.com', 'password' => 'wrong'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $this->actingAs(User::factory()->editor()->create());

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_login_attempts_are_throttled(): void
    {
        User::factory()->create(['password' => bcrypt('secret-password')]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'user@example.com', 'password' => 'wrong-password']);
        }

        $this->post('/login', ['email' => 'user@example.com', 'password' => 'wrong-password'])
            ->assertStatus(429);
    }

    public function test_guest_is_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
    }
}
