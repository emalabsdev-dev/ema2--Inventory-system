<?php

declare(strict_types=1);

namespace App\Observers;

use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function created(Model $model): void
    {
        $this->auditLogService->log('model.created', $this->auditLogService->moduleFor($model), 'created', $model, null, $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if ($changes === []) {
            return;
        }

        $oldValues = [];
        foreach (array_keys($changes) as $key) {
            $oldValues[$key] = $model->getOriginal($key);
        }

        $this->auditLogService->log('model.updated', $this->auditLogService->moduleFor($model), 'updated', $model, $oldValues, $changes);
    }

    public function deleted(Model $model): void
    {
        $this->auditLogService->log('model.deleted', $this->auditLogService->moduleFor($model), 'deleted', $model, $model->getOriginal(), null);
    }

    public function restored(Model $model): void
    {
        $this->auditLogService->log('model.restored', $this->auditLogService->moduleFor($model), 'restored', $model, null, $model->getAttributes());
    }
}
