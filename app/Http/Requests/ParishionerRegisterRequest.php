<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParishionerRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'last_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:parishioners'],
            'phone' => ['nullable', 'string', 'max:15', function ($attribute, $value, $fail) {
                if ($value && ! preg_match('/^[0-9\+\-\(\)\s]+$/', $value)) {
                    $fail('Phone number can only contain numbers, spaces, and symbols (+, -, ()).');
                }
            }],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_taga_langkaan' => ['nullable', 'boolean'],
            'accepts_data_privacy' => ['accepted'],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'first_name.regex' => 'First name can only contain letters and spaces.',
            'first_name.max' => 'First name cannot exceed 255 characters.',

            'last_name.required' => 'Last name is required.',
            'last_name.regex' => 'Last name can only contain letters and spaces.',
            'last_name.max' => 'Last name cannot exceed 255 characters.',

            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email address cannot exceed 255 characters.',
            'email.unique' => 'This email address is already registered.',

            'phone.max' => 'Phone number cannot exceed 15 characters.',
            'phone.regex' => 'Phone number can only contain numbers, spaces, and symbols (+, -, ()).',

            'address.max' => 'Address cannot exceed 500 characters.',

            'date_of_birth.date' => 'Please enter a valid date of birth.',
            'date_of_birth.before' => 'Date of birth must be in the past.',

            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',

            'is_taga_langkaan.boolean' => 'The resident status must be true or false.',

            'accepts_data_privacy.accepted' => 'You must accept the Data Privacy Act (RA 10173) terms to register.',
        ];
    }
}
