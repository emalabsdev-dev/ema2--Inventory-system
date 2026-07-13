<?php

declare(strict_types=1);

namespace App\Services\CustomerReturn;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\ReturnStatusEnum;
use App\Models\CustomerReturn;
use App\Models\InventoryMovement;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerReturnService
{
    /** @return LengthAwarePaginator<int, CustomerReturn> */
    public function listReturns(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['number', 'status', 'completed_at', 'created_at'];

        return CustomerReturn::with('sale.client', 'warehouse', 'createdBy')
            ->withCount('items')->withSum('items', 'quantity')
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(fn ($sub) => $sub->where('number', 'ilike', "%{$search}%")->orWhere('reason', 'ilike', "%{$search}%")->orWhereHas('sale', fn ($sale) => $sale->where('invoice_number', 'ilike', "%{$search}%")));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->string('warehouse_id')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{sale_item_id: string, product_id: string, quantity: int, reason?: string|null}>  $items
     */
    public function createReturn(array $validated, array $items, ?string $userId): CustomerReturn
    {
        return DB::transaction(function () use ($validated, $items, $userId) {
            $return = CustomerReturn::create([
                'sale_id' => $validated['sale_id'],
                'warehouse_id' => $validated['warehouse_id'],
                'created_by' => $userId,
                'status' => $validated['status'] ?? ReturnStatusEnum::DRAFT->value,
                'reason' => $validated['reason'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
            $this->syncItems($return, $items);
            if (($validated['status'] ?? null) === ReturnStatusEnum::COMPLETED->value) {
                $this->completeReturnInternal($return, (string) $userId);
            }

            return $return->loadAll();
        });
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{sale_item_id: string, product_id: string, quantity: int, reason?: string|null}>|null  $items
     */
    public function updateReturn(CustomerReturn $customerReturn, array $validated, ?array $items, ?string $userId): CustomerReturn
    {
        return DB::transaction(function () use ($customerReturn, $validated, $items, $userId) {
            $customerReturn = CustomerReturn::lockForUpdate()->findOrFail($customerReturn->id);
            $this->ensureEditable($customerReturn);
            $fields = [];
            foreach (['sale_id', 'warehouse_id', 'status', 'reason', 'notes'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $fields[$field] = $validated[$field];
                }
            }
            if ($fields !== []) {
                $customerReturn->update($fields);
            }
            if ($items !== null) {
                $this->syncItems($customerReturn, $items);
            }
            if (($fields['status'] ?? null) === ReturnStatusEnum::COMPLETED->value) {
                $this->completeReturnInternal($customerReturn, (string) $userId);
            }

            return $customerReturn->loadAll();
        });
    }

    public function deleteReturn(CustomerReturn $customerReturn): void
    {
        $this->ensureEditable($customerReturn);
        $customerReturn->items()->delete();
        $customerReturn->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteReturns(array $ids): void
    {
        CustomerReturn::whereIn('id', $ids)->each(function (CustomerReturn $return): void {
            $this->ensureEditable($return);
            $return->items()->delete();
            $return->delete();
        });
    }

    public function restoreReturn(string $id): CustomerReturn
    {
        $return = CustomerReturn::onlyTrashed()->findOrFail($id);
        $return->restore();

        return $return->fresh()?->loadAll() ?? $return->loadAll();
    }

    public function completeReturn(string $id, string $userId): CustomerReturn
    {
        $return = CustomerReturn::findOrFail($id);

        return DB::transaction(function () use ($return, $userId) {
            $return = CustomerReturn::lockForUpdate()->findOrFail($return->id);
            $this->completeReturnInternal($return, $userId);

            return $return->loadAll();
        });
    }

    /**
     * @param  array<int, array{sale_item_id: string, product_id: string, quantity: int, reason?: string|null}>  $items
     */
    public function syncItems(CustomerReturn $return, array $items): void
    {
        $sale = Sale::whereKey($return->sale_id)->firstOrFail();
        if ($sale->warehouse_id !== $return->warehouse_id) {
            throw ValidationException::withMessages(['warehouse_id' => ['El almacén no corresponde a la venta seleccionada.']]);
        }
        $return->items()->delete();
        foreach ($items as $item) {
            $saleItem = SaleItem::where('sale_id', $return->sale_id)->whereKey($item['sale_item_id'])->firstOrFail();
            if ($saleItem->product_id !== $item['product_id']) {
                throw ValidationException::withMessages(['items' => ['El producto no corresponde al documento origen.']]);
            }
            $available = (int) $saleItem->quantity - $this->returnedCustomerQuantity($saleItem->id, $return->id);
            if ($item['quantity'] > $available) {
                throw ValidationException::withMessages(['items' => ['No se puede devolver más cantidad que la vendida.']]);
            }
            $return->items()->create([
                'sale_item_id' => $saleItem->id,
                'product_id' => $saleItem->product_id,
                'quantity' => $item['quantity'],
                'reason' => $item['reason'] ?? null,
            ]);
        }
    }

    public function completeReturnInternal(CustomerReturn $return, string $userId): void
    {
        if ($return->completed_at !== null || InventoryMovement::where('reference_type', CustomerReturn::class)->where('reference_id', $return->id)->exists()) {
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
            $stock = WarehouseProduct::where('warehouse_id', $return->warehouse_id)
                ->where('product_id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                $stock = WarehouseProduct::create([
                    'warehouse_id' => $return->warehouse_id,
                    'product_id' => $item->product_id,
                    'quantity' => 0,
                    'reserved_quantity' => 0,
                    'available_quantity' => 0,
                    'minimum_stock' => 0,
                    'maximum_stock' => 0,
                ]);
            }

            $stock = WarehouseProduct::whereKey($stock->id)->lockForUpdate()->firstOrFail();

            $before = (int) $stock->quantity;
            $quantity = (int) $item->quantity;
            $after = $before + $quantity;

            $stock->update([
                'quantity' => $after,
                'available_quantity' => max(0, $after - (int) $stock->reserved_quantity),
            ]);

            InventoryMovement::create([
                'warehouse_product_id' => $stock->id,
                'warehouse_id' => $stock->warehouse_id,
                'product_id' => $stock->product_id,
                'movement_type' => InventoryMovementTypeEnum::RETURN_CUSTOMER->value,
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'reference_type' => CustomerReturn::class,
                'reference_id' => $return->id,
                'notes' => "Devolución de cliente {$return->number}.",
                'created_by' => $userId,
            ]);
        }

        $return->forceFill([
            'status' => ReturnStatusEnum::COMPLETED->value,
            'completed_at' => now(),
            'approved_by' => $return->approved_by ?? $userId,
        ])->save();

        app(NotificationService::class)->createNotification(
            type: 'return.customer_completed',
            category: NotificationCategoryEnum::Return,
            title: 'Devolución completada: '.$return->number,
            message: "La devolución de cliente {$return->number} ha sido procesada.",
            level: NotificationLevelEnum::Info,
            data: ['return_number' => $return->number, 'sale_id' => $return->sale_id],
            icon: 'rotate-ccw',
            actionUrl: "/customer-returns/{$return->id}",
            userId: $userId,
        );
    }

    public function returnedCustomerQuantity(string $saleItemId, ?string $ignoreId = null): int
    {
        $query = DB::table('customer_return_items')
            ->join('customer_returns', 'customer_returns.id', '=', 'customer_return_items.customer_return_id')
            ->where('customer_return_items.sale_item_id', $saleItemId)
            ->where('customer_returns.status', ReturnStatusEnum::COMPLETED->value);

        if ($ignoreId !== null) {
            $query->where('customer_returns.id', '!=', $ignoreId);
        }

        return (int) $query->sum('customer_return_items.quantity');
    }

    public function ensureEditable(CustomerReturn $return): void
    {
        if ($return->status === ReturnStatusEnum::COMPLETED) {
            throw ValidationException::withMessages(['status' => ['Una devolución completada no puede editarse ni eliminarse.']]);
        }
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'draft' => CustomerReturn::where('status', ReturnStatusEnum::DRAFT->value)->count(),
            'completed' => CustomerReturn::where('status', ReturnStatusEnum::COMPLETED->value)->count(),
            'cancelled' => CustomerReturn::where('status', ReturnStatusEnum::CANCELLED->value)->count(),
            'quantity' => (int) DB::table('customer_return_items')->sum('quantity'),
        ];
    }
}
