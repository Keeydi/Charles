<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityObserver
{
    /**
     * Handle the Model "created" event.
     */
    public function created(Model $model): void
    {
        $this->logActivity('created', $model, 'Created ' . class_basename($model));
    }

    /**
     * Handle the Model "updated" event.
     */
    public function updated(Model $model): void
    {
        $this->logActivity('updated', $model, 'Updated ' . class_basename($model));
    }

    /**
     * Handle the Model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->logActivity('deleted', $model, 'Deleted ' . class_basename($model));
    }

    /**
     * Handle the Model "restored" event.
     */
    public function restored(Model $model): void
    {
        $this->logActivity('restored', $model, 'Restored ' . class_basename($model));
    }

    /**
     * Handle the Model "force deleted" event.
     */
    public function forceDeleted(Model $model): void
    {
        $this->logActivity('force_deleted', $model, 'Force deleted ' . class_basename($model));
    }

    protected function logActivity(string $action, Model $model, string $description): void
    {
        $user = auth()->user() ?? auth()->guard('parishioner')->user();
        
        $properties = [
            'model' => get_class($model),
            'model_id' => $model->getKey(),
        ];

        // Add model-specific properties
        if (method_exists($model, 'getTitleAttribute') || isset($model->title)) {
            $properties['title'] = $model->title ?? $model->name ?? null;
        }

        ActivityLog::record(
            action: $action,
            description: $description . ($properties['title'] ?? ''),
            subject: $model,
            causer: $user,
            properties: $properties
        );
    }
}



