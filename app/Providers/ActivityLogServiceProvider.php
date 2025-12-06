<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Inventory;
use App\Models\Parishioner;
use App\Models\User;
use App\Observers\ActivityObserver;
use Illuminate\Support\ServiceProvider;

class ActivityLogServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Register observers for models that should be logged
        $models = [
            User::class,
            Parishioner::class,
            Event::class,
            Announcement::class,
            Gallery::class,
            Inventory::class,
        ];

        foreach ($models as $model) {
            $model::observe(ActivityObserver::class);
        }

        // Log Filament actions
        $this->registerFilamentListeners();
        
        // Register authentication event listeners
        $this->registerAuthListeners();
    }
    
    protected function registerAuthListeners(): void
    {
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Login::class,
            [\App\Listeners\LogUserActions::class, 'handleLogin']
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Logout::class,
            [\App\Listeners\LogUserActions::class, 'handleLogout']
        );

        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Auth\Events\Registered::class,
            [\App\Listeners\LogUserActions::class, 'handleRegistered']
        );
    }

    protected function registerFilamentListeners(): void
    {
        // Listen to Filament events using Event facade
        \Illuminate\Support\Facades\Event::listen(
            \Filament\Events\RecordCreated::class,
            function ($event) {
                ActivityLog::record(
                    action: 'filament_created',
                    description: 'Created ' . class_basename($event->record) . ': ' . ($event->record->title ?? $event->record->name ?? ''),
                    subject: $event->record,
                    causer: auth()->user(),
                    properties: ['panel' => 'admin']
                );
            }
        );

        \Illuminate\Support\Facades\Event::listen(
            \Filament\Events\RecordUpdated::class,
            function ($event) {
                ActivityLog::record(
                    action: 'filament_updated',
                    description: 'Updated ' . class_basename($event->record) . ': ' . ($event->record->title ?? $event->record->name ?? ''),
                    subject: $event->record,
                    causer: auth()->user(),
                    properties: ['panel' => 'admin']
                );
            }
        );

        \Illuminate\Support\Facades\Event::listen(
            \Filament\Events\RecordDeleted::class,
            function ($event) {
                ActivityLog::record(
                    action: 'filament_deleted',
                    description: 'Deleted ' . class_basename($event->record),
                    subject: $event->record,
                    causer: auth()->user(),
                    properties: ['panel' => 'admin']
                );
            }
        );
    }
}



