<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_forms_are_available(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Remember me')
            ->assertSee(route('password.request'))
            ->assertSee(route('register'));

        $this->get(route('register'))->assertOk()->assertSee('name="name"', false);
        $this->get(route('password.request'))->assertOk()->assertSee('name="email"', false);
        $this->get(route('password.reset', ['token' => 'test-token']))
            ->assertOk()
            ->assertSee('name="token"', false);
    }

    public function test_user_can_log_in_with_remember_me(): void
    {
        $user = User::factory()->create([
            'email' => 'person@example.com',
            'password' => 'secret-password',
        ]);

        $this->post(route('login'), [
            'email' => 'person@example.com',
            'password' => 'secret-password',
            'remember' => '1',
        ])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_returns_an_email_error(): void
    {
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'person@example.com',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_user_can_sign_up(): void
    {
        Role::create([
            'name' => 'Public User',
            'guard_name' => 'web',
        ]);

        $this->post(route('register'), [
            'name' => 'New User',
            'email' => 'new-user@example.com',
            'password' => 'strong-password',
            'password_confirmation' => 'strong-password',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'new-user@example.com',
        ]);
        $this->assertAuthenticated();
    }

    public function test_user_can_request_a_password_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), [
            'email' => $user->email,
        ])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_user_can_reset_their_password(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.store'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-strong-password',
            'password_confirmation' => 'new-strong-password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-strong-password', $user->fresh()->password));
    }
}
