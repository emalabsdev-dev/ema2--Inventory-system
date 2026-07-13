<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Enums\ReturnStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Enums\StockCountStatusEnum;
use App\Enums\TransferStatusEnum;
use App\Enums\UserStatusEnum;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\CustomerReturn;
use App\Models\InventoryMovement;
use App\Models\Notification;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockCount;
use App\Models\SupplierReturn;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use App\Services\AccountsPayable\AccountsPayableService;
use App\Services\AccountsReceivable\AccountsReceivableService;
use App\Services\Inventory\InventoryService;
use App\Services\Performance\CacheService;
use App\Services\Purchase\PurchaseService;
use App\Services\Report\ReportService;
use App\Services\Sale\SaleService;
use App\Services\StockCount\StockCountService;
use App\Services\Transfer\TransferService;
use App\Services\WarehouseProduct\WarehouseProductService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(
        private readonly ReportService $reportService,
        private readonly PurchaseService $purchaseService,
        private readonly SaleService $saleService,
        private readonly TransferService $transferService,
        private readonly StockCountService $stockCountService,
        private readonly InventoryService $inventoryService,
        private readonly WarehouseProductService $warehouseProductService,
        private readonly AccountsPayableService $accountsPayableService,
        private readonly AccountsReceivableService $accountsReceivableService,
        private readonly NotificationService $notificationService,
        private readonly AuditLogService $auditLogService,
        private readonly CacheService $cacheService,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function overview(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'overview', 'filters' => $filters], 60, fn (): array => [
            'summary' => $this->summary($filters),
            'stats' => $this->stats($filters),
            'charts' => $this->charts($filters),
            'activity' => $this->activity($filters),
            'top_products' => $this->topProducts($filters),
            'top_warehouses' => $this->topWarehouses($filters),
            'financial' => $this->financial($filters),
            'inventory' => $this->inventory($filters),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function stats(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'stats', 'filters' => $filters], 60, function () use ($filters): array {
            $stockValuation = $this->reportService->stockValuation();
            $lowStock = $this->reportService->lowStock();
            $purchaseStats = $this->purchaseService->getStats();
            $saleStats = $this->saleService->getStats();
            $transferStats = $this->transferService->getStats();
            $stockCountStats = $this->stockCountService->getStats();
            $inventoryStats = $this->inventoryService->getStats();
            $warehouseProductStats = $this->warehouseProductService->getStats();
            $payableStats = $this->accountsPayableService->getStats();
            $receivableStats = $this->accountsReceivableService->getStats();
            $notificationStats = $this->notificationService->getStats();
            $auditStats = $this->auditLogService->getStats();

            return [
                'inventory' => [
                    'total_value' => $this->arrayNumber($stockValuation, 'summary.total_value'),
                    'products' => Product::query()->count(),
                    'categories' => Category::query()->count(),
                    'warehouses' => Warehouse::query()->count(),
                    'low_stock' => $this->arrayInt($lowStock, 'summary.low_stock'),
                    'out_of_stock' => $this->arrayInt($lowStock, 'summary.out_of_stock'),
                    'movements' => $this->arrayInt($inventoryStats, 'movements'),
                    'available_quantity' => $this->arrayInt($warehouseProductStats, 'available_quantity'),
                ],
                'purchases' => [
                    'month' => $this->money($this->purchaseQuery($filters)->whereBetween('order_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('total_amount')),
                    'year' => $this->money($this->purchaseQuery($filters)->whereYear('order_date', now()->year)->sum('total_amount')),
                    'pending' => PurchaseOrder::query()->whereIn('status', [PurchaseStatusEnum::DRAFT->value, PurchaseStatusEnum::APPROVED->value, PurchaseStatusEnum::ORDERED->value, PurchaseStatusEnum::SENT->value])->count(),
                    'partial_received' => PurchaseOrder::query()->where('status', PurchaseStatusEnum::PARTIAL_RECEIVED->value)->count(),
                    'completed' => PurchaseOrder::query()->where('status', PurchaseStatusEnum::RECEIVED->value)->count(),
                    'total' => $this->arrayInt($purchaseStats, 'total'),
                ],
                'sales' => [
                    'day' => $this->money($this->saleQuery($filters)->whereDate('sale_date', today())->sum('total_amount')),
                    'month' => $this->money($this->saleQuery($filters)->whereBetween('sale_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('total_amount')),
                    'year' => $this->money($this->saleQuery($filters)->whereYear('sale_date', now()->year)->sum('total_amount')),
                    'pending' => Sale::query()->whereIn('status', [SaleStatusEnum::DRAFT->value, SaleStatusEnum::QUOTE->value, SaleStatusEnum::PENDING->value, SaleStatusEnum::APPROVED->value])->count(),
                    'completed' => Sale::query()->whereIn('status', [SaleStatusEnum::COMPLETED->value, SaleStatusEnum::INVOICED->value, SaleStatusEnum::PAID->value])->count(),
                    'total' => $this->arrayInt($saleStats, 'total'),
                ],
                'transfers' => [
                    'pending' => TransferOrder::query()->whereIn('status', [TransferStatusEnum::DRAFT->value, TransferStatusEnum::APPROVED->value])->count(),
                    'in_transit' => TransferOrder::query()->where('status', TransferStatusEnum::IN_TRANSIT->value)->count(),
                    'completed' => TransferOrder::query()->where('status', TransferStatusEnum::COMPLETED->value)->count(),
                    'total' => $this->arrayInt($transferStats, 'total'),
                ],
                'stock_counts' => [
                    'open' => StockCount::query()->whereIn('status', [StockCountStatusEnum::DRAFT->value, StockCountStatusEnum::COUNTING->value])->count(),
                    'pending' => StockCount::query()->where('status', StockCountStatusEnum::COUNTING->value)->count(),
                    'completed' => StockCount::query()->whereIn('status', [StockCountStatusEnum::COMPLETED->value, StockCountStatusEnum::ADJUSTED->value])->count(),
                    'total' => $this->arrayInt($stockCountStats, 'total'),
                ],
                'returns' => [
                    'customers' => CustomerReturn::query()->count(),
                    'suppliers' => SupplierReturn::query()->count(),
                    'completed_customers' => CustomerReturn::query()->where('status', ReturnStatusEnum::COMPLETED->value)->count(),
                    'completed_suppliers' => SupplierReturn::query()->where('status', ReturnStatusEnum::COMPLETED->value)->count(),
                ],
                'financial' => [
                    'accounts_receivable' => $this->arrayNumber($receivableStats, 'total_receivable'),
                    'accounts_payable' => $this->arrayNumber($payableStats, 'total_payable'),
                    'overdue_receivable' => AccountsReceivable::query()->where('status', FinancialAccountStatusEnum::OVERDUE->value)->count(),
                    'overdue_payable' => AccountsPayable::query()->where('status', FinancialAccountStatusEnum::OVERDUE->value)->count(),
                    'pending_receivable' => AccountsReceivable::query()->whereIn('status', [FinancialAccountStatusEnum::PENDING->value, FinancialAccountStatusEnum::PARTIAL->value])->count(),
                    'pending_payable' => AccountsPayable::query()->whereIn('status', [FinancialAccountStatusEnum::PENDING->value, FinancialAccountStatusEnum::PARTIAL->value])->count(),
                ],
                'notifications' => [
                    'total' => $this->arrayInt($notificationStats, 'total'),
                    'unread' => $this->arrayInt($notificationStats, 'unread'),
                ],
                'audit' => [
                    'critical_events' => AuditLog::query()->where(function (Builder $query): void {
                        $query->where('event', 'like', '%password%')->orWhereIn('action', ['deleted', 'restored']);
                    })->count(),
                    'recent_activity' => $this->arrayInt($auditStats, 'events_today'),
                ],
                'users' => [
                    'active' => User::query()->where('status', UserStatusEnum::ACTIVE->value)->count(),
                    'suspended' => User::query()->where('status', UserStatusEnum::SUSPENDED->value)->count(),
            ],
            ];
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function charts(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'charts', 'filters' => $filters], 60, fn (): array => [
            'sales_last_12_months' => $this->monthlySeries(Sale::query(), 'sale_date', 'total_amount', $filters),
            'purchases_last_12_months' => $this->monthlySeries(PurchaseOrder::query(), 'order_date', 'total_amount', $filters),
            'inventory_movements' => $this->statusSeries(InventoryMovement::query(), 'movement_type', $filters),
            'products_most_movement' => $this->productMovement($filters, 'desc'),
            'products_least_movement' => $this->productMovement($filters, 'asc'),
            'top_products_sold' => $this->topSoldProducts($filters),
            'top_products_purchased' => $this->topPurchasedProducts($filters),
            'stock_by_warehouse' => $this->stockByWarehouse($filters),
            'value_by_warehouse' => $this->valueByWarehouse($filters),
            'stock_counts_by_status' => $this->statusSeries(StockCount::query(), 'status', $filters),
            'transfers_by_status' => $this->statusSeries(TransferOrder::query(), 'status', $filters),
            'sales_by_status' => $this->statusSeries(Sale::query(), 'status', $filters),
            'purchases_by_status' => $this->statusSeries(PurchaseOrder::query(), 'status', $filters),
            'notifications_by_level' => $this->statusSeries(Notification::query(), 'level', $filters),
            'audit_activity' => $this->dailyAuditActivity($filters),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    public function activity(array $filters, int $limit = 20): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'activity', 'filters' => $filters, 'limit' => $limit], 30, function () use ($filters, $limit): array {
            $items = collect()
                ->merge($this->activityRows(PurchaseOrder::query(), 'purchase', 'order_number', 'created_at', '/purchases/', $filters))
                ->merge($this->activityRows(Sale::query(), 'sale', 'invoice_number', 'created_at', '/sales/', $filters))
                ->merge($this->activityRows(TransferOrder::query(), 'transfer', 'transfer_number', 'created_at', '/transfers/', $filters))
                ->merge($this->activityRows(StockCount::query(), 'stock_count', 'number', 'created_at', '/stock-counts/', $filters))
                ->merge($this->activityRows(CustomerReturn::query(), 'customer_return', 'number', 'created_at', '/customer-returns/', $filters))
                ->merge($this->activityRows(SupplierReturn::query(), 'supplier_return', 'number', 'created_at', '/supplier-returns/', $filters))
                ->merge($this->auditActivity($filters))
                ->merge($this->notificationActivity($filters));

            /** @var array<int, array<string, mixed>> $result */
            $result = $items
                ->sortByDesc('date')
                ->take($limit)
                ->values()
                ->map(fn (mixed $item): array => is_array($item) ? $item : [])
                ->all();

            return $result;
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function topProducts(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'topProducts', 'filters' => $filters], 90, fn (): array => [
            'sold' => $this->topSoldProducts($filters),
            'purchased' => $this->topPurchasedProducts($filters),
            'most_movement' => $this->productMovement($filters, 'desc'),
            'least_movement' => $this->productMovement($filters, 'asc'),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function topWarehouses(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'topWarehouses', 'filters' => $filters], 90, fn (): array => [
            'stock' => $this->stockByWarehouse($filters),
            'value' => $this->valueByWarehouse($filters),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function financial(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'financial', 'filters' => $filters], 60, fn (): array => [
            'receivable' => $this->accountsReceivableService->getStats(),
            'payable' => $this->accountsPayableService->getStats(),
            'receivable_by_status' => $this->statusSeries(AccountsReceivable::query(), 'status', $filters),
            'payable_by_status' => $this->statusSeries(AccountsPayable::query(), 'status', $filters),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function inventory(array $filters): array
    {
        return $this->cacheService->remember('dashboard', ['method' => 'inventory', 'filters' => $filters], 60, fn (): array => [
            'valuation' => $this->reportService->stockValuation()['summary'] ?? [],
            'low_stock' => $this->reportService->lowStock()['summary'] ?? [],
            'stock_by_warehouse' => $this->stockByWarehouse($filters),
            'value_by_warehouse' => $this->valueByWarehouse($filters),
            'movements_by_type' => $this->statusSeries(InventoryMovement::query(), 'movement_type', $filters),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function summary(array $filters): array
    {
        $stats = $this->stats($filters);

        return [
            'generated_at' => now()->toISOString(),
            'filters' => $filters,
            'headline' => [
                'inventory_value' => $this->floatValue(data_get($stats, 'inventory.total_value')),
                'sales_month' => $this->floatValue(data_get($stats, 'sales.month')),
                'purchases_month' => $this->floatValue(data_get($stats, 'purchases.month')),
                'notifications_unread' => $this->intValue(data_get($stats, 'notifications.unread')),
                'critical_audit_events' => $this->intValue(data_get($stats, 'audit.critical_events')),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<PurchaseOrder>
     */
    private function purchaseQuery(array $filters): Builder
    {
        $query = PurchaseOrder::query();
        $this->applyDateFilters($query, 'order_date', $filters);
        $this->applyWarehouseFilter($query, $filters);

        return $query;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Sale>
     */
    private function saleQuery(array $filters): Builder
    {
        $query = Sale::query();
        $this->applyDateFilters($query, 'sale_date', $filters);
        $this->applyWarehouseFilter($query, $filters);

        return $query;
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyDateFilters(Builder $query, string $column, array $filters): void
    {
        if (is_string($filters['date_from'] ?? null) && $filters['date_from'] !== '') {
            $query->whereDate($column, '>=', $filters['date_from']);
        }

        if (is_string($filters['date_to'] ?? null) && $filters['date_to'] !== '') {
            $query->whereDate($column, '<=', $filters['date_to']);
        }
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyWarehouseFilter(Builder $query, array $filters): void
    {
        if (is_string($filters['warehouse_id'] ?? null) && $filters['warehouse_id'] !== '') {
            $query->where('warehouse_id', $filters['warehouse_id']);
        }
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyCreatedAtFilters(Builder $query, array $filters): void
    {
        $this->applyDateFilters($query, 'created_at', $filters);
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     * @return array<int, array{label: string, value: int}>
     */
    private function statusSeries(Builder $query, string $column, array $filters): array
    {
        $this->applyCreatedAtFilters($query, $filters);

        return $query->select($column, DB::raw('count(*) as total'))
            ->groupBy($column)
            ->orderBy($column)
            ->get()
            ->map(fn (object $row): array => [
                'label' => $this->stringValue($row->{$column} ?? 'unknown'),
                'value' => $this->intValue($row->total ?? 0),
            ])
            ->values()
            ->all();
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     * @return array<int, array{month: string, label: string, value: float}>
     */
    private function monthlySeries(Builder $query, string $dateColumn, string $amountColumn, array $filters): array
    {
        $start = now()->startOfMonth()->subMonths(11);
        $end = now()->endOfMonth();
        $this->applyDateFilters($query, $dateColumn, $filters);

        /** @var Collection<int, object> $rows */
        $rows = $query->whereBetween($dateColumn, [$start->toDateString(), $end->toDateString()])
            ->get([$dateColumn, $amountColumn]);

        return collect(range(0, 11))->map(function (int $offset) use ($start, $rows, $dateColumn, $amountColumn): array {
            $month = $start->copy()->addMonths($offset);
            $value = $rows->filter(function (object $row) use ($dateColumn, $month): bool {
                $date = Carbon::parse($this->stringValue($row->{$dateColumn} ?? now()->toDateString()));

                return $date->isSameMonth($month);
            })->sum(fn (object $row): float => $this->floatValue($row->{$amountColumn} ?? 0));

            return [
                'month' => $month->format('Y-m'),
                'label' => $month->translatedFormat('M Y'),
                'value' => round((float) $value, 2),
            ];
        })->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{product_id: string|null, name: string, sku: string|null, quantity: int}>
     */
    private function topSoldProducts(array $filters): array
    {
        $query = SaleItem::query()
            ->select('product_id', 'product_name', 'sku', DB::raw('sum(quantity) as total_quantity'))
            ->groupBy('product_id', 'product_name', 'sku')
            ->orderByDesc('total_quantity')
            ->limit(10);

        $this->applyCreatedAtFilters($query, $filters);

        return $query->get()->map(fn (SaleItem $item): array => [
            'product_id' => $item->product_id,
            'name' => $item->product_name,
            'sku' => $item->sku,
            'quantity' => $this->intValue($item->getAttribute('total_quantity')),
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{product_id: string|null, name: string, sku: string|null, quantity: int}>
     */
    private function topPurchasedProducts(array $filters): array
    {
        $query = PurchaseOrderItem::query()
            ->select('product_id', 'product_name', 'sku', DB::raw('sum(quantity) as total_quantity'))
            ->groupBy('product_id', 'product_name', 'sku')
            ->orderByDesc('total_quantity')
            ->limit(10);

        $this->applyCreatedAtFilters($query, $filters);

        return $query->get()->map(fn (PurchaseOrderItem $item): array => [
            'product_id' => $item->product_id,
            'name' => $item->product_name,
            'sku' => $item->sku,
            'quantity' => $this->intValue($item->getAttribute('total_quantity')),
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{product_id: string, name: string, sku: string, movements: int}>
     */
    private function productMovement(array $filters, string $direction): array
    {
        $query = InventoryMovement::query()
            ->with('product')
            ->select('product_id', DB::raw('count(*) as total_movements'))
            ->groupBy('product_id')
            ->limit(10);

        $this->applyCreatedAtFilters($query, $filters);
        $direction === 'asc' ? $query->orderBy('total_movements') : $query->orderByDesc('total_movements');

        return $query->get()->map(function (InventoryMovement $movement): array {
            $product = $movement->product;

            if ($product === null) {
                return [
                    'product_id' => (string) $movement->product_id,
                    'name' => 'Producto sin nombre',
                    'sku' => '',
                    'movements' => $this->intValue($movement->getAttribute('total_movements')),
                ];
            }

            return [
                'product_id' => (string) $movement->product_id,
                'name' => $product->name,
                'sku' => $product->sku,
                'movements' => $this->intValue($movement->getAttribute('total_movements')),
            ];
        })->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{warehouse_id: string, name: string, quantity: int}>
     */
    private function stockByWarehouse(array $filters): array
    {
        $query = WarehouseProduct::query()
            ->with('warehouse')
            ->select('warehouse_id', DB::raw('sum(quantity) as total_quantity'))
            ->groupBy('warehouse_id')
            ->orderByDesc('total_quantity')
            ->limit(10);

        if (is_string($filters['warehouse_id'] ?? null) && $filters['warehouse_id'] !== '') {
            $query->where('warehouse_id', $filters['warehouse_id']);
        }

        return $query->get()->map(function (WarehouseProduct $stock): array {
            $warehouse = $stock->warehouse;

            if ($warehouse === null) {
                return [
                    'warehouse_id' => (string) $stock->warehouse_id,
                    'name' => 'Almacén',
                    'quantity' => $this->intValue($stock->getAttribute('total_quantity')),
                ];
            }

            return [
                'warehouse_id' => (string) $stock->warehouse_id,
                'name' => $warehouse->name,
                'quantity' => $this->intValue($stock->getAttribute('total_quantity')),
            ];
        })->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{warehouse_id: string, name: string, value: float}>
     */
    private function valueByWarehouse(array $filters): array
    {
        $query = WarehouseProduct::query()
            ->with('warehouse')
            ->join('products', 'products.id', '=', 'warehouse_products.product_id')
            ->select('warehouse_products.warehouse_id', DB::raw('sum(warehouse_products.quantity * products.cost) as total_value'))
            ->groupBy('warehouse_products.warehouse_id')
            ->orderByDesc('total_value')
            ->limit(10);

        if (is_string($filters['warehouse_id'] ?? null) && $filters['warehouse_id'] !== '') {
            $query->where('warehouse_products.warehouse_id', $filters['warehouse_id']);
        }

        return $query->get()->map(function (WarehouseProduct $stock): array {
            $warehouse = $stock->warehouse;

            if ($warehouse === null) {
                return [
                    'warehouse_id' => (string) $stock->warehouse_id,
                    'name' => 'Almacén',
                    'value' => $this->money($stock->getAttribute('total_value')),
                ];
            }

            return [
                'warehouse_id' => (string) $stock->warehouse_id,
                'name' => $warehouse->name,
                'value' => $this->money($stock->getAttribute('total_value')),
            ];
        })->all();
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function activityRows(Builder $query, string $module, string $labelColumn, string $dateColumn, string $urlPrefix, array $filters): array
    {
        $this->applyDateFilters($query, $dateColumn, $filters);

        return $query->latest($dateColumn)->limit(8)->get()->map(fn (object $row): array => [
            'id' => $module.'-'.$this->stringValue($row->id ?? ''),
            'module' => $module,
            'title' => ucfirst(str_replace('_', ' ', $module)),
            'description' => $this->stringValue($row->{$labelColumn} ?? ''),
            'status' => $this->stringValue($row->status ?? ''),
            'date' => $this->stringValue($row->{$dateColumn} ?? now()->toISOString()),
            'url' => $urlPrefix.$this->stringValue($row->id ?? ''),
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function auditActivity(array $filters): array
    {
        $query = AuditLog::query()->latest('created_at')->limit(8);
        $this->applyCreatedAtFilters($query, $filters);

        return $query->get()->map(fn (AuditLog $log): array => [
            'id' => 'audit-'.$log->id,
            'module' => 'audit',
            'title' => $log->event,
            'description' => $log->description ?? $log->action,
            'status' => $log->action,
            'date' => $log->created_at?->toISOString() ?? now()->toISOString(),
            'url' => '/audit-logs/'.$log->id,
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<string, mixed>>
     */
    private function notificationActivity(array $filters): array
    {
        $query = Notification::query()->latest('created_at')->limit(8);
        $this->applyCreatedAtFilters($query, $filters);

        return $query->get()->map(fn (Notification $notification): array => [
            'id' => 'notification-'.$notification->id,
            'module' => 'notification',
            'title' => $notification->title,
            'description' => $notification->message ?? $notification->type,
            'status' => $notification->is_read ? 'read' : 'unread',
            'date' => $notification->created_at?->toISOString() ?? now()->toISOString(),
            'url' => '/notifications/'.$notification->id,
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array{date: string, label: string, value: int}>
     */
    private function dailyAuditActivity(array $filters): array
    {
        $start = now()->startOfDay()->subDays(13);
        $query = AuditLog::query()->where('created_at', '>=', $start);
        $this->applyCreatedAtFilters($query, $filters);
        $rows = $query->get(['created_at']);

        return collect(range(0, 13))->map(function (int $offset) use ($start, $rows): array {
            $date = $start->copy()->addDays($offset);

            return [
                'date' => $date->toDateString(),
                'label' => $date->format('d/m'),
                'value' => $rows->filter(fn (AuditLog $log): bool => $log->created_at?->isSameDay($date) ?? false)->count(),
            ];
        })->all();
    }

    private function money(mixed $value): float
    {
        return round($this->floatValue($value), 2);
    }

    private function floatValue(mixed $value): float
    {
        return is_numeric($value) ? (float) $value : 0.0;
    }

    private function intValue(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }

    private function stringValue(mixed $value): string
    {
        if ($value instanceof \BackedEnum) {
            return (string) $value->value;
        }

        if ($value instanceof \Stringable) {
            return (string) $value;
        }

        return is_scalar($value) ? (string) $value : '';
    }

    /** @param array<string, mixed> $source */
    private function arrayNumber(array $source, string $path): float
    {
        return $this->money(data_get($source, $path));
    }

    /** @param array<string, mixed> $source */
    private function arrayInt(array $source, string $path): int
    {
        return $this->intValue(data_get($source, $path));
    }
}
