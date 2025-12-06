<?php

use App\Http\Controllers\Admin\BookingReportController;
use App\Http\Controllers\Auth\ParishionerAuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CancellationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReceiptController;
use App\Livewire\MerchandiseStore;
use App\Livewire\MyBookings;
use App\Livewire\Profile;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/home', [PublicController::class, 'home'])->name('home.page');
Route::get('/mass-schedule', [PublicController::class, 'massSchedule'])->name('mass-schedule');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/events', [PublicController::class, 'events'])->name('events');
Route::get('/church-gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/announcements', [PublicController::class, 'announcements'])->name('announcements');

// Serve gallery images
Route::get('/images/gallery/{filename}', [PublicController::class, 'serveGalleryImage'])->name('gallery.image');

// Authenticated parishioner routes (with email verification required)
Route::middleware(['auth:parishioner', 'ensure-parishioner-email-verified'])->group(function () {
    Route::get('/dashboard', [PublicController::class, 'dashboard'])->name('dashboard');
    Route::get('/book-sacrament', [BookingController::class, 'show'])->name('booking.form');
    Route::post('/book-sacrament', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-bookings', MyBookings::class)->name('my-bookings');
    Route::get('/store', MerchandiseStore::class)->name('store');
    Route::get('/profile', Profile::class)->name('profile');

    // API endpoint for sacrament config
    Route::get('/api/sacrament-config/{sacramentType}', [BookingController::class, 'getConfig'])->name('api.sacrament-config');
    Route::get('/api/sacrament-config-by-id/{id}', [\App\Http\Controllers\Api\SacramentConfigController::class, 'show'])->name('api.sacrament-config-by-id');

    // Receipt download
    Route::get('/booking/{bookingId}/receipt', [ReceiptController::class, 'downloadReceipt'])->name('booking.receipt.download');

    // Cancellation request (parishioner)
    Route::post('/booking/{booking}/request-cancellation', [CancellationController::class, 'requestCancellation'])->name('booking.request-cancellation');
});

// Parishioner authentication routes
Route::prefix('parishioner')->name('parishioner.')->group(function () {
    Route::get('/login', [ParishionerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [ParishionerAuthController::class, 'login']);

    Route::get('/register', [ParishionerAuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [ParishionerAuthController::class, 'register']);

    Route::post('/logout', [ParishionerAuthController::class, 'logout'])->name('logout');

    // Email verification routes
    Route::middleware(['auth:parishioner'])->group(function () {
        Route::get('/email/verify', [ParishionerAuthController::class, 'showVerifyEmailForm'])->name('verification.notice');
        Route::post('/email/verification-notification', [ParishionerAuthController::class, 'resendVerificationEmail'])
            ->middleware(['throttle:6,1'])
            ->name('verification.send');
    });
    Route::get('/email/verify/{id}/{hash}', [ParishionerAuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // Password reset routes
    Route::get('/password/forgot', [ParishionerAuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/password/email', [ParishionerAuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/password/reset/{token}', [ParishionerAuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset', [ParishionerAuthController::class, 'resetPassword'])->name('password.update');
});

// Admin reports (Filament panel uses its own auth, but we still protect this route)
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/admin/reports/bookings/monthly', [BookingReportController::class, 'monthly'])
        ->name('admin.bookings.monthly-report');
});
