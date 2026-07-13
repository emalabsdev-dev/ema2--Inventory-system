<?php

declare(strict_types=1);

namespace App\Services\Purchase;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\PurchaseStatusEnum;
use App\Models\AccountsPayable;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseService
{
    public function listPurchaseOrders(Request $request): mixed
    {
        $sortBy = $request->string('sort_by', 'order_date')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = [
            'order_number' => 'order_number',
            'supplier' => 'supplier_id',
            'order_date' => 'order_date',
            'total_amount' => 'total_amount',
            'payment_status' => 'payment_status',
            'status' => 'status',
            'created_at' => 'created_at',
        ];

        return PurchaseOrder::with('supplier', 'warehouse', 'items')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('order_number', 'ilike', "%{$search}%")
                        ->orWhereHas('supplier', fn ($s) => $s->where('company_name', 'ilike', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->when($request->filled('payment_status'), function ($q) use ($request) {
                $q->where('payment_status', $request->string('payment_status'));
            })
            ->when($request->filled('supplier_id'), function ($q) use ($request) {
                $q->where('supplier_id', $request->string('supplier_id'));
            })
            ->orderBy($sortable[$sortBy] ?? 'order_date', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $validated
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_cost: float}>  $items
     */
    public function createPurchaseOrder(array $validated, array $items, ?string $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($validated, $items, $userId) {
            $subtotal = collect($items)->sum(fn (array $item) => $item['quantity'] * $item['unit_cost']);
            $tax = $subtotal * (floatval($validated['tax_percentage'] ?? 0) / 100);
            $discount = $subtotal * (floatval($validated['discount_percentage'] ?? 0) / 100);
            $shipping = floatval($validated['shipping_cost'] ?? 0);
            $total = $subtotal + $tax - $discount + $shipping;

            $order = PurchaseOrder::create([
                'supplier_id' => $validated['supplier_id'],
                'warehouse_id' => $validated['warehouse_id'] ?? null,
                'order_date' => $validated['order_date'],
                'expected_date' => $validated['expected_date'] ?? null,
                'currency' => $validated['currency'] ?? 'USD',
                'payment_method' => $validated['payment_method'] ?? 'bank_transfer',
                'payment_status' => $validated['payment_status'] ?? 'draft',
                'status' => $validated['status'] ?? 'draft',
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'tax_percentage' => $validated['tax_percentage'] ?? 0,
                'tax_amount' => $tax,
                'discount_percentage' => $validated['discount_percentage'] ?? 0,
                'discount_amount' => $discount,
                'shipping_cost' => $shipping,
                'total_amount' => $total,
            ]);

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['product_name'],
                    'sku' => $item['sku'] ?? null,
                    'quantity' => $item['quantity'],
                    'received_quantity' => 0,
                    'pending_quantity' => $item['quantity'],
                    'unit_cost' => $item['unit_cost'],
                    'subtotal' => $item['quantity'] * $item['unit_cost'],
                ]);
            }

            $this->syncSupplierTotals($order->supplier_id);

            if (($validated['status'] ?? null) === PurchaseStatusEnum::RECEIVED->value) {
                $this->processInventoryReceipt($order, (string) $userId);
                $this->ensureAccountsPayable($order);
            }

            $order->load('items.product', 'supplier', 'warehouse', 'inventoryMovements.product', 'inventoryMovements.warehouse', 'inventoryMovements.user');

            return $order;
        });
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $validated
     * @param  array<int, array{product_id?: string|null, product_name: string, sku?: string|null, quantity: int, unit_cost: float}>|null  $items
     */
    public function updatePurchaseOrder(PurchaseOrder $purchaseOrder, array $validated, ?array $items, ?string $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($purchaseOrder, $validated, $items, $userId) {
            /** @var PurchaseOrder $purchaseOrder */
            $purchaseOrder = PurchaseOrder::lockForUpdate()->findOrFail($purchaseOrder->id);

            if ($items !== null && $purchaseOrder->items()->where('received_quantity', '>', 0)->exists()) {
                throw ValidationException::withMessages(['items' => ['No se pueden modificar productos de una orden con recepciones registradas.']]);
            }

            $fields = [];
            $originalSupplierId = $purchaseOrder->supplier_id;
            foreach (['supplier_id', 'warehouse_id', 'order_date', 'expected_date', 'currency', 'payment_method', 'payment_status', 'status', 'notes', 'tax_percentage', 'discount_percentage', 'shipping_cost'] as $f) {
                if (array_key_exists($f, $validated)) {
                    $fields[$f] = $validated[$f];
                }
            }

            if ($items !== null) {
                $subtotal = collect($items)->sum(fn (array $item) => $item['quantity'] * $item['unit_cost']);
                $tax = $subtotal * (floatval($fields['tax_percentage'] ?? $purchaseOrder->tax_percentage) / 100);
                $discount = $subtotal * (floatval($fields['discount_percentage'] ?? $purchaseOrder->discount_percentage) / 100);
                $shipping = floatval($fields['shipping_cost'] ?? $purchaseOrder->shipping_cost);
                $fields['subtotal'] = $subtotal;
                $fields['tax_amount'] = $tax;
                $fields['discount_amount'] = $discount;
                $fields['shipping_cost'] = $shipping;
                $fields['total_amount'] = $subtotal + $tax - $discount + $shipping;

                $purchaseOrder->items()->delete();
                foreach ($items as $item) {
                    $purchaseOrder->items()->create([
                        'product_id' => $item['product_id'] ?? null,
                        'product_name' => $item['product_name'],
                        'sku' => $item['sku'] ?? null,
                        'quantity' => $item['quantity'],
                        'received_quantity' => 0,
                        'pending_quantity' => $item['quantity'],
                        'unit_cost' => $item['unit_cost'],
                        'subtotal' => $item['quantity'] * $item['unit_cost'],
                    ]);
                }
            } elseif (array_intersect(['tax_percentage', 'discount_percentage', 'shipping_cost'], array_keys($fields)) !== []) {
                $subtotal = floatval($purchaseOrder->subtotal);
                $tax = $subtotal * (floatval($fields['tax_percentage'] ?? $purchaseOrder->tax_percentage) / 100);
                $discount = $subtotal * (floatval($fields['discount_percentage'] ?? $purchaseOrder->discount_percentage) / 100);
                $shipping = floatval($fields['shipping_cost'] ?? $purchaseOrder->shipping_cost);

                $fields['tax_amount'] = $tax;
                $fields['discount_amount'] = $discount;
                $fields['shipping_cost'] = $shipping;
                $fields['total_amount'] = $subtotal + $tax - $discount + $shipping;
            }

            if ($fields !== []) {
                $purchaseOrder->update($fields);
            }

            if (($fields['status'] ?? null) === PurchaseStatusEnum::RECEIVED->value || $purchaseOrder->status === PurchaseStatusEnum::RECEIVED) {
                $this->processInventoryReceipt($purchaseOrder, (string) $userId);
                $this->ensureAccountsPayable($purchaseOrder);
            }

            $this->syncSupplierTotals($purchaseOrder->supplier_id);
            if ($originalSupplierId !== $purchaseOrder->supplier_id) {
                $this->syncSupplierTotals($originalSupplierId);
            }

            $purchaseOrder->load('items.product', 'supplier', 'warehouse', 'inventoryMovements.product', 'inventoryMovements.warehouse', 'inventoryMovements.user');

            return $purchaseOrder;
        });
    }

    public function deletePurchaseOrder(PurchaseOrder $purchaseOrder): void
    {
        $purchaseOrder->items()->delete();
        $purchaseOrder->delete();
        $this->syncSupplierTotals($purchaseOrder->supplier_id);
    }

    /** @param array<int, string> $ids */
    public function bulkDeletePurchaseOrders(array $ids): void
    {
        $supplierIds = PurchaseOrder::whereIn('id', $ids)->pluck('supplier_id')->unique()->values();

        DB::transaction(function () use ($ids, $supplierIds): void {
            PurchaseOrder::whereIn('id', $ids)->each(function (PurchaseOrder $order): void {
                $order->items()->delete();
                $order->delete();
            });

            foreach ($supplierIds as $supplierId) {
                /** @var string $supplierId */
                $this->syncSupplierTotals($supplierId);
            }
        });
    }

    /**
     * @param  array<int, array{purchase_order_item_id: string, received_quantity: int}>  $items
     */
    public function receivePurchase(string $id, array $items, string $userId): PurchaseOrder
    {
        $order = PurchaseOrder::findOrFail($id);

        $received = DB::transaction(function () use ($order, $items, $userId): PurchaseOrder {
            /** @var PurchaseOrder $order */
            $order = PurchaseOrder::lockForUpdate()->findOrFail($order->id);
            $this->receivePartialItems($order, $items, $userId);

            return $order->load('items.product', 'supplier', 'warehouse', 'inventoryMovements.product', 'inventoryMovements.warehouse', 'inventoryMovements.user');
        });

        return $received;
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        $totalPendingAmount = PurchaseOrder::whereIn('status', ['draft', 'approved', 'ordered', 'sent', 'partial_received'])->sum('total_amount');
        $ordersSent = PurchaseOrder::whereIn('status', ['ordered', 'sent'])->count();
        $pendingReceived = PurchaseOrder::whereIn('status', ['ordered', 'sent', 'partial_received'])->whereNotNull('expected_date')->where('expected_date', '>=', now())->count();
        $overdueCount = PurchaseOrder::where('payment_status', 'overdue')->count();

        return [
            'total_pending_amount' => (float) $totalPendingAmount,
            'orders_sent' => $ordersSent,
            'pending_received' => $pendingReceived,
            'overdue_payments' => $overdueCount,
        ];
    }

    public function syncSupplierTotals(string $supplierId): void
    {
        $ordersQuery = PurchaseOrder::where('supplier_id', $supplierId);

        Supplier::whereKey($supplierId)->update([
            'total_orders' => (clone $ordersQuery)->count(),
            'total_spent' => (float) (clone $ordersQuery)->sum('total_amount'),
            'last_order_date' => (clone $ordersQuery)->max('order_date'),
        ]);
    }

    public function processInventoryReceipt(PurchaseOrder $order, string $userId): void
    {
        /** @var PurchaseOrder $order */
        $order = PurchaseOrder::lockForUpdate()->findOrFail($order->id);
        $items = $order->items()->get()->map(fn (PurchaseOrderItem $item): array => [
            'purchase_order_item_id' => $item->id,
            'received_quantity' => (int) $item->pending_quantity,
        ])->filter(fn (array $item): bool => $item['received_quantity'] > 0)->values()->all();

        if ($items === []) {
            return;
        }

        /** @var array<int, array{purchase_order_item_id: string, received_quantity: int}> $items */
        $this->receivePartialItems($order, $items, $userId);
        $order->refresh();
        if ($order->status === PurchaseStatusEnum::RECEIVED) {
            $this->ensureAccountsPayable($order);
        }
    }

    public function ensureAccountsPayable(PurchaseOrder $order): void
    {
        AccountsPayable::firstOrCreate(
            ['purchase_order_id' => $order->id],
            [
                'supplier_id' => $order->supplier_id,
                'total_amount' => $order->total_amount,
                'paid_amount' => 0,
                'pending_amount' => $order->total_amount,
                'issued_at' => $order->order_date,
                'due_at' => $order->expected_date,
                'status' => FinancialAccountStatusEnum::PENDING->value,
            ]
        );
    }

    /**
     * @param  array<int, array{purchase_order_item_id: string, received_quantity: int}>  $items
     */
    public function receivePartialItems(PurchaseOrder $order, array $items, string $userId): void
    {
        if ($order->status === PurchaseStatusEnum::CANCELLED) {
            throw ValidationException::withMessages(['status' => ['No se pueden recibir órdenes canceladas.']]);
        }

        if ($order->status === PurchaseStatusEnum::RECEIVED && (int) $order->items()->sum('pending_quantity') === 0) {
            throw ValidationException::withMessages(['status' => ['La orden ya fue recibida completamente.']]);
        }

        if ($order->warehouse_id === null) {
            throw ValidationException::withMessages(['warehouse_id' => ['No se puede recibir una compra sin almacén destino.']]);
        }

        $itemIds = array_map(fn (array $item): string => $item['purchase_order_item_id'], $items);
        if (count($itemIds) !== count(array_unique($itemIds))) {
            throw ValidationException::withMessages(['items' => ['No se permiten productos repetidos en una recepción.']]);
        }

        foreach ($items as $receivedItem) {
            /** @var PurchaseOrderItem $item */
            $item = PurchaseOrderItem::where('purchase_order_id', $order->id)
                ->whereKey($receivedItem['purchase_order_item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $this->receiveItem($order, $item, (int) $receivedItem['received_quantity'], $userId);
        }

        $pending = (int) $order->items()->sum('pending_quantity');
        $status = $pending === 0 ? PurchaseStatusEnum::RECEIVED->value : PurchaseStatusEnum::PARTIAL_RECEIVED->value;

        $order->forceFill([
            'status' => $status,
            'received_at' => $order->received_at ?? now(),
            'inventory_processed_at' => $pending === 0 ? now() : null,
        ])->save();

        if ($pending === 0) {
            app(NotificationService::class)->createNotification(
                type: 'purchase.received',
                category: NotificationCategoryEnum::Purchase,
                title: 'Compra recibida: '.$order->order_number,
                message: "La orden de compra {$order->order_number} ha sido recibida completamente.",
                level: NotificationLevelEnum::Success,
                data: ['order_number' => $order->order_number, 'supplier_id' => $order->supplier_id, 'total_amount' => $order->total_amount],
                icon: 'shopping-cart',
                actionUrl: "/purchases/{$order->id}",
                userId: $userId,
            );
        } else {
            app(NotificationService::class)->createNotification(
                type: 'purchase.partial_received',
                category: NotificationCategoryEnum::Purchase,
                title: 'Recepción parcial: '.$order->order_number,
                message: "Se recibieron productos parcialmente en la orden {$order->order_number}.",
                level: NotificationLevelEnum::Info,
                data: ['order_number' => $order->order_number, 'pending_quantity' => $pending],
                icon: 'shopping-cart',
                actionUrl: "/purchases/{$order->id}",
                userId: $userId,
            );
        }
    }

    public function receiveItem(PurchaseOrder $order, PurchaseOrderItem $item, int $quantity, string $userId): void
    {
        if ($item->product_id === null || ! Product::whereKey($item->product_id)->exists()) {
            throw ValidationException::withMessages(['items' => ["El producto {$item->product_name} no existe o no está vinculado al catálogo."]]);
        }

        if ($quantity <= 0) {
            throw ValidationException::withMessages(['items' => ['La cantidad recibida debe ser mayor que cero.']]);
        }

        if ($quantity > (int) $item->pending_quantity) {
            throw ValidationException::withMessages(['items' => ['No se puede recibir más cantidad que la pendiente.']]);
        }

        /** @var WarehouseProduct|null $stock */
        $stock = WarehouseProduct::where('warehouse_id', $order->warehouse_id)
            ->where('product_id', $item->product_id)
            ->lockForUpdate()
            ->first();

        if (! $stock) {
            $stock = WarehouseProduct::create([
                'warehouse_id' => $order->warehouse_id,
                'product_id' => $item->product_id,
                'quantity' => 0,
                'reserved_quantity' => 0,
                'available_quantity' => 0,
                'minimum_stock' => 0,
                'maximum_stock' => 0,
            ]);
            $stock = WarehouseProduct::whereKey($stock->id)->lockForUpdate()->firstOrFail();
        }

        $stockBefore = (int) $stock->quantity;
        $stockAfter = $stockBefore + $quantity;
        $reserved = (int) $stock->reserved_quantity;

        $stock->update([
            'quantity' => $stockAfter,
            'available_quantity' => max(0, $stockAfter - $reserved),
        ]);

        InventoryMovement::create([
            'warehouse_product_id' => $stock->id,
            'warehouse_id' => $order->warehouse_id,
            'product_id' => $item->product_id,
            'movement_type' => InventoryMovementTypeEnum::PURCHASE->value,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'reference_type' => PurchaseOrder::class,
            'reference_id' => $order->id,
            'notes' => "Recepción automática de orden {$order->order_number}.",
            'created_by' => $userId,
        ]);

        $received = (int) $item->received_quantity + $quantity;
        $pending = (int) $item->quantity - $received;
        if ($pending < 0) {
            throw ValidationException::withMessages(['items' => ['La cantidad pendiente no puede quedar negativa.']]);
        }

        $item->update([
            'received_quantity' => $received,
            'pending_quantity' => $pending,
        ]);
    }
}
