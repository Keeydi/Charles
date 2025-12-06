<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;

class LogUserActions
{
    /**
     * Handle user login events.
     */
    public function handleLogin(Login $event): void
    {
        $user = $event->user;
        $guard = $event->guard;
        
        ActivityLog::record(
            action: 'logged_in',
            description: 'Logged in to ' . ($guard === 'parishioner' ? 'Parishioner Portal' : 'Admin Panel'),
            causer: $user,
            properties: [
                'guard' => $guard,
                'ip' => request()->ip(),
            ]
        );
    }

    /**
     * Handle user logout events.
     */
    public function handleLogout(Logout $event): void
    {
        $user = $event->user;
        $guard = $event->guard ?? 'web';
        
        ActivityLog::record(
            action: 'logged_out',
            description: 'Logged out from ' . ($guard === 'parishioner' ? 'Parishioner Portal' : 'Admin Panel'),
            causer: $user,
            properties: [
                'guard' => $guard,
            ]
        );
    }

    /**
     * Handle user registration events.
     */
    public function handleRegistered(Registered $event): void
    {
        ActivityLog::record(
            action: 'registered',
            description: 'New user registration',
            causer: $event->user,
            properties: [
                'guard' => 'parishioner',
            ]
        );
    }
}



