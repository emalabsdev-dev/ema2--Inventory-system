<?php

declare(strict_types=1);

namespace App\Services\SupplierReturn;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\ReturnStatusEnum;
use App\Models\InventoryMovement;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\SupplierReturn;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplierReturnService
{
    /** @return LengthAwarePaginator<int, SupplierReturn> */
    public function listReturns(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['number', 'status', 'completed_at', 'created_at'];

        return SupplierReturn::with('purchaseOrder.supplier', 'warehouse', 'createdBy')->withCount('items')->withSum('items', 'quantity')
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(fn ($sub) => $sub->where('number', 'ilike', "%{$search}%")->orWhere('reason', 'ilike', "%{$search}%")->orWhereHas('purchaseOrder', fn ($order) => $order->where('order_number', 'ilike', "%{$search}%")));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->string('warehouse_id')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)->paginate($request->integer('per_page', 15));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{purchase_order_item_id: string, product_id: string, quantity: int, reason?: string|null}>  $items
     */
    public function createReturn(array $validated, array $items, ?string $userId): SupplierReturn
    {
        $return = SupplierReturn::create(['purchase_order_id' => $validated['purchase_order_id'], 'warehouse_id' => $validated['warehouse_id'], 'created_by' => $userId, 'status' => $validated['status'] ?? ReturnStatusEnum::DRAFT->value, 'reason' => $validated['reason'] ?? null, 'notes' => $validated['notes'] ?? null]);
        $this->syncItems($return, $items);
        if (($validated['status'] ?? null) === ReturnStatusEnum::COMPLETED->value) {
            $this->completeReturnInternal($return, (string) $userId);
        }

        return $return->loadAll();
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{purchase_order_item_id: string, product_id: string, quantity: int, reason?: string|null}>|null  $items
     */
    public function updateReturn(SupplierReturn $supplierReturn, array $validated, ?array $items, ?string $userId): SupplierReturn
    {
        $supplierReturn = SupplierReturn::lockForUpdate()->findOrFail($supplierReturn->id);
        $this->ensureEditable($supplierReturn);
        $fields = [];
        foreach (['purchase_order_id', 'warehouse_id', 'status', 'reason', 'notes'] as $field) {
            if (array_key_exists($field, $validated)) {
                $fields[$field] = $validated[$field];
            }
        }
        if ($fields !== []) {
            $supplierReturn->update($fields);
        }
        if ($items !== null) {
            $this->syncItems($supplierReturn, $items);
        }
        if (($fields['status'] ?? null) === ReturnStatusEnum::COMPLETED->value) {
            $this->completeReturnInternal($supplierReturn, (string) $userId);
        }

        return $supplierReturn->loadAll();
    }

    public function deleteReturn(SupplierReturn $supplierReturn): void
    {
        $this->ensureEditable($supplierReturn);
        $supplierReturn->items()->delete();
        $supplierReturn->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteReturns(array $ids): void
    {
        SupplierReturn::whereIn('id', $ids)->each(function (SupplierReturn $return): void {
            $this->ensureEditable($return);
            $return->items()->delete();
            $return->delete();
        });
    }

    public function restoreReturn(string $id): SupplierReturn
    {
        $return = SupplierReturn::onlyTrashed()->findOrFail($id);
        $return->restore();

        return $return->fresh()?->loadAll() ?? $return->loadAll();
    }

    public function completeReturn(string $id, string $userId): SupplierReturn
    {
        $return = SupplierReturn::lockForUpdate()->findOrFail($id);
        $this->completeReturnInternal($return, $userId);

        return $return->loadAll();
    }

    /** @param array<int, array{purchase_order_item_id: string, product_id: string, quantity: int, reason?: string|null}> $items */
    public function syncItems(SupplierReturn $return, array $items): void
    {
        $order = PurchaseOrder::whereKey($return->purchase_order_id)->firstOrFail();
        if ($order->warehouse_id !== $return->warehouse_id) {
            throw ValidationException::withMessages(['warehouse_id' => ['El almacén no corresponde a la compra seleccionada.']]);
        }
        $return->items()->delete();
        foreach ($items as $item) {
            $orderItem = PurchaseOrderItem::where('purchase_order_id', $return->purchase_order_id)->whereKey($item['purchase_order_item_id'])->firstOrFail();
            if ($orderItem->product_id !== $item['product_id']) {
                throw ValidationException::withMessages(['items' => ['El producto no corresponde al documento origen.']]);
            }
            $available = (int) $orderItem->received_quantity - $this->returnedSupplierQuantity($orderItem->id, $return->id);
            if ($item['quantity'] > $available) {
                throw ValidationException::withMessages(['items' => ['No se puede devolver más cantidad que la recibida/comprada.']]);
            }
            $return->items()->create(['purchase_order_item_id' => $orderItem->id, 'product_id' => $orderItem->product_id, 'quantity' => $item['quantity'], 'reason' => $item['reason'] ?? null]);
        }
    }

    public function completeReturnInternal(SupplierReturn $return, string $userId): void
    {
        if ($return->completed_at !== null || InventoryMovement::where('reference_type', SupplierReturn::class)->where('reference_id', $return->id)->exists()) {
            throw ValidationException::withMessages(['status' => ['Esta devolución ya fue procesada.']]);
        }
        if ($return->status === ReturnStatusEnum::CANCELLED) {
            throw ValidationException::withMessages(['status' => ['No se puede completar una devolución cancelada.']]);
        }
        $items = $return->items()->get();
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => ['No se puede completar una devolución sin productos.']]);
        }
        foreach ($items as $item) {
            $stock = WarehouseProduct::where('warehouse_id', $return->warehouse_id)->where('product_id', $item->product_id)->lockForUpdate()->first();
            if (! $stock) {
                throw ValidationException::withMessages(['items' => ['El producto no tiene stock en el almacén seleccionado.']]);
            }
            $before = (int) $stock->quantity;
            $quantity = (int) $item->quantity;
            $after = $before - $quantity;
            if ($after < 0 || (int) $stock->available_quantity < $quantity) {
                throw ValidationException::withMessages(['items' => ['No existe stock suficiente para devolver al proveedor.']]);
            }
            $available = $after - (int) $stock->reserved_quantity;
            if ($available < 0) {
                throw ValidationException::withMessages(['items' => ['El stock disponible no puede quedar negativo.']]);
            }
            $stock->update(['quantity' => $after, 'available_quantity' => $available]);
            InventoryMovement::create(['warehouse_product_id' => $stock->id, 'warehouse_id' => $stock->warehouse_id, 'product_id' => $stock->product_id, 'movement_type' => InventoryMovementTypeEnum::RETURN_SUPPLIER->value, 'quantity' => $quantity, 'stock_before' => $before, 'stock_after' => $after, 'reference_type' => SupplierReturn::class, 'reference_id' => $return->id, 'notes' => "Devolución a proveedor {$return->number}.", 'created_by' => $userId]);
        }
        $return->forceFill(['status' => ReturnStatusEnum::COMPLETED->value, 'completed_at' => now(), 'approved_by' => $return->approved_by ?? $userId])->save();

        app(NotificationService::class)->createNotification(
            type: 'return.supplier_completed',
            category: NotificationCategoryEnum::Return,
            title: 'Devolución completada: '.$return->number,
            message: "La devolución a proveedor {$return->number} ha sido procesada.",
            level: NotificationLevelEnum::Info,
            data: ['return_number' => $return->number, 'purchase_order_id' => $return->purchase_order_id],
            icon: 'rotate-ccw',
            actionUrl: "/supplier-returns/{$return->id}",
            userId: $userId,
        );
    }

    public function returnedSupplierQuantity(string $purchaseOrderItemId, ?string $ignoreId = null): int
    {
        $query = DB::table('supplier_return_items')->join('supplier_returns', 'supplier_returns.id', '=', 'supplier_return_items.supplier_return_id')->where('supplier_return_items.purchase_order_item_id', $purchaseOrderItemId)->where('supplier_returns.status', ReturnStatusEnum::COMPLETED->value);
        if ($ignoreId !== null) {
            $query->where('supplier_returns.id', '!=', $ignoreId);
        }

        return (int) $query->sum('supplier_return_items.quantity');
    }

    public function ensureEditable(SupplierReturn $return): void
    {
        if ($return->status === ReturnStatusEnum::COMPLETED) {
            throw ValidationException::withMessages(['status' => ['Una devolución completada no puede editarse ni eliminarse.']]);
        }
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return ['draft' => SupplierReturn::where('status', ReturnStatusEnum::DRAFT->value)->count(), 'completed' => SupplierReturn::where('status', ReturnStatusEnum::COMPLETED->value)->count(), 'cancelled' => SupplierReturn::where('status', ReturnStatusEnum::CANCELLED->value)->count(), 'quantity' => (int) DB::table('supplier_return_items')->sum('quantity')];
    }
}
