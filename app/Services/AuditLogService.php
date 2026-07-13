<?php

declare(strict_types=1);

namespace App\Services;

use App\Filters\AuditLogFilters;
use App\Http\Resources\AuditLogResource;
use App\Models\AccountsPayable;
use App\Models\AccountsPayablePayment;
use App\Models\AccountsReceivable;
use App\Models\AccountsReceivablePayment;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Client;
use App\Models\CustomerReturn;
use App\Models\CustomerReturnItem;
use App\Models\InventoryMovement;
use App\Models\Kardex;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Role;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockCount;
use App\Models\StockCountItem;
use App\Models\Supplier;
use App\Models\SupplierReturn;
use App\Models\SupplierReturnItem;
use App\Models\TransferOrder;
use App\Models\TransferOrderItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class AuditLogService
{
    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function log(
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
        $request ??= request();

        if ($this->shouldSkip($request, $model)) {
            return null;
        }

        $modelId = $model ? $model->getKey() : null;
        /** @var string|int|null $modelId */
        $auditLog = AuditLog::query()->create([
            'user_id' => $userId ?? Auth::id(),
            'event' => $event,
            'module' => $module,
            'model_type' => $model ? $model::class : null,
            'model_id' => $modelId !== null ? (string) $modelId : null,
            'action' => $action,
            'old_values' => $this->sanitize($oldValues),
            'new_values' => $this->sanitize($newValues),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'description' => $description ?? $this->description($module, $action, $model),
        ]);

        if ($this->isCritical($event, $action)) {
            app(NotificationService::class)->sendAuditNotification(
                event: 'audit.critical',
                description: $auditLog->description ?? 'Evento crítico registrado',
                data: [
                    'audit_log_id' => $auditLog->id,
                    'event' => $event,
                    'module' => $module,
                    'action' => $action,
                ],
                userId: $auditLog->user_id,
            );
        }

        return $auditLog;
    }

    public function moduleFor(Model|string $model): string
    {
        $class = is_string($model) ? $model : $model::class;

        return match ($class) {
            User::class => 'users',
            Role::class, Permission::class => 'permissions',
            Product::class => 'products',
            Category::class => 'categories',
            Client::class => 'clients',
            Supplier::class => 'suppliers',
            Warehouse::class => 'warehouses',
            WarehouseProduct::class => 'stock',
            InventoryMovement::class, Kardex::class => 'inventory',
            PurchaseOrder::class, PurchaseOrderItem::class => 'purchases',
            Sale::class, SaleItem::class => 'sales',
            TransferOrder::class, TransferOrderItem::class => 'transfers',
            StockCount::class, StockCountItem::class => 'stock_counts',
            CustomerReturn::class, CustomerReturnItem::class, SupplierReturn::class, SupplierReturnItem::class => 'returns',
            AccountsReceivable::class, AccountsReceivablePayment::class => 'accounts_receivable',
            AccountsPayable::class, AccountsPayablePayment::class => 'accounts_payable',
            default => Str::of($class)->classBasename()->snake()->plural()->toString(),
        };
    }

    /**
     * @param  array<string, mixed>  $requestData
     * @return LengthAwarePaginator<int, AuditLog>
     */
    public function listLogs(AuditLogFilters $filters, string $sortBy, string $sortDir, int $perPage, array $requestData): LengthAwarePaginator
    {
        $sortable = [
            'created_at' => 'created_at',
            'event' => 'event',
            'module' => 'module',
            'action' => 'action',
            'ip_address' => 'ip_address',
        ];

        return $filters->apply(AuditLog::query()->with('user'), new Request($requestData))
            ->orderBy($sortable[$sortBy] ?? 'created_at', $sortDir === 'asc' ? 'asc' : 'desc')
            ->paginate($perPage);
    }

    /**
     * @return array<string, mixed>
     */
    public function getStats(): array
    {
        return [
            'total_events' => AuditLog::query()->count(),
            'events_today' => AuditLog::query()->whereDate('created_at', today())->count(),
            'active_users' => AuditLog::query()->whereNotNull('user_id')->whereDate('created_at', today())->distinct('user_id')->count('user_id'),
            'top_modules' => AuditLog::query()
                ->select('module', DB::raw('count(*) as total'))
                ->groupBy('module')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'top_actions' => AuditLog::query()
                ->select('action', DB::raw('count(*) as total'))
                ->groupBy('action')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'last_event' => ($lastEvent = AuditLog::query()->with('user')->latest('created_at')->first()) ? new AuditLogResource($lastEvent) : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $requestData
     * @return Builder<AuditLog>
     */
    public function getExportQuery(AuditLogFilters $filters, array $requestData): Builder
    {
        /** @var Builder<AuditLog> */
        return $filters->apply(AuditLog::query()->with('user')->orderByDesc('created_at'), new Request($requestData));
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private function sanitize(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        foreach (['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'] as $key) {
            unset($values[$key]);
        }

        return $values;
    }

    private function shouldSkip(Request $request, ?Model $model): bool
    {
        return $model instanceof AuditLog || $request->is('api/audit-logs*');
    }

    private function description(string $module, string $action, ?Model $model): string
    {
        $key = $model ? $model->getKey() : null;
        /** @var string|int|null $key */
        $target = $model ? class_basename($model).' #'.(string) $key : $module;

        return ucfirst(str_replace('_', ' ', $action)).' en '.$target;
    }

    private function isCritical(string $event, string $action): bool
    {
        return str_contains($event, 'password') || in_array($action, ['deleted', 'restored'], true);
    }
}
