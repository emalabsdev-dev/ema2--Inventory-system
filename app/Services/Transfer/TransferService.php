<?php

declare(strict_types=1);

namespace App\Services\Transfer;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\TransferStatusEnum;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\TransferOrder;
use App\Models\TransferOrderItem;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferService
{
    /** @return LengthAwarePaginator<int, TransferOrder> */
    public function listTransfers(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['transfer_number', 'status', 'created_at', 'transferred_at', 'received_at'];

        return TransferOrder::with('originWarehouse', 'destinationWarehouse', 'requestedBy')
            ->withCount('items')
            ->withSum('items', 'quantity')
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->where('transfer_number', 'ilike', "%{$search}%")
                        ->orWhereHas('originWarehouse', fn ($warehouse) => $warehouse->where('name', 'ilike', "%{$search}%")->orWhere('code', 'ilike', "%{$search}%"))
                        ->orWhereHas('destinationWarehouse', fn ($warehouse) => $warehouse->where('name', 'ilike', "%{$search}%")->orWhere('code', 'ilike', "%{$search}%"))
                        ->orWhereHas('requestedBy', fn ($user) => $user->where('name', 'ilike', "%{$search}%")->orWhere('email', 'ilike', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('origin_warehouse_id'), fn ($query) => $query->where('origin_warehouse_id', $request->string('origin_warehouse_id')))
            ->when($request->filled('destination_warehouse_id'), fn ($query) => $query->where('destination_warehouse_id', $request->string('destination_warehouse_id')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{product_id: string, quantity: int}>  $items
     */
    public function createTransfer(array $validated, array $items, ?string $userId): TransferOrder
    {
        return DB::transaction(function () use ($validated, $items, $userId) {
            $transfer = TransferOrder::create([
                'origin_warehouse_id' => $validated['origin_warehouse_id'],
                'destination_warehouse_id' => $validated['destination_warehouse_id'],
                'requested_by' => $userId,
                'approved_by' => $validated['approved_by'] ?? null,
                'status' => $validated['status'] ?? TransferStatusEnum::DRAFT->value,
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->syncItems($transfer, $items);

            if (($validated['status'] ?? null) === TransferStatusEnum::COMPLETED->value) {
                $this->processTransfer($transfer, (string) $userId);
            }

            return $transfer->load('items.product', 'originWarehouse', 'destinationWarehouse', 'requestedBy', 'approvedBy');
        });
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<int, array{product_id: string, quantity: int}>|null  $items
     */
    public function updateTransfer(TransferOrder $transfer, array $validated, ?array $items, ?string $userId): TransferOrder
    {
        return DB::transaction(function () use ($transfer, $validated, $items, $userId) {
            /** @var TransferOrder $transfer */
            $transfer = TransferOrder::lockForUpdate()->findOrFail($transfer->id);
            $fields = [];
            foreach (['origin_warehouse_id', 'destination_warehouse_id', 'approved_by', 'status', 'notes'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $fields[$field] = $validated[$field];
                }
            }

            if (($fields['status'] ?? null) === TransferStatusEnum::APPROVED->value && empty($fields['approved_by'])) {
                $fields['approved_by'] = $userId;
            }

            if ($fields !== []) {
                $transfer->update($fields);
            }

            if ($items !== null) {
                $this->syncItems($transfer, $items);
            }

            if (($fields['status'] ?? null) === TransferStatusEnum::COMPLETED->value || $transfer->status === TransferStatusEnum::COMPLETED) {
                $this->processTransfer($transfer, (string) $userId);
            }

            return $transfer->load('items.product', 'originWarehouse', 'destinationWarehouse', 'requestedBy', 'approvedBy');
        });
    }

    public function deleteTransfer(TransferOrder $transfer): void
    {
        $transfer->items()->delete();
        $transfer->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteTransfers(array $ids): void
    {
        TransferOrder::whereIn('id', $ids)->each(function (TransferOrder $transfer): void {
            $transfer->items()->delete();
            $transfer->delete();
        });
    }

    public function restoreTransfer(string $id): TransferOrder
    {
        $transfer = TransferOrder::onlyTrashed()->findOrFail($id);
        $transfer->restore();
        $transfer->items()->onlyTrashed()->restore();

        return $transfer->fresh()?->load('items.product', 'originWarehouse', 'destinationWarehouse', 'requestedBy', 'approvedBy') ?? $transfer->load('items.product', 'originWarehouse', 'destinationWarehouse', 'requestedBy', 'approvedBy');
    }

    public function processTransfer(TransferOrder $transfer, string $userId): void
    {
        /** @var TransferOrder $transfer */
        $transfer = TransferOrder::lockForUpdate()->findOrFail($transfer->id);

        if ($transfer->received_at !== null || InventoryMovement::where('reference_type', TransferOrder::class)->where('reference_id', $transfer->id)->exists()) {
            return;
        }

        if ($transfer->origin_warehouse_id === $transfer->destination_warehouse_id) {
            throw ValidationException::withMessages(['destination_warehouse_id' => ['El almacén origen y destino deben ser diferentes.']]);
        }

        $items = $transfer->items()->get();
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => ['No se puede completar una transferencia sin productos.']]);
        }

        foreach ($items as $item) {
            $this->transferItem($transfer, $item, $userId);
        }

        $transfer->forceFill([
            'transferred_at' => $transfer->transferred_at ?? now(),
            'received_at' => now(),
            'status' => TransferStatusEnum::COMPLETED->value,
        ])->save();

        app(NotificationService::class)->createNotification(
            type: 'transfer.completed',
            category: NotificationCategoryEnum::Transfer,
            title: 'Transferencia completada: '.$transfer->transfer_number,
            message: "La transferencia {$transfer->transfer_number} ha sido completada entre almacenes.",
            level: NotificationLevelEnum::Info,
            data: ['transfer_number' => $transfer->transfer_number, 'origin_warehouse_id' => $transfer->origin_warehouse_id, 'destination_warehouse_id' => $transfer->destination_warehouse_id],
            icon: 'refresh-cw',
            actionUrl: "/transfers/{$transfer->id}",
            userId: $userId,
        );
    }

    public function transferItem(TransferOrder $transfer, TransferOrderItem $item, string $userId): void
    {
        if (! Product::whereKey($item->product_id)->exists()) {
            throw ValidationException::withMessages(['items' => ['El producto seleccionado no existe.']]);
        }

        /** @var WarehouseProduct|null $originStock */
        $originStock = WarehouseProduct::where('warehouse_id', $transfer->origin_warehouse_id)
            ->where('product_id', $item->product_id)
            ->lockForUpdate()
            ->first();

        if (! $originStock || (int) $originStock->available_quantity < (int) $item->quantity) {
            throw ValidationException::withMessages(['items' => ['No existe stock suficiente para completar la transferencia.']]);
        }

        /** @var WarehouseProduct|null $destinationStock */
        $destinationStock = WarehouseProduct::where('warehouse_id', $transfer->destination_warehouse_id)
            ->where('product_id', $item->product_id)
            ->lockForUpdate()
            ->first();

        if (! $destinationStock) {
            $destinationStock = WarehouseProduct::create([
                'warehouse_id' => $transfer->destination_warehouse_id,
                'product_id' => $item->product_id,
                'quantity' => 0,
                'reserved_quantity' => 0,
                'available_quantity' => 0,
                'minimum_stock' => 0,
                'maximum_stock' => 0,
            ]);
            $destinationStock = WarehouseProduct::whereKey($destinationStock->id)->lockForUpdate()->firstOrFail();
        }

        $quantity = (int) $item->quantity;
        $originBefore = (int) $originStock->quantity;
        $originAfter = $originBefore - $quantity;
        if ($originAfter < 0) {
            throw ValidationException::withMessages(['items' => ['No existe stock suficiente para completar la transferencia.']]);
        }

        $originStock->update([
            'quantity' => $originAfter,
            'available_quantity' => max(0, $originAfter - (int) $originStock->reserved_quantity),
        ]);

        InventoryMovement::create([
            'warehouse_product_id' => $originStock->id,
            'warehouse_id' => $originStock->warehouse_id,
            'product_id' => $originStock->product_id,
            'movement_type' => InventoryMovementTypeEnum::TRANSFER_OUT->value,
            'quantity' => $quantity,
            'stock_before' => $originBefore,
            'stock_after' => $originAfter,
            'reference_type' => TransferOrder::class,
            'reference_id' => $transfer->id,
            'notes' => "Transferencia {$transfer->transfer_number} hacia almacén destino.",
            'created_by' => $userId,
        ]);

        $destinationBefore = (int) $destinationStock->quantity;
        $destinationAfter = $destinationBefore + $quantity;
        $destinationStock->update([
            'quantity' => $destinationAfter,
            'available_quantity' => max(0, $destinationAfter - (int) $destinationStock->reserved_quantity),
        ]);

        InventoryMovement::create([
            'warehouse_product_id' => $destinationStock->id,
            'warehouse_id' => $destinationStock->warehouse_id,
            'product_id' => $destinationStock->product_id,
            'movement_type' => InventoryMovementTypeEnum::TRANSFER_IN->value,
            'quantity' => $quantity,
            'stock_before' => $destinationBefore,
            'stock_after' => $destinationAfter,
            'reference_type' => TransferOrder::class,
            'reference_id' => $transfer->id,
            'notes' => "Transferencia {$transfer->transfer_number} recibida desde almacén origen.",
            'created_by' => $userId,
        ]);
    }

    /**
     * @param  array<int, array{product_id: string, quantity: int}>  $items
     */
    public function syncItems(TransferOrder $transfer, array $items): void
    {
        if ($this->hasDuplicateProducts($items)) {
            throw ValidationException::withMessages(['items' => ['No se permiten productos repetidos en una transferencia.']]);
        }

        $transfer->items()->delete();
        foreach ($items as $item) {
            $transfer->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
            ]);
        }
    }

    /** @param array<int, array{product_id: string, quantity: int}> $items */
    public function hasDuplicateProducts(array $items): bool
    {
        $productIds = array_map(fn (array $item): string => $item['product_id'], $items);

        return count($productIds) !== count(array_unique($productIds));
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        $lastTransfer = TransferOrder::with('originWarehouse', 'destinationWarehouse')->latest('created_at')->first();

        return [
            'pending' => TransferOrder::whereIn('status', [TransferStatusEnum::DRAFT->value, TransferStatusEnum::APPROVED->value, TransferStatusEnum::IN_TRANSIT->value])->count(),
            'completed' => TransferOrder::where('status', TransferStatusEnum::COMPLETED->value)->count(),
            'products_transferred' => (int) TransferOrderItem::whereHas('transferOrder', fn ($query) => $query->where('status', TransferStatusEnum::COMPLETED->value))->sum('quantity'),
            'warehouses_used' => TransferOrder::select('origin_warehouse_id')->union(TransferOrder::select('destination_warehouse_id'))->count(),
            'last_transfer' => $lastTransfer,
        ];
    }
}
