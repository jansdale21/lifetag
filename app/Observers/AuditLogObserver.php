<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogObserver
{
    /**
     * Handle the model "created" event.
     */
    public function created(Model $model): void
    {
        $this->logAudit($model, 'created');
    }

    /**
     * Handle the model "updated" event.
     */
    public function updated(Model $model): void
    {
        $this->logAudit($model, 'updated');
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        $this->logAudit($model, 'deleted');
    }

    /**
     * Log the audit trail
     */
    protected function logAudit(Model $model, string $action): void
    {
        // Skip logging for AuditLog and Notification models to prevent recursion
        if ($model instanceof AuditLog || $model instanceof \App\Models\Notification) {
            return;
        }

        $oldValues = $action === 'updated' ? $model->getOriginal() : null;
        $newValues = $action === 'deleted' ? null : $model->getAttributes();

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'description' => $this->generateDescription($model, $action),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Generate a human-readable description
     */
    protected function generateDescription(Model $model, string $action): string
    {
        $modelName = class_basename($model);
        $userName = auth()->user()?->name ?? 'System';

        return match ($action) {
            'created' => "{$userName} created {$modelName} #{$model->getKey()}",
            'updated' => "{$userName} updated {$modelName} #{$model->getKey()}",
            'deleted' => "{$userName} deleted {$modelName} #{$model->getKey()}",
            default => "{$userName} performed {$action} on {$modelName} #{$model->getKey()}",
        };
    }
}
