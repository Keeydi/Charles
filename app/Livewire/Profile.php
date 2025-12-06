<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Profile extends Component
{
    public $first_name;

    public $middle_name;

    public $last_name;

    public $email;

    public $phone;

    public $address;

    public $is_taga_langkaan;

    public $current_password;

    public $new_password;

    public $new_password_confirmation;

    public function mount(): void
    {
        $user = auth('parishioner')->user();
        $this->first_name = $user->first_name;
        $this->middle_name = $user->middle_name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->address = $user->address;
        $this->is_taga_langkaan = $user->is_taga_langkaan;
    }

    public function updateProfile(): void
    {
        $user = auth('parishioner')->user();

        $validated = $this->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('parishioners')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $user->update($validated);

        session()->flash('success', 'Profile updated successfully!');
        $this->dispatch('profile-updated');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth('parishioner')->user();

        if (! Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The current password is incorrect.');

            return;
        }

        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        session()->flash('success', 'Password updated successfully!');
    }

    public function render()
    {
        return view('livewire.profile')->layout('components.layouts.app', ['title' => 'My Profile']);
    }
}
