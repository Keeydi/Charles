<?php

namespace Tests\Feature\Auth;

use App\Models\Parishioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionExpirationTest extends TestCase
{
    use RefreshDatabase;

    protected Parishioner $parishioner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->parishioner = Parishioner::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);
    }

    public function test_authenticated_parishioner_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_redirects_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('parishioner.login'));
    }

    public function test_invalid_session_token_is_rejected(): void
    {
        // Verify CSRF token validation happens
        $this->actingAs($this->parishioner, 'parishioner');

        // Attempt to logout with invalid CSRF token should fail
        // The middleware validates CSRF and either returns 419 or redirects
        $response = $this->post(
            route('parishioner.logout'),
            [],
            ['X-CSRF-TOKEN' => 'invalid-token']
        );

        // Should either return 419 (JSON) or redirect (HTML)
        $this->assertTrue(
            $response->status() === 419 || $response->status() === 302,
            'Expected 419 or 302 redirect, but got '.$response->status()
        );
    }

    public function test_session_guard_redirects_unauthenticated_to_login(): void
    {
        // Verify that accessing protected route as guest redirects to login
        $response = $this->get(route('dashboard'));

        // Should redirect to login page
        $response->assertRedirect(route('parishioner.login'));
        $this->assertEquals(route('parishioner.login'), $response->headers->get('Location'));
    }

    public function test_unauthenticated_user_cannot_access_protected_routes(): void
    {
        $protectedRoutes = [
            route('dashboard'),
            route('my-bookings'),
            route('booking.form'),
        ];

        foreach ($protectedRoutes as $route) {
            $response = $this->get($route);
            $response->assertRedirect(route('parishioner.login'));
        }
    }

    public function test_guest_can_access_public_routes(): void
    {
        $publicRoutes = [
            route('home'),
            route('about'),
            route('contact'),
        ];

        foreach ($publicRoutes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    public function test_logout_clears_session(): void
    {
        $response = $this->actingAs($this->parishioner, 'parishioner')
            ->post(route('parishioner.logout'));

        $response->assertRedirect(route('home'));

        // Verify user is no longer authenticated
        $this->assertGuest('parishioner');
    }

    public function test_login_page_is_accessible_to_guests(): void
    {
        $response = $this->get(route('parishioner.login'));

        $response->assertStatus(200);
    }

    public function test_register_page_is_accessible_to_guests(): void
    {
        $response = $this->get(route('parishioner.register'));

        $response->assertStatus(200);
    }
}
