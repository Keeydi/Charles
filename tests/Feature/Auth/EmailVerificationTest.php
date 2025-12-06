<?php

namespace Tests\Feature\Auth;

use App\Models\Parishioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected Parishioner $parishioner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
            'email_verified_at' => null,
        ]);
    }

    public function test_registration_redirects_to_verification_notice(): void
    {
        $response = $this->post(route('parishioner.register'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'newuser@example.com',
            'phone' => '09123456789',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'is_taga_langkaan' => true,
        ]);

        $response->assertRedirect(route('parishioner.verification.notice'));
        $this->assertDatabaseHas('parishioners', [
            'email' => 'newuser@example.com',
            'email_verified_at' => null,
        ]);
    }

    public function test_unverified_user_cannot_access_dashboard(): void
    {
        // Try to access dashboard without email verification
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('dashboard'));

        // Should redirect to verification notice
        $response->assertRedirect(route('parishioner.verification.notice'));
    }

    public function test_verified_user_can_access_dashboard(): void
    {
        // Mark email as verified
        $this->parishioner->markEmailAsVerified();

        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_unverified_user_cannot_access_booking_form(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('booking.form'));

        $response->assertRedirect(route('parishioner.verification.notice'));
    }

    public function test_unverified_user_cannot_access_my_bookings(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('my-bookings'));

        $response->assertRedirect(route('parishioner.verification.notice'));
    }

    public function test_unverified_user_cannot_access_profile(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('profile'));

        $response->assertRedirect(route('parishioner.verification.notice'));
    }

    public function test_unverified_user_cannot_access_store(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('store'));

        $response->assertRedirect(route('parishioner.verification.notice'));
    }

    public function test_show_verify_email_form_requires_authentication(): void
    {
        $response = $this->get(route('parishioner.verification.notice'));

        $response->assertRedirect(route('parishioner.login'));
    }

    public function test_show_verify_email_form_redirects_verified_users_to_dashboard(): void
    {
        $this->parishioner->markEmailAsVerified();

        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('parishioner.verification.notice'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_show_verify_email_form_displays_for_unverified_users(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('parishioner.verification.notice'));

        $response->assertStatus(200);
        $response->assertViewIs('auth.parishioner.verify-email');
    }

    public function test_email_can_be_verified_with_valid_hash(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->addHours(24),
            [
                'id' => $this->parishioner->id,
                'hash' => sha1($this->parishioner->getEmailForVerification()),
            ]
        );

        $response = $this->get($verificationUrl);

        $this->assertTrue($this->parishioner->fresh()->hasVerifiedEmail());
        $response->assertRedirect(route('dashboard'));
    }

    public function test_email_cannot_be_verified_with_invalid_hash(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->addHours(24),
            [
                'id' => $this->parishioner->id,
                'hash' => sha1('invalid-email'),
            ]
        );

        $this->get($verificationUrl)->assertForbidden();
        $this->assertFalse($this->parishioner->fresh()->hasVerifiedEmail());
    }

    public function test_already_verified_user_sees_message(): void
    {
        $this->parishioner->markEmailAsVerified();

        $verificationUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->addHours(24),
            [
                'id' => $this->parishioner->id,
                'hash' => sha1($this->parishioner->getEmailForVerification()),
            ]
        );

        $response = $this->get($verificationUrl);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('info', 'Email already verified.');
    }

    public function test_user_is_logged_in_after_email_verification(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->addHours(24),
            [
                'id' => $this->parishioner->id,
                'hash' => sha1($this->parishioner->getEmailForVerification()),
            ]
        );

        $this->get($verificationUrl);

        $this->assertAuthenticatedAs($this->parishioner, 'parishioner');
    }

    public function test_resend_verification_email_requires_authentication(): void
    {
        $response = $this->post(route('parishioner.verification.send'));

        $response->assertRedirect(route('parishioner.login'));
    }

    public function test_resend_verification_email_works_for_unverified_users(): void
    {
        // Reset the notification queue to track if email is sent
        \Illuminate\Support\Facades\Notification::fake();

        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->post(route('parishioner.verification.send'));

        $response->assertSessionHas('success');
        $response->assertStatus(302);
    }

    public function test_resend_verification_email_redirects_verified_users(): void
    {
        $this->parishioner->markEmailAsVerified();

        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->post(route('parishioner.verification.send'));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('info', 'Your email is already verified.');
    }

    public function test_verification_link_is_signed(): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->addHours(24),
            [
                'id' => $this->parishioner->id,
                'hash' => sha1($this->parishioner->getEmailForVerification()),
            ]
        );

        // Verify the URL contains signature
        $this->assertStringContainsString('signature=', $verificationUrl);
    }

    public function test_verification_link_expires(): void
    {
        // Create an expired URL
        $expiredUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->subHours(1),
            [
                'id' => $this->parishioner->id,
                'hash' => sha1($this->parishioner->getEmailForVerification()),
            ]
        );

        // Try to use it - should get invalid signature error
        $response = $this->get($expiredUrl);

        // Should be forbidden or return error
        $this->assertContains($response->status(), [403, 400]);
    }

    public function test_user_cannot_verify_another_users_email(): void
    {
        $otherParishioner = Parishioner::factory()->create([
            'email' => 'other@example.com',
            'email_verified_at' => null,
        ]);

        $verificationUrl = URL::temporarySignedRoute(
            'parishioner.verification.verify',
            now()->addHours(24),
            [
                'id' => $otherParishioner->id,
                'hash' => sha1($this->parishioner->getEmailForVerification()),
            ]
        );

        $this->get($verificationUrl)->assertForbidden();
        $this->assertFalse($otherParishioner->fresh()->hasVerifiedEmail());
    }
}
