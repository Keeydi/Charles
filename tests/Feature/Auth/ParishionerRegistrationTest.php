<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParishionerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function validRegistrationData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'email' => 'juan@example.com',
            'phone' => '09123456789',
            'address' => '123 Main Street',
            'date_of_birth' => '1990-01-15',
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
            'is_taga_langkaan' => true,
        ], $overrides);
    }

    public function test_registration_page_is_accessible(): void
    {
        $response = $this->get(route('parishioner.register'));

        $response->assertStatus(200);
    }

    public function test_successful_registration_with_valid_data(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData());

        $response->assertRedirect(route('parishioner.verification.notice'));
        $this->assertDatabaseHas('parishioners', [
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'email' => 'juan@example.com',
            'is_active' => true,
            'email_verified_at' => null,
        ]);
    }

    public function test_first_name_rejects_numbers(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'first_name' => 'Juan123',
        ]));

        $response->assertSessionHasErrors('first_name');
    }

    public function test_first_name_rejects_special_characters(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'first_name' => 'Juan@#$',
        ]));

        $response->assertSessionHasErrors('first_name');
    }

    public function test_last_name_rejects_numbers(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'last_name' => 'Dela Cruz123',
        ]));

        $response->assertSessionHasErrors('last_name');
    }

    public function test_last_name_rejects_special_characters(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'last_name' => 'Dela-Cruz!',
        ]));

        $response->assertSessionHasErrors('last_name');
    }

    public function test_first_name_accepts_spaces(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'first_name' => 'Mary Grace',
        ]));

        $response->assertRedirect(route('parishioner.verification.notice'));
        $this->assertDatabaseHas('parishioners', [
            'first_name' => 'Mary Grace',
        ]);
    }

    public function test_phone_rejects_exceeding_max_length(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'phone' => '09123456789012345678901', // 23 characters
        ]));

        $response->assertSessionHasErrors('phone');
    }

    public function test_phone_rejects_invalid_characters(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'phone' => '0912345abcd',
        ]));

        $response->assertSessionHasErrors('phone');
    }

    public function test_phone_accepts_valid_formats(): void
    {
        $validPhones = [
            '09123456789',
            '+63 9123456789',
            '0912 3456 789',
            '(+63)9123456',
        ];

        foreach ($validPhones as $phone) {
            $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
                'phone' => $phone,
                'email' => 'test'.rand(1000, 9999).'@example.com',
            ]));

            $response->assertRedirect(route('parishioner.verification.notice'));
        }
    }

    public function test_date_of_birth_rejects_future_dates(): void
    {
        $futureDate = now()->addDay()->toDateString();

        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'date_of_birth' => $futureDate,
        ]));

        $response->assertSessionHasErrors('date_of_birth');
    }

    public function test_date_of_birth_rejects_today(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'date_of_birth' => now()->toDateString(),
        ]));

        $response->assertSessionHasErrors('date_of_birth');
    }

    public function test_date_of_birth_accepts_past_dates(): void
    {
        $pastDate = now()->subYears(30)->toDateString();

        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'date_of_birth' => $pastDate,
        ]));

        $response->assertRedirect(route('parishioner.verification.notice'));
        $this->assertDatabaseHas('parishioners', [
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
        ]);
    }

    public function test_date_of_birth_rejects_invalid_format(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'date_of_birth' => 'not-a-date',
        ]));

        $response->assertSessionHasErrors('date_of_birth');
    }

    public function test_email_must_be_unique(): void
    {
        $this->post(route('parishioner.register'), $this->validRegistrationData([
            'email' => 'duplicate@example.com',
        ]));

        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'email' => 'duplicate@example.com',
        ]));

        $response->assertSessionHasErrors('email');
    }

    public function test_email_must_be_valid(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'email' => 'invalid-email',
        ]));

        $response->assertSessionHasErrors('email');
    }

    public function test_password_must_be_at_least_eight_characters(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'password' => 'Pass123',
            'password_confirmation' => 'Pass123',
        ]));

        $response->assertSessionHasErrors('password');
    }

    public function test_password_confirmation_must_match(): void
    {
        $response = $this->post(route('parishioner.register'), $this->validRegistrationData([
            'password' => 'SecurePassword123',
            'password_confirmation' => 'DifferentPassword123',
        ]));

        $response->assertSessionHasErrors('password');
    }

    public function test_required_fields_are_validated(): void
    {
        $response = $this->post(route('parishioner.register'), [
            'first_name' => '',
            'last_name' => '',
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'email', 'password']);
    }
}
