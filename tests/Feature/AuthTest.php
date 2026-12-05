<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_always_creates_a_regular_user_even_if_role_is_submitted(): void
    {
        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'budi@example.test')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertFalse($user->isAdmin());
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validates_input(): void
    {
        User::factory()->create(['email' => 'ada@example.test']);

        $this->post('/register', [
            'name' => '',
            'email' => 'ada@example.test',
            'password' => 'pendek',
            'password_confirmation' => 'beda',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_admin_is_redirected_to_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@example.test']);

        $this->post('/login', ['email' => 'admin@example.test', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_regular_user_is_redirected_to_home_after_login(): void
    {
        User::factory()->create(['email' => 'user@example.test']);

        $this->post('/login', ['email' => 'user@example.test', 'password' => 'password'])
            ->assertRedirect(route('home'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'user@example.test']);

        $this->from('/login')
            ->post('/login', ['email' => 'user@example.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_requires_post_and_ends_the_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/logout')->assertStatus(405);
        $this->assertAuthenticatedAs($user);

        $this->actingAs($user)->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_authenticated_users_cannot_open_login_or_register(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect();
        $this->actingAs($user)->get('/register')->assertRedirect();
    }

    public function test_make_admin_command_promotes_an_existing_user(): void
    {
        $user = User::factory()->create(['email' => 'calon@example.test']);

        $this->artisan('apotek:make-admin', ['email' => 'calon@example.test'])->assertExitCode(0);

        $this->assertTrue($user->fresh()->isAdmin());
    }

    public function test_make_admin_command_fails_for_unknown_email(): void
    {
        $this->artisan('apotek:make-admin', ['email' => 'tidak@ada.test'])->assertExitCode(1);
    }
}
