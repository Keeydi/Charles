<?php

namespace Tests\Feature\Feature;

use App\Models\Parishioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ParishionerPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_form_displays(): void
    {
        $response = $this->get(route('parishioner.password.request'));

        $response->assertStatus(200);
        $response->assertSee('Reset Your Password');
    }

    public function test_password_reset_link_sent_successfully(): void
    {
        $parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
        ]);

        $response = $this->post(route('parishioner.password.email'), [
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status');

        // Verify token was created in database
        $this->assertTrue(
            DB::table('password_reset_tokens')->where('email', 'test@example.com')->exists()
        );
    }

    public function test_password_reset_link_not_sent_for_invalid_email(): void
    {
        $response = $this->post(route('parishioner.password.email'), [
            'email' => 'nonexistent@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_reset_password_form_displays_with_valid_token(): void
    {
        $parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
        ]);

        $token = Password::broker('parishioners')->createToken($parishioner);

        $response = $this->get(route('parishioner.password.reset', ['token' => $token, 'email' => 'test@example.com']));

        $response->assertStatus(200);
        $response->assertSee('Create New Password');
    }

    public function test_password_reset_successful_with_valid_token(): void
    {
        $parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('oldpassword'),
        ]);

        $token = Password::broker('parishioners')->createToken($parishioner);

        $response = $this->post(route('parishioner.password.update'), [
            'token' => $token,
            'email' => 'test@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect(route('parishioner.login'));
        $response->assertSessionHas('status');

        // Verify password was changed
        $parishioner->refresh();
        $this->assertTrue(Hash::check('newpassword123', $parishioner->password));
    }

    public function test_password_reset_fails_with_invalid_token(): void
    {
        $response = $this->post(route('parishioner.password.update'), [
            'token' => 'invalid-token',
            'email' => 'test@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_password_reset_fails_with_mismatched_passwords(): void
    {
        $parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
        ]);

        $token = Password::broker('parishioners')->createToken($parishioner);

        $response = $this->post(route('parishioner.password.update'), [
            'token' => $token,
            'email' => 'test@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'differentpassword123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_password_reset_fails_with_short_password(): void
    {
        $parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
        ]);

        $token = Password::broker('parishioners')->createToken($parishioner);

        $response = $this->post(route('parishioner.password.update'), [
            'token' => $token,
            'email' => 'test@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_parishioner_can_login_with_reset_password(): void
    {
        $parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('oldpassword'),
        ]);

        $token = Password::broker('parishioners')->createToken($parishioner);

        // Reset password
        $this->post(route('parishioner.password.update'), [
            'token' => $token,
            'email' => 'test@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        // Try logging in with new password
        $response = $this->post(route('parishioner.login'), [
            'email' => 'test@example.com',
            'password' => 'newpassword123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated('parishioner');
    }
}
