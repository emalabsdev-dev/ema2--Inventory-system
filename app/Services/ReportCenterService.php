<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Enums\ReturnStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Enums\StockCountStatusEnum;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\AuditLog;
use App\Models\CustomerReturn;
use App\Models\InventoryMovement;
use App\Models\Notification;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockCount;
use App\Models\StockCountItem;
use App\Models\SupplierReturn;
use App\Models\TransferOrder;
use App\Models\WarehouseProduct;
use App\Services\AccountsPayable\AccountsPayableService;
use App\Services\AccountsReceivable\AccountsReceivableService;
use App\Services\Inventory\InventoryService;
use App\Services\Kardex\KardexService;
use App\Services\Performance\CacheService;
use App\Services\Purchase\PurchaseService;
use App\Services\Report\ReportService;
use App\Services\Sale\SaleService;
use App\Services\StockCount\StockCountService;
use App\Services\Transfer\TransferService;
use App\Services\WarehouseProduct\WarehouseProductService;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/** @phpstan-type ReportArray array<string, mixed> */
class ReportCenterService
{
    public const array TYPES = [
        'inventory', 'purchases', 'sales', 'transfers', 'stock-counts', 'customer-returns', 'supplier-returns', 'kardex',
        'accounts-payable', 'accounts-receivable', 'activity', 'profit-loss',
    ];

    public function __construct(
        private readonly ReportService $reportService,
        private readonly InventoryService $inventoryService,
        private readonly PurchaseService $purchaseService,
        private readonly SaleService $saleService,
        private readonly TransferService $transferService,
        private readonly StockCountService $stockCountService,
        private readonly KardexService $kardexService,
        private readonly AccountsPayableService $accountsPayableService,
        private readonly AccountsReceivableService $accountsReceivableService,
        private readonly WarehouseProductService $warehouseProductService,
        private readonly AuditLogService $auditLogService,
        private readonly NotificationService $notificationService,
        private readonly CacheService $cacheService,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function overview(array $filters): array
    {
        return $this->cacheService->remember('reports', ['method' => 'overview', 'filters' => $filters], 120, fn (): array => [
            'meta' => $this->meta('reports', 'Centro de Reportes Empresariales', $filters),
            'summary' => [
                'inventory_value' => $this->number(data_get($this->reportService->stockValuation(), 'summary.total_value')),
                'low_stock' => $this->int(data_get($this->reportService->lowStock(), 'summary.low_stock')),
                'sales_total' => $this->money($this->baseSales($filters)->sum('total_amount')),
                'purchases_total' => $this->money($this->basePurchases($filters)->sum('total_amount')),
                'accounts_receivable' => $this->number(data_get($this->accountsReceivableService->getStats(), 'total_receivable')),
                'accounts_payable' => $this->number(data_get($this->accountsPayableService->getStats(), 'total_payable')),
                'movements' => $this->int(data_get($this->inventoryService->getStats(), 'movements')),
                'notifications_unread' => $this->int(data_get($this->notificationService->getStats(), 'unread')),
            ],
            'reports' => array_map(fn (string $type): array => ['type' => $type, 'label' => $this->label($type)], self::TYPES),
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function report(string $type, array $filters): array
    {
        return $this->cacheService->remember('reports', ['method' => 'report', 'type' => $type, 'filters' => $filters], 120, fn (): array => match ($type) {
            'inventory' => $this->inventory($filters),
            'purchases' => $this->purchases($filters),
            'sales' => $this->sales($filters),
            'transfers' => $this->transfers($filters),
            'stock-counts' => $this->stockCounts($filters),
            'customer-returns' => $this->customerReturns($filters),
            'supplier-returns' => $this->supplierReturns($filters),
            'kardex' => $this->kardex($filters),
            'accounts-payable' => $this->accountsPayable($filters),
            'accounts-receivable' => $this->accountsReceivable($filters),
            'activity' => $this->activity($filters),
            'profit-loss' => $this->profitLoss($filters),
            default => $this->overview($filters),
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function inventory(array $filters): array
    {
        /** @var Collection<int, WarehouseProduct> $stock */
        $stock = $this->baseStock($filters)->get();
        $movementProductIds = InventoryMovement::query()
            ->when($this->filter($filters, 'date_from'), fn (Builder $query, string $from) => $query->whereDate('created_at', '>=', $from))
            ->when($this->filter($filters, 'date_to'), fn (Builder $query, string $to) => $query->whereDate('created_at', '<=', $to))
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values()
            ->all();
        $productsWithoutMovement = Product::query()
            ->whereNotIn('id', $movementProductIds)
            ->when($this->filter($filters, 'category_id'), fn (Builder $query, string $value) => $query->where('category_id', $value))
            ->count();

        $rows = $stock->map(fn (WarehouseProduct $item): array => [
            'product' => $item->product->name ?? 'Sin producto',
            'sku' => $item->product->sku ?? '',
            'category' => $item->product->category->name ?? 'Sin categoria',
            'warehouse' => $item->warehouse->name ?? 'Sin almacen',
            'stock' => (int) $item->quantity,
            'available' => (int) $item->available_quantity,
            'reserved' => (int) $item->reserved_quantity,
            'minimum' => (int) $item->minimum_stock,
            'unit_cost' => $this->number($item->product->cost ?? 0),
            'total_value' => round($this->number($item->product->cost ?? 0) * (int) $item->quantity, 2),
            'status' => (int) $item->quantity <= 0 ? 'agotado' : ((int) $item->quantity <= (int) $item->minimum_stock ? 'stock_bajo' : 'ok'),
        ])->values()->all();

        return $this->makeReport('inventory', $filters, ['Producto', 'SKU', 'Categoria', 'Almacen', 'Stock', 'Disponible', 'Reservado', 'Minimo', 'Costo', 'Valor', 'Estado'], $rows, [
            'stock_actual' => $stock->sum('quantity'),
            'stock_bajo' => $stock->filter(fn (WarehouseProduct $item): bool => (int) $item->quantity > 0 && (int) $item->quantity <= (int) $item->minimum_stock)->count(),
            'stock_agotado' => $stock->filter(fn (WarehouseProduct $item): bool => (int) $item->quantity <= 0)->count(),
            'valorizacion' => round(array_sum(array_map(fn (array $row): float => $this->number($row['total_value'] ?? 0), $rows)), 2),
            'productos_sin_movimiento' => $productsWithoutMovement,
            'service_movements' => $this->int(data_get($this->inventoryService->getStats(), 'movements')),
            'service_available_quantity' => $this->int(data_get($this->warehouseProductService->getStats(), 'available_quantity')),
        ], $this->seriesBy($rows, 'warehouse', 'stock'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function purchases(array $filters): array
    {
        /** @var Collection<int, PurchaseOrder> $orders */
        $orders = $this->basePurchases($filters)->with('supplier', 'warehouse', 'items')->get();
        /** @var Collection<int, PurchaseOrderItem> $items */
        $items = PurchaseOrderItem::query()->with('product')->whereHas('purchaseOrder', function (Builder $query) use ($filters): void {
            $this->applyCommon($query, $filters, 'order_date');
            if ($supplier = $this->filter($filters, 'supplier_id')) {
                $query->where('supplier_id', $supplier);
            }
            if ($warehouse = $this->filter($filters, 'warehouse_id')) {
                $query->where('warehouse_id', $warehouse);
            }
        })->get();
        $rows = $orders->map(fn (PurchaseOrder $order): array => [
            'number' => $order->order_number,
            'date' => $this->date($order->order_date),
            'supplier' => $order->supplier->company_name ?? '',
            'warehouse' => $order->warehouse->name ?? '',
            'status' => $this->value($order->status),
            'payment_status' => $this->value($order->payment_status),
            'items' => $order->items->count(),
            'ordered_quantity' => $this->int($order->items->sum('quantity')),
            'received_quantity' => $this->int($order->items->sum('received_quantity')),
            'pending_quantity' => $this->int($order->items->sum('pending_quantity')),
            'total' => $this->money($order->total_amount),
        ])->values()->all();

        return $this->makeReport('purchases', $filters, ['Numero', 'Fecha', 'Proveedor', 'Almacen', 'Estado', 'Pago', 'Items', 'Solicitado', 'Recibido', 'Pendiente', 'Total'], $rows, [
            'compras_periodo' => $orders->count(),
            'total_compras' => $this->money($orders->sum('total_amount')),
            'proveedores' => $orders->pluck('supplier_id')->filter()->unique()->count(),
            'productos_comprados' => $items->pluck('product_id')->filter()->unique()->count(),
            'recepciones_parciales' => $orders->where('status', PurchaseStatusEnum::PARTIAL_RECEIVED)->count(),
            'compras_pendientes' => $orders->whereIn('status', [PurchaseStatusEnum::DRAFT, PurchaseStatusEnum::APPROVED, PurchaseStatusEnum::ORDERED, PurchaseStatusEnum::SENT, PurchaseStatusEnum::PARTIAL_RECEIVED])->count(),
            'compras_completadas' => $orders->where('status', PurchaseStatusEnum::RECEIVED)->count(),
            'service_pending_amount' => $this->number(data_get($this->purchaseService->getStats(), 'total_pending_amount')),
        ], $this->seriesBy($rows, 'supplier', 'total'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function sales(array $filters): array
    {
        /** @var Collection<int, Sale> $sales */
        $sales = $this->baseSales($filters)->with('client', 'warehouse', 'items')->get();
        $itemQuery = SaleItem::query()->with('product')->whereHas('sale', function (Builder $query) use ($filters): void {
            $this->applyCommon($query, $filters, 'sale_date');
            if ($client = $this->filter($filters, 'client_id')) {
                $query->where('client_id', $client);
            }
            if ($warehouse = $this->filter($filters, 'warehouse_id')) {
                $query->where('warehouse_id', $warehouse);
            }
        });
        /** @var Collection<int, SaleItem> $items */
        $items = $itemQuery->get();
        $rows = $sales->map(fn (Sale $sale): array => [
            'number' => $sale->invoice_number,
            'date' => $this->date($sale->sale_date),
            'client' => $sale->client->full_name ?? $sale->client->name ?? '',
            'warehouse' => $sale->warehouse->name ?? '',
            'status' => $this->value($sale->status),
            'payment_status' => $this->value($sale->payment_status),
            'items' => $sale->items->count(),
            'quantity' => $this->int($sale->items->sum('quantity')),
            'total' => $this->money($sale->total_amount),
        ])->values()->all();

        $productTotals = $items->groupBy('product_name')->map(fn (Collection $group): int => $this->int($group->sum('quantity')))->sortDesc();

        return $this->makeReport('sales', $filters, ['Numero', 'Fecha', 'Cliente', 'Almacen', 'Estado', 'Pago', 'Items', 'Cantidad', 'Total'], $rows, [
            'ventas_periodo' => $sales->count(),
            'total_ventas' => $this->money($sales->sum('total_amount')),
            'clientes' => $sales->pluck('client_id')->filter()->unique()->count(),
            'productos_vendidos' => $items->pluck('product_id')->filter()->unique()->count(),
            'producto_mas_vendido' => $productTotals->keys()->first() ?? null,
            'producto_menos_vendido' => $productTotals->reverse()->keys()->first() ?? null,
            'ventas_pendientes' => $sales->whereIn('status', [SaleStatusEnum::DRAFT, SaleStatusEnum::QUOTE, SaleStatusEnum::PENDING, SaleStatusEnum::APPROVED])->count(),
            'ventas_completadas' => $sales->whereIn('status', [SaleStatusEnum::COMPLETED, SaleStatusEnum::INVOICED, SaleStatusEnum::PAID])->count(),
            'service_monthly_total' => $this->number(data_get($this->saleService->getStats(), 'monthly_total')),
        ], $this->seriesBy($rows, 'client', 'total'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function transfers(array $filters): array
    {
        /** @var Collection<int, TransferOrder> $transfers */
        $transfers = $this->baseTransfers($filters)->with('originWarehouse', 'destinationWarehouse', 'items')->get();
        $rows = $transfers->map(fn (TransferOrder $transfer): array => [
            'number' => $transfer->transfer_number,
            'date' => $this->date($transfer->created_at),
            'origin' => $transfer->originWarehouse->name ?? '',
            'destination' => $transfer->destinationWarehouse->name ?? '',
            'status' => $this->value($transfer->status),
            'items' => $transfer->items->count(),
            'quantity' => $this->int($transfer->items->sum('quantity')),
        ])->values()->all();

        return $this->makeReport('transfers', $filters, ['Numero', 'Fecha', 'Origen', 'Destino', 'Estado', 'Items', 'Cantidad'], $rows, [
            'transferencias' => count($rows),
            'por_estado' => $this->seriesBy($rows, 'status'),
            'por_almacen' => $this->seriesBy($rows, 'origin'),
            'service_total' => $this->int(data_get($this->transferService->getStats(), 'total')),
        ], $this->seriesBy($rows, 'status'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function stockCounts(array $filters): array
    {
        /** @var Collection<int, StockCount> $counts */
        $counts = $this->baseStockCounts($filters)->with('warehouse', 'items')->get();
        $rows = $counts->map(fn (StockCount $count): array => [
            'number' => $count->number,
            'date' => $this->date($count->created_at),
            'warehouse' => $count->warehouse->name ?? '',
            'status' => $this->value($count->status),
            'items' => $count->items->count(),
            'differences' => $count->items->filter(fn (StockCountItem $item): bool => (int) $item->difference !== 0)->count(),
            'adjustments' => $count->items->whereNotNull('adjustment_processed_at')->count(),
        ])->values()->all();

        return $this->makeReport('stock-counts', $filters, ['Numero', 'Fecha', 'Almacen', 'Estado', 'Items', 'Diferencias', 'Ajustes'], $rows, [
            'conteos_abiertos' => $counts->whereIn('status', [StockCountStatusEnum::DRAFT, StockCountStatusEnum::COUNTING])->count(),
            'conteos_completados' => $counts->whereIn('status', [StockCountStatusEnum::COMPLETED, StockCountStatusEnum::ADJUSTED])->count(),
            'diferencias_encontradas' => array_sum(array_map(fn (array $row): int => $this->int($row['differences'] ?? 0), $rows)),
            'ajustes_realizados' => array_sum(array_map(fn (array $row): int => $this->int($row['adjustments'] ?? 0), $rows)),
            'service_total' => $this->int(data_get($this->stockCountService->getStats(), 'total')),
        ], $this->seriesBy($rows, 'status'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function customerReturns(array $filters): array
    {
        $returns = CustomerReturn::query()->with('sale.client', 'warehouse', 'items');
        $this->applyCommon($returns, $filters);
        $rows = $returns->get()->map(fn (CustomerReturn $return): array => [
            'number' => $return->number,
            'date' => $this->date($return->created_at),
            'client' => $return->sale->client->full_name ?? $return->sale->client->name ?? '',
            'warehouse' => $return->warehouse->name ?? '',
            'status' => $this->value($return->status),
            'items' => $return->items->count(),
        ])->values()->all();

        return $this->makeReport('customer-returns', $filters, ['Numero', 'Fecha', 'Cliente', 'Almacen', 'Estado', 'Items'], $rows, ['devoluciones_clientes' => count($rows), 'completadas' => count(array_filter($rows, fn (array $row): bool => $row['status'] === ReturnStatusEnum::COMPLETED->value))], $this->seriesBy($rows, 'status'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function supplierReturns(array $filters): array
    {
        $returns = SupplierReturn::query()->with('purchaseOrder.supplier', 'warehouse', 'items');
        $this->applyCommon($returns, $filters);
        $rows = $returns->get()->map(fn (SupplierReturn $return): array => [
            'number' => $return->number,
            'date' => $this->date($return->created_at),
            'supplier' => $return->purchaseOrder->supplier->company_name ?? '',
            'warehouse' => $return->warehouse->name ?? '',
            'status' => $this->value($return->status),
            'items' => $return->items->count(),
        ])->values()->all();

        return $this->makeReport('supplier-returns', $filters, ['Numero', 'Fecha', 'Proveedor', 'Almacen', 'Estado', 'Items'], $rows, ['devoluciones_proveedores' => count($rows), 'completadas' => count(array_filter($rows, fn (array $row): bool => $row['status'] === ReturnStatusEnum::COMPLETED->value))], $this->seriesBy($rows, 'status'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function kardex(array $filters): array
    {
        $query = InventoryMovement::query()->with('product.category', 'warehouse', 'user');
        $this->applyMovementFilters($query, $filters);
        $rows = $query->latest('created_at')->limit(1000)->get()->map(fn (InventoryMovement $movement): array => [
            'date' => $this->date($movement->created_at),
            'product' => $movement->product->name ?? '',
            'sku' => $movement->product->sku ?? '',
            'warehouse' => $movement->warehouse->name ?? '',
            'type' => $this->value($movement->movement_type),
            'quantity' => (int) $movement->quantity,
            'stock_before' => (int) $movement->stock_before,
            'stock_after' => (int) $movement->stock_after,
            'user' => $movement->user->name ?? '',
        ])->values()->all();

        return $this->makeReport('kardex', $filters, ['Fecha', 'Producto', 'SKU', 'Almacen', 'Tipo', 'Cantidad', 'Stock anterior', 'Stock posterior', 'Usuario'], $rows, [
            'kardex_completo' => count($rows),
            'por_producto' => $this->filter($filters, 'product_id') !== null ? count($rows) : null,
            'por_almacen' => $this->filter($filters, 'warehouse_id') !== null ? count($rows) : null,
            'service_total_movements' => $this->int(data_get($this->kardexService->getStats(request()), 'total_movements')),
        ], $this->seriesBy($rows, 'type', 'quantity'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function accountsPayable(array $filters): array
    {
        $query = AccountsPayable::query()->with('supplier', 'purchaseOrder');
        $this->applyCommon($query, $filters, 'issued_at');
        $rows = $query->get()->map(fn (AccountsPayable $account): array => [
            'supplier' => $account->supplier->company_name ?? '',
            'purchase' => $account->purchaseOrder->order_number ?? '',
            'issued_at' => $this->date($account->issued_at),
            'due_at' => $this->date($account->due_at),
            'status' => $this->value($account->status),
            'total' => $this->money($account->total_amount),
            'paid' => $this->money($account->paid_amount),
            'pending' => $this->money($account->pending_amount),
        ])->values()->all();

        return $this->makeReport('accounts-payable', $filters, ['Proveedor', 'Compra', 'Emision', 'Vencimiento', 'Estado', 'Total', 'Pagado', 'Pendiente'], $rows, [
            'cuentas_por_pagar' => count($rows),
            'vencimientos' => count(array_filter($rows, fn (array $row): bool => $row['status'] === FinancialAccountStatusEnum::OVERDUE->value)),
            'pendientes' => count(array_filter($rows, fn (array $row): bool => in_array($row['status'], [FinancialAccountStatusEnum::PENDING->value, FinancialAccountStatusEnum::PARTIAL->value], true))),
            'service_total_payable' => $this->number(data_get($this->accountsPayableService->getStats(), 'total_payable')),
        ], $this->seriesBy($rows, 'status', 'pending'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function accountsReceivable(array $filters): array
    {
        $query = AccountsReceivable::query()->with('client', 'sale');
        $this->applyCommon($query, $filters, 'issued_at');
        $rows = $query->get()->map(fn (AccountsReceivable $account): array => [
            'client' => $account->client->full_name ?? $account->client->name ?? '',
            'sale' => $account->sale->invoice_number ?? '',
            'issued_at' => $this->date($account->issued_at),
            'due_at' => $this->date($account->due_at),
            'status' => $this->value($account->status),
            'total' => $this->money($account->total_amount),
            'paid' => $this->money($account->paid_amount),
            'pending' => $this->money($account->pending_amount),
        ])->values()->all();

        return $this->makeReport('accounts-receivable', $filters, ['Cliente', 'Venta', 'Emision', 'Vencimiento', 'Estado', 'Total', 'Cobrado', 'Pendiente'], $rows, [
            'cuentas_por_cobrar' => count($rows),
            'vencimientos' => count(array_filter($rows, fn (array $row): bool => $row['status'] === FinancialAccountStatusEnum::OVERDUE->value)),
            'pendientes' => count(array_filter($rows, fn (array $row): bool => in_array($row['status'], [FinancialAccountStatusEnum::PENDING->value, FinancialAccountStatusEnum::PARTIAL->value], true))),
            'service_total_receivable' => $this->number(data_get($this->accountsReceivableService->getStats(), 'total_receivable')),
        ], $this->seriesBy($rows, 'status', 'pending'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function activity(array $filters): array
    {
        $audit = AuditLog::query()->with('user');
        $this->applyCommon($audit, $filters);
        $notifications = Notification::query()->with('user');
        $this->applyCommon($notifications, $filters);
        /** @var array<int, array<string, mixed>> $rows */
        $rows = collect()
            ->merge($audit->latest('created_at')->limit(500)->get()->map(fn (AuditLog $log): array => ['date' => $this->date($log->created_at), 'source' => 'auditoria', 'user' => $log->user->name ?? '', 'type' => $log->event, 'description' => $log->description]))
            ->merge($notifications->latest('created_at')->limit(500)->get()->map(fn (Notification $notification): array => ['date' => $this->date($notification->created_at), 'source' => 'notificacion', 'user' => $notification->user->name ?? '', 'type' => $notification->type, 'description' => $notification->title]))
            ->sortByDesc('date')
            ->values()
            ->all();

        return $this->makeReport('activity', $filters, ['Fecha', 'Origen', 'Usuario', 'Tipo', 'Descripcion'], $rows, [
            'actividad' => count($rows),
            'auditoria' => AuditLog::query()->count(),
            'notificaciones' => Notification::query()->count(),
            'usuarios_activos' => AuditLog::query()->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
            'service_audit_today' => $this->int(data_get($this->auditLogService->getStats(), 'events_today')),
        ], $this->seriesBy($rows, 'source'));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function profitLoss(array $filters): array
    {
        $sales = $this->money($this->baseSales($filters)->sum('total_amount'));
        $purchases = $this->money($this->basePurchases($filters)->sum('total_amount'));
        $rows = [
            ['concept' => 'Ventas', 'amount' => $sales],
            ['concept' => 'Compras', 'amount' => $purchases],
            ['concept' => 'Resultado bruto', 'amount' => round($sales - $purchases, 2)],
        ];

        return $this->makeReport('profit-loss', $filters, ['Concepto', 'Monto'], $rows, ['ventas' => $sales, 'compras' => $purchases, 'resultado' => round($sales - $purchases, 2)], []);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  list<string>  $columns
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, mixed>  $summary
     * @param  array<int, array<string, mixed>>  $charts
     * @return array<string, mixed>
     */
    private function makeReport(string $type, array $filters, array $columns, array $rows, array $summary, array $charts): array
    {
        return [
            'meta' => $this->meta($type, $this->label($type), $filters),
            'summary' => $summary,
            'columns' => $columns,
            'rows' => $rows,
            'charts' => $charts,
            'totals' => $this->totals($rows),
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function meta(string $type, string $title, array $filters): array
    {
        return ['type' => $type, 'title' => $title, 'filters' => $filters, 'generated_at' => now()->toISOString()];
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<PurchaseOrder>
     */
    private function basePurchases(array $filters): Builder
    {
        $query = PurchaseOrder::query();
        $this->applyPurchaseFilters($query, $filters);

        return $query;
    }

    /**
     * @param  Builder<PurchaseOrder>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyPurchaseFilters(Builder $query, array $filters): void
    {
        $this->applyCommon($query, $filters, 'order_date');
        if ($supplier = $this->filter($filters, 'supplier_id')) {
            $query->where('supplier_id', $supplier);
        }
        if ($warehouse = $this->filter($filters, 'warehouse_id')) {
            $query->where('warehouse_id', $warehouse);
        }
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<Sale>
     */
    private function baseSales(array $filters): Builder
    {
        $query = Sale::query();
        $this->applySaleFilters($query, $filters);

        return $query;
    }

    /**
     * @param  Builder<Sale>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applySaleFilters(Builder $query, array $filters): void
    {
        $this->applyCommon($query, $filters, 'sale_date');
        if ($client = $this->filter($filters, 'client_id')) {
            $query->where('client_id', $client);
        }
        if ($warehouse = $this->filter($filters, 'warehouse_id')) {
            $query->where('warehouse_id', $warehouse);
        }
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<TransferOrder>
     */
    private function baseTransfers(array $filters): Builder
    {
        $query = TransferOrder::query();
        $this->applyCommon($query, $filters);
        if ($warehouse = $this->filter($filters, 'warehouse_id')) {
            $query->where(fn (Builder $sub) => $sub->where('origin_warehouse_id', $warehouse)->orWhere('destination_warehouse_id', $warehouse));
        }

        return $query;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<StockCount>
     */
    private function baseStockCounts(array $filters): Builder
    {
        $query = StockCount::query();
        $this->applyCommon($query, $filters);
        if ($warehouse = $this->filter($filters, 'warehouse_id')) {
            $query->where('warehouse_id', $warehouse);
        }

        return $query;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return Builder<WarehouseProduct>
     */
    private function baseStock(array $filters): Builder
    {
        $query = WarehouseProduct::query()->with('warehouse', 'product.category');
        if ($warehouse = $this->filter($filters, 'warehouse_id')) {
            $query->where('warehouse_id', $warehouse);
        }
        if ($product = $this->filter($filters, 'product_id')) {
            $query->where('product_id', $product);
        }
        if ($category = $this->filter($filters, 'category_id')) {
            $query->whereHas('product', fn (Builder $productQuery) => $productQuery->where('category_id', $category));
        }
        if ($search = $this->filter($filters, 'search')) {
            $query->whereHas('product', fn (Builder $productQuery) => $productQuery->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
        }

        return $query;
    }

    /**
     * @param  Builder<InventoryMovement>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyMovementFilters(Builder $query, array $filters): void
    {
        $this->applyCommon($query, $filters);
        foreach (['product_id', 'warehouse_id'] as $field) {
            if ($value = $this->filter($filters, $field)) {
                $query->where($field, $value);
            }
        }
        if ($user = $this->filter($filters, 'user_id')) {
            $query->where('created_by', $user);
        }
        if ($type = $this->filter($filters, 'type')) {
            $query->where('movement_type', $type);
        }
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyCommon(Builder $query, array $filters, string $dateColumn = 'created_at'): void
    {
        $this->applyDate($query, $dateColumn, $filters);
        if ($status = $this->filter($filters, 'status')) {
            $query->where('status', $status);
        }
        if ($search = $this->filter($filters, 'search')) {
            $table = $query->getModel()->getTable();
            $columns = array_filter(
                ['number', 'order_number', 'invoice_number', 'transfer_number', 'notes', 'description', 'title', 'event', 'module'],
                fn (string $column): bool => Schema::hasColumn($table, $column),
            );
            $query->where(function (Builder $sub) use ($search, $columns): void {
                foreach (['number', 'order_number', 'invoice_number', 'transfer_number', 'notes', 'description', 'title', 'event', 'module'] as $column) {
                    if (in_array($column, $columns, true)) {
                        $sub->orWhere($column, 'like', "%{$search}%");
                    }
                }
            });
        }
    }

    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyDate(Builder $query, string $column, array $filters): void
    {
        if ($from = $this->filter($filters, 'date_from')) {
            $query->whereDate($column, '>=', $from);
        }
        if ($to = $this->filter($filters, 'date_to')) {
            $query->whereDate($column, '<=', $to);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<string, mixed>
     */
    private function totals(array $rows): array
    {
        $total = collect($rows)->flatMap(fn (array $row): array => array_values($row))->filter(fn (mixed $value): bool => is_numeric($value))->sum();

        return ['rows' => count($rows), 'numeric_total' => round($this->number($total), 2)];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array{label: string, value: float|int}>
     */
    private function seriesBy(array $rows, string $labelKey, ?string $valueKey = null): array
    {
        return collect($rows)->groupBy(fn (array $row): string => $this->value($row[$labelKey] ?? 'Sin dato'))->map(fn (Collection $group, string $label): array => ['label' => $label, 'value' => $valueKey ? round($group->sum(fn (array $row): float => $this->number($row[$valueKey] ?? 0)), 2) : $group->count()])->values()->all();
    }

    private function label(string $type): string
    {
        return match ($type) {
            'inventory' => 'Inventario',
            'purchases' => 'Compras',
            'sales' => 'Ventas',
            'transfers' => 'Transferencias',
            'stock-counts' => 'Conteos físicos',
            'customer-returns' => 'Devoluciones de clientes',
            'supplier-returns' => 'Devoluciones de proveedores',
            'kardex' => 'Kardex',
            'accounts-payable' => 'Cuentas por pagar',
            'accounts-receivable' => 'Cuentas por cobrar',
            'activity' => 'Actividad, auditoría y notificaciones',
            'profit-loss' => 'Resumen por período',
            default => 'Centro de reportes',
        };
    }

    /** @param array<string, mixed> $filters */
    private function filter(array $filters, string $key): ?string
    {
        $value = $filters[$key] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }

    private function value(mixed $value): string
    {
        return $value instanceof BackedEnum ? (string) $value->value : (is_scalar($value) ? (string) $value : '');
    }

    private function date(mixed $value): string
    {
        return $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : (is_scalar($value) ? (string) $value : '');
    }

    private function int(mixed $value): int
    {
        return is_numeric($value) ? (int) $value : 0;
    }

    private function number(mixed $value): float
    {
        return is_numeric($value) ? (float) $value : 0.0;
    }

    private function money(mixed $value): float
    {
        return round($this->number($value), 2);
    }
}
