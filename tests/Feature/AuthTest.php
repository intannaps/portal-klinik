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

    public function test_editor_can_login_and_open_dashboard(): void
    {
        $editor = User::factory()->editor()->create(['password' => bcrypt('rahasia-editor')]);

        $this->post('/login', ['email' => $editor->email, 'password' => 'rahasia-editor'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_login_form_contains_csrf_token_and_uses_https_behind_https_proxy(): void
    {
        $response = $this->withHeader('X-Forwarded-Proto', 'https')->get('/login');

        $response->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('action="https://', false)
            ->assertDontSee('action="http://', false);
    }

    public function test_login_persists_session_in_database_driver(): void
    {
        config(['session.driver' => 'database']);
        $user = User::factory()->admin()->create(['password' => bcrypt('secret-password')]);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertGreaterThan(0, \Illuminate\Support\Facades\DB::table('sessions')->count());
    }

    public function test_guest_is_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get(route('admin.pengguna.index'))->assertRedirect(route('login'));
    }
}
