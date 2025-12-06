<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function ($schedule) {
        // Schedule the command to reject pending bookings every hour
        $schedule->command('bookings:reject-pending', ['--hours' => '24'])
            ->hourly()
            ->withoutOverlapping()
            ->onSuccess(function () {
                \Illuminate\Support\Facades\Log::info('Automatically rejected pending bookings task completed successfully');
            })
            ->onFailure(function () {
                \Illuminate\Support\Facades\Log::error('Automatically rejected pending bookings task failed');
            });
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'ensure-parishioner-email-verified' => \App\Http\Middleware\EnsureParishionerEmailIsVerified::class,
            'log.activity' => \App\Http\Middleware\LogActivity::class,
        ]);
        
        // Add activity logging middleware to web routes
        $middleware->web(append: [
            \App\Http\Middleware\LogActivity::class,
        ]);

        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('admin*')) {
                return route('filament.admin.auth.login');
            }

            return route('parishioner.login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle authentication exceptions
        $exceptions->render(function (AuthenticationException $e, Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // Redirect to appropriate login page based on guard
            if ($request->is('admin*')) {
                return redirect()->route('filament.admin.auth.login');
            }

            return redirect()->route('parishioner.login');
        });

        // Handle token mismatch (session expiration)
        $exceptions->render(function (Illuminate\Session\TokenMismatchException $e, Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session expired. Please refresh the page.',
                ], 419);
            }

            // Redirect to login for session expiration
            return redirect()->route('parishioner.login')->with('error', 'Your session has expired. Please login again.');
        });
    })->create();
