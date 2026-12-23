<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->get(route('admin.pengguna.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_user_management_and_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))->assertOk()->assertSee($admin->email);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_editor_can_open_dashboard(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get(route('admin.dashboard'))->assertOk();
    }
}
