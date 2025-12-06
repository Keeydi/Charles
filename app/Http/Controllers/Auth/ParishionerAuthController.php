<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ParishionerRegisterRequest;
use App\Models\Parishioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class ParishionerAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.parishioner.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('parishioner')->attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ]);
    }

    public function showRegistrationForm()
    {
        return view('auth.parishioner.register');
    }

    public function register(ParishionerRegisterRequest $request)
    {
        try {
            \Log::info('Registration attempt started', $request->validated());

            $parishioner = Parishioner::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone ?? null,
                'address' => $request->address ?? null,
                'date_of_birth' => $request->date_of_birth ?? null,
                'password' => Hash::make($request->password),
                'is_taga_langkaan' => (bool) $request->input('is_taga_langkaan', false),
                'is_active' => true,
            ]);

            \Log::info('Parishioner created successfully', ['id' => $parishioner->id]);

            // Send email verification notification
            $parishioner->sendEmailVerificationNotification();

            \Log::info('Email verification sent to parishioner', ['id' => $parishioner->id]);

            return redirect()->route('parishioner.verification.notice')
                ->with('success', 'Registration successful! Please check your email to verify your account.');
        } catch (\Exception $e) {
            \Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['error' => 'Registration failed. Please try again.'])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('parishioner')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.parishioner.password.forgot');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker('parishioners')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', trans($status))
            : back()->withErrors(['email' => trans($status)]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.parishioner.password.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::broker('parishioners')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('parishioner.login')->with('status', trans($status))
            : back()->withErrors(['email' => [trans($status)]]);
    }

    public function showVerifyEmailForm(Request $request)
    {
        // If user is not authenticated, redirect to login
        if (! $request->user('parishioner')) {
            return redirect()->route('parishioner.login');
        }

        // If email is already verified, redirect to dashboard
        if ($request->user('parishioner')->hasVerifiedEmail()) {
            return redirect()->route('dashboard');
        }

        return view('auth.parishioner.verify-email');
    }

    public function verifyEmail(Request $request)
    {
        $parishioner = Parishioner::findOrFail($request->route('id'));

        // Verify the hash matches
        if (! hash_equals((string) $request->route('hash'), sha1($parishioner->getEmailForVerification()))) {
            throw new \Illuminate\Auth\Access\AuthorizationException;
        }

        // Check if email is already verified
        if ($parishioner->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('info', 'Email already verified.');
        }

        // Mark email as verified
        $parishioner->markEmailAsVerified();

        \Log::info('Email verified for parishioner', ['id' => $parishioner->id]);

        // Log the user in
        Auth::guard('parishioner')->login($parishioner);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Email verified successfully! Welcome to Saint Paul Parish Church!');
    }

    public function resendVerificationEmail(Request $request)
    {
        $parishioner = $request->user('parishioner');

        // Check if parishioner exists
        if (! $parishioner) {
            return back()->withErrors(['email' => 'You must be logged in to request a verification email.']);
        }

        // Check if email is already verified
        if ($parishioner->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('info', 'Your email is already verified.');
        }

        // Send verification email
        $parishioner->sendEmailVerificationNotification();

        \Log::info('Verification email resent to parishioner', ['id' => $parishioner->id]);

        return back()->with('success', 'Verification link sent! Check your email for the verification link.');
    }
}
