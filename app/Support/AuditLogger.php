<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\AuditLog;
use App\Services\AuditLogService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public static function log(
        string $event,
        string $module,
        string $action,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $description = null,
        ?string $userId = null,
        ?Request $request = null,
    ): ?AuditLog {
        return app(AuditLogService::class)->log($event, $module, $action, $model, $oldValues, $newValues, $description, $userId, $request);
    }
}
