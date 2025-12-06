<?php

namespace Tests\Feature\Feature;

use App\Helpers\SettingsHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactPhoneEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_displays(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('Contact Us');
    }

    public function test_contact_page_has_phone_link(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('tel:');
        $response->assertSee('Call Us Now');
    }

    public function test_contact_page_has_email_link(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('mailto:');
        $response->assertSee('Send Email');
    }

    public function test_settings_helper_returns_phone_with_fallback(): void
    {
        // When phone is not set, should return default
        $churchInfo = SettingsHelper::getChurchInfo();

        $this->assertNotEmpty($churchInfo['phone']);
        $this->assertEquals('+63 46 416 2345', $churchInfo['phone']);
    }

    public function test_settings_helper_returns_email_with_fallback(): void
    {
        // When email is not set, should return default
        $churchInfo = SettingsHelper::getChurchInfo();

        $this->assertNotEmpty($churchInfo['email']);
        $this->assertEquals('contact@saintpaulparish.ph', $churchInfo['email']);
    }

    public function test_contact_page_displays_phone_number(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        // Should display the phone number on the page
        $response->assertSee('+63 46 416 2345');
    }

    public function test_contact_page_displays_email(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        // Should display the email on the page
        $response->assertSee('contact@saintpaulparish.ph');
    }

    public function test_phone_link_has_valid_href(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('tel:+63 46 416 2345');
    }

    public function test_email_link_has_valid_href(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        $response->assertSee('mailto:contact@saintpaulparish.ph');
    }

    public function test_emergency_phone_link_works(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        // Should have emergency phone link
        $response->assertSee('tel:');
    }

    public function test_emergency_email_link_works(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200);
        // Should have emergency email link
        $response->assertSee('mailto:');
    }
}
