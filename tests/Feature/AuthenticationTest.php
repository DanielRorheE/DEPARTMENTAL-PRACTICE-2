<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Email address or username')
            ->assertSee('Pickleball@123');
    }

    public function test_administrator_can_log_in_with_email(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.test',
            'username' => 'coach',
        ]);

        $this->post(route('login.attempt'), [
            'identity' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('equipment.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_administrator_can_log_in_with_username(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin2@example.test',
            'username' => 'coach2',
        ]);

        $this->post(route('login.attempt'), [
            'identity' => $admin->username,
            'password' => 'password',
        ])->assertRedirect(route('equipment.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_show_a_clear_error(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('login.attempt'), [
            'identity' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('identity');

        $this->assertGuest();
    }

    public function test_non_administrator_account_cannot_enter_the_admin_area(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.attempt'), [
            'identity' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('identity');

        $this->assertGuest();
    }

    public function test_guests_are_redirected_from_protected_pages(): void
    {
        $this->get(route('equipment.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_non_administrators_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('equipment.index'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create())
            ->get(route('reports.index'))
            ->assertForbidden();
    }

    public function test_logout_invalidates_the_session(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
