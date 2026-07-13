<?php

declare(strict_types=1);

namespace App\Services\Sale;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\SaleStatusEnum;
use App\Models\AccountsReceivable;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SaleService
{
    /** @return LengthAwarePaginator<int, Sale> */
    public function listSales(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'sale_date')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['invoice_number', 'sale_date', 'total_amount', 'payment_status', 'status', 'created_at'];

        return Sale::with('client', 'warehouse', 'items')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->where('invoice_number', 'ilike', "%{$search}%")
                        ->orWhereHas('client', fn ($client) => $client->where('name', 'ilike', "%{$search}%")->orWhere('email', 'ilike', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('payment_status'), fn ($query) => $query->where('payment_status', $request->string('payment_status')))
            ->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->string('client_id')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'sale_date', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_price: float}>|null  $items
     */
    public function saveSale(Sale $sale, array $validated, ?array $items): Sale
    {
        $itemsForTotals = $items ?? $sale->items()->get(['product_id', 'product_name', 'sku', 'quantity', 'unit_price'])->toArray();
        $subtotal = collect($itemsForTotals)->sum(function ($item) {
            $item = (array) $item;
            $qty = $item['quantity'] ?? 0;
            $price = $item['unit_price'] ?? 0;

            /** @var int $qty */
            /** @var float|int $price */
            return intval($qty) * floatval($price);
        });
        $taxPct = $validated['tax_percentage'] ?? $sale->tax_percentage ?? 0;
        $discPct = $validated['discount_percentage'] ?? $sale->discount_percentage ?? 0;
        /** @var float|int $taxPct */
        /** @var float|int $discPct */
        $tax = $subtotal * (floatval($taxPct) / 100);
        $discount = $subtotal * (floatval($discPct) / 100);

        $sale->fill([
            'client_id' => $validated['client_id'] ?? $sale->client_id,
            'warehouse_id' => $validated['warehouse_id'] ?? $sale->warehouse_id,
            'sale_date' => $validated['sale_date'] ?? $sale->sale_date ?? now()->toDateString(),
            'due_date' => $validated['due_date'] ?? $sale->due_date,
            'currency' => $validated['currency'] ?? $sale->currency ?? 'USD',
            'payment_method' => $validated['payment_method'] ?? $sale->payment_method ?? 'cash',
            'payment_status' => $validated['payment_status'] ?? $sale->payment_status ?? 'pending',
            'status' => $validated['status'] ?? $sale->status ?? 'pending',
            'notes' => $validated['notes'] ?? $sale->notes,
            'subtotal' => $subtotal,
            'tax_percentage' => $validated['tax_percentage'] ?? $sale->tax_percentage ?? 0,
            'tax_amount' => $tax,
            'discount_percentage' => $validated['discount_percentage'] ?? $sale->discount_percentage ?? 0,
            'discount_amount' => $discount,
            'total_amount' => $subtotal + $tax - $discount,
        ])->save();

        if ($items !== null) {
            $sale->items()->delete();
            foreach ($items as $item) {
                $product = ! empty($item['product_id']) ? Product::find($item['product_id']) : null;
                $sale->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['product_name'],
                    'sku' => $item['sku'] ?? $product?->sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['quantity'] * $item['unit_price'],
                ]);
            }
        }

        return $sale->load('items.product', 'client', 'warehouse');
    }

    public function processInventoryDelivery(Sale $sale, string $userId, bool $consumeReservation = false): void
    {
        /** @var Sale $sale */
        $sale = Sale::lockForUpdate()->findOrFail($sale->id);

        if ($sale->inventory_processed_at !== null) {
            return;
        }

        if ($sale->warehouse_id === null) {
            throw ValidationException::withMessages(['warehouse_id' => ['No se puede completar una venta sin almacén.']]);
        }

        $items = $sale->items()->get();
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => ['No se puede completar una venta sin productos.']]);
        }

        foreach ($items as $item) {
            $this->deliverItem($sale, $item, $userId, $consumeReservation);
        }

        $sale->forceFill([
            'delivered_at' => $sale->delivered_at ?? now(),
            'inventory_processed_at' => now(),
        ])->save();

        app(NotificationService::class)->createNotification(
            type: 'sale.completed',
            category: NotificationCategoryEnum::Sale,
            title: 'Venta completada: '.$sale->invoice_number,
            message: "La venta {$sale->invoice_number} ha sido procesada y el inventario actualizado.",
            level: NotificationLevelEnum::Success,
            data: ['invoice_number' => $sale->invoice_number, 'client_id' => $sale->client_id, 'total_amount' => $sale->total_amount],
            icon: 'check-circle',
            actionUrl: "/sales/{$sale->id}",
            userId: $userId,
        );
    }

    public function isReservationStatus(Sale $sale): bool
    {
        return in_array($sale->status, [SaleStatusEnum::PENDING, SaleStatusEnum::APPROVED], true) && $sale->inventory_processed_at === null;
    }

    public function hasReservation(Sale $sale): bool
    {
        return $this->isReservationStatus($sale);
    }

    public function statusValue(mixed $status): string
    {
        if ($status instanceof SaleStatusEnum) {
            return $status->value;
        }
        if (is_scalar($status)) {
            return (string) $status;
        }

        return '';
    }

    public function ensureAccountsReceivable(Sale $sale): void
    {
        AccountsReceivable::firstOrCreate(
            ['sale_id' => $sale->id],
            [
                'client_id' => $sale->client_id,
                'total_amount' => $sale->total_amount,
                'paid_amount' => 0,
                'pending_amount' => $sale->total_amount,
                'issued_at' => $sale->sale_date,
                'due_at' => $sale->due_date,
                'status' => FinancialAccountStatusEnum::PENDING->value,
            ]
        );
    }

    /**
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_price: float}>  $items
     */
    public function itemsMatchExistingReservation(Sale $sale, array $items): bool
    {
        $existing = $sale->items()->get(['product_id', 'quantity'])
            ->groupBy('product_id')
            ->map(fn ($rows) => $rows->sum('quantity'))
            ->sortKeys()
            ->all();

        $incoming = collect($items)
            ->filter(fn (array $item): bool => ! empty($item['product_id']))
            ->groupBy('product_id')
            ->map(fn ($rows) => $rows->sum('quantity'))
            ->sortKeys()
            ->all();

        return $existing === $incoming;
    }

    public function reserveSale(Sale $sale): void
    {
        /** @var Sale $sale */
        $sale = Sale::lockForUpdate()->findOrFail($sale->id);

        if (! $this->isReservationStatus($sale)) {
            return;
        }

        if ($sale->warehouse_id === null) {
            throw ValidationException::withMessages(['warehouse_id' => ['No se puede reservar una venta sin almacén.']]);
        }

        $items = $sale->items()->get();
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => ['No se puede reservar una venta sin productos.']]);
        }

        foreach ($items as $item) {
            $this->reserveItem($sale, $item);
        }
    }

    public function releaseSaleReservation(Sale $sale): void
    {
        if ($sale->warehouse_id === null) {
            return;
        }

        foreach ($sale->items()->get() as $item) {
            if ($item->product_id === null) {
                continue;
            }

            /** @var WarehouseProduct|null $stock */
            $stock = WarehouseProduct::where('warehouse_id', $sale->warehouse_id)
                ->where('product_id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                continue;
            }

            $reserved = (int) $stock->reserved_quantity - (int) $item->quantity;
            if ($reserved < 0) {
                throw ValidationException::withMessages(['items' => ['La reserva no puede quedar negativa.']]);
            }

            $stock->update([
                'reserved_quantity' => $reserved,
                'available_quantity' => (int) $stock->quantity - $reserved,
            ]);
        }
    }

    public function reserveItem(Sale $sale, SaleItem $item): void
    {
        if ($item->product_id === null || ! Product::whereKey($item->product_id)->exists()) {
            throw ValidationException::withMessages(['items' => ["El producto {$item->product_name} no existe o no está vinculado al catálogo."]]);
        }

        /** @var WarehouseProduct|null $stock */
        $stock = WarehouseProduct::where('warehouse_id', $sale->warehouse_id)
            ->where('product_id', $item->product_id)
            ->lockForUpdate()
            ->first();

        if (! $stock || (int) $stock->available_quantity < (int) $item->quantity) {
            throw ValidationException::withMessages(['items' => ['No existe stock suficiente para reservar la venta.']]);
        }

        $reserved = (int) $stock->reserved_quantity + (int) $item->quantity;
        $available = (int) $stock->quantity - $reserved;
        if ($available < 0) {
            throw ValidationException::withMessages(['items' => ['No existe stock suficiente para reservar la venta.']]);
        }

        $stock->update([
            'reserved_quantity' => $reserved,
            'available_quantity' => $available,
        ]);
    }

    public function deliverItem(Sale $sale, SaleItem $item, string $userId, bool $consumeReservation): void
    {
        if ($item->product_id === null || ! Product::whereKey($item->product_id)->exists()) {
            throw ValidationException::withMessages(['items' => ["El producto {$item->product_name} no existe o no está vinculado al catálogo."]]);
        }

        /** @var WarehouseProduct|null $stock */
        $stock = WarehouseProduct::where('warehouse_id', $sale->warehouse_id)
            ->where('product_id', $item->product_id)
            ->lockForUpdate()
            ->first();

        if (! $stock) {
            throw ValidationException::withMessages(['items' => ['El producto seleccionado no tiene stock en el almacén seleccionado.']]);
        }

        $stockBefore = (int) $stock->quantity;
        $quantity = (int) $item->quantity;
        $stockAfter = $stockBefore - $quantity;
        $reservedBefore = (int) $stock->reserved_quantity;
        $reservedAfter = $consumeReservation ? $reservedBefore - $quantity : $reservedBefore;
        $availableForSale = (int) $stock->available_quantity + ($consumeReservation ? $quantity : 0);

        if ($stockAfter < 0 || $reservedAfter < 0 || $availableForSale < $quantity) {
            throw ValidationException::withMessages(['items' => ['No existe stock suficiente para completar la venta.']]);
        }

        $availableAfter = $stockAfter - $reservedAfter;
        if ($availableAfter < 0) {
            throw ValidationException::withMessages(['items' => ['El stock disponible no puede quedar negativo.']]);
        }

        $stock->update([
            'quantity' => $stockAfter,
            'reserved_quantity' => $reservedAfter,
            'available_quantity' => $availableAfter,
        ]);

        InventoryMovement::create([
            'warehouse_product_id' => $stock->id,
            'warehouse_id' => $sale->warehouse_id,
            'product_id' => $item->product_id,
            'movement_type' => InventoryMovementTypeEnum::SALE->value,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'reference_type' => Sale::class,
            'reference_id' => $sale->id,
            'notes' => "Salida automática por venta {$sale->invoice_number}.",
            'created_by' => $userId,
        ]);
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'monthly_total' => (float) Sale::whereMonth('sale_date', now()->month)->whereYear('sale_date', now()->year)->sum('total_amount'),
            'transactions' => Sale::count(),
            'refunded' => Sale::where('status', 'refunded')->count(),
            'average_ticket' => (float) Sale::avg('total_amount'),
            'pending_payments' => Sale::where('payment_status', 'pending')->count(),
            'reserved_sales' => Sale::whereIn('status', [SaleStatusEnum::PENDING->value, SaleStatusEnum::APPROVED->value])->whereNull('inventory_processed_at')->count(),
        ];
    }
}
