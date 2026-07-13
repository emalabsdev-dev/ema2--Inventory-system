<?php

declare(strict_types=1);

namespace App\Services\StockCount;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Enums\StockCountStatusEnum;
use App\Models\InventoryMovement;
use App\Models\StockCount;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockCountService
{
    /** @return LengthAwarePaginator<int, StockCount> */
    public function listStockCounts(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['number', 'status', 'started_at', 'completed_at', 'adjusted_at', 'created_at'];

        return StockCount::with('warehouse', 'createdBy', 'approvedBy')
            ->withCount('items')
            ->withSum('items', 'expected_quantity')
            ->withSum('items', 'counted_quantity')
            ->withSum('items', 'difference')
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->where('number', 'ilike', "%{$search}%")
                        ->orWhere('notes', 'ilike', "%{$search}%")
                        ->orWhereHas('warehouse', fn ($warehouse) => $warehouse->where('name', 'ilike', "%{$search}%")->orWhere('code', 'ilike', "%{$search}%"))
                        ->orWhereHas('createdBy', fn ($user) => $user->where('name', 'ilike', "%{$search}%")->orWhere('email', 'ilike', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->string('warehouse_id')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $validated
     * @param  array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}>  $items
     */
    public function createStockCount(array $validated, array $items, ?string $userId): StockCount
    {
        return DB::transaction(function () use ($validated, $items, $userId) {
            $this->ensureNoOpenCount(strval($validated['warehouse_id'] ?? ''));

            $stockCount = StockCount::create([
                'warehouse_id' => $validated['warehouse_id'],
                'created_by' => $userId,
                'approved_by' => $validated['approved_by'] ?? null,
                'status' => $validated['status'] ?? StockCountStatusEnum::DRAFT->value,
                'started_at' => now(),
                'completed_at' => ($validated['status'] ?? null) === StockCountStatusEnum::COMPLETED->value ? now() : null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->syncItems($stockCount, $items);

            return $stockCount->load('items.product', 'items.warehouseProduct', 'warehouse', 'createdBy', 'approvedBy', 'inventoryMovements');
        });
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $validated
     * @param  array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}>|null  $items
     */
    public function updateStockCount(StockCount $stockCount, array $validated, ?array $items): StockCount
    {
        return DB::transaction(function () use ($stockCount, $validated, $items) {
            /** @var StockCount $stockCount */
            $stockCount = StockCount::lockForUpdate()->findOrFail($stockCount->id);
            $this->ensureEditable($stockCount);

            if (array_key_exists('warehouse_id', $validated) && $validated['warehouse_id'] !== $stockCount->warehouse_id) {
                $this->ensureNoOpenCount(strval($validated['warehouse_id'] ?? ''), $stockCount->id);
            }

            $fields = [];
            foreach (['warehouse_id', 'approved_by', 'status', 'notes'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $fields[$field] = $validated[$field];
                }
            }

            if (($fields['status'] ?? null) === StockCountStatusEnum::COMPLETED->value && $stockCount->completed_at === null) {
                $fields['completed_at'] = now();
            }

            if (($fields['status'] ?? null) === StockCountStatusEnum::COUNTING->value && $stockCount->started_at === null) {
                $fields['started_at'] = now();
            }

            if ($fields !== []) {
                $stockCount->update($fields);
            }

            if ($items !== null) {
                $this->syncItems($stockCount, $items);
            }

            return $stockCount->load('items.product', 'items.warehouseProduct', 'warehouse', 'createdBy', 'approvedBy', 'inventoryMovements');
        });
    }

    public function deleteStockCount(StockCount $stockCount): void
    {
        $this->ensureEditable($stockCount);
        $stockCount->items()->delete();
        $stockCount->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteStockCounts(array $ids): void
    {
        StockCount::whereIn('id', $ids)->each(function (StockCount $stockCount): void {
            $this->ensureEditable($stockCount);
            $stockCount->items()->delete();
            $stockCount->delete();
        });
    }

    public function restoreStockCount(string $id): StockCount
    {
        $stockCount = StockCount::onlyTrashed()->findOrFail($id);
        $stockCount->restore();

        return $stockCount->fresh()?->load('items.product', 'items.warehouseProduct', 'warehouse', 'createdBy', 'approvedBy', 'inventoryMovements') ?? $stockCount->load('items.product', 'items.warehouseProduct', 'warehouse', 'createdBy', 'approvedBy', 'inventoryMovements');
    }

    public function adjustStockCount(string $id, ?string $userId): StockCount
    {
        $stockCount = StockCount::findOrFail($id);

        return DB::transaction(function () use ($stockCount, $userId) {
            /** @var StockCount $stockCount */
            $stockCount = StockCount::lockForUpdate()->findOrFail($stockCount->id);
            $this->ensureAdjustable($stockCount);

            $items = $stockCount->items()->with('warehouseProduct')->get();
            if ($items->isEmpty()) {
                throw ValidationException::withMessages(['items' => ['No se puede ajustar un conteo vacío.']]);
            }

            foreach ($items as $item) {
                /** @var WarehouseProduct $stock */
                $stock = WarehouseProduct::whereKey($item->warehouse_product_id)->lockForUpdate()->firstOrFail();

                if ($stock->warehouse_id !== $stockCount->warehouse_id || $stock->product_id !== $item->product_id) {
                    throw ValidationException::withMessages(['items' => ['El producto contado no corresponde al almacén seleccionado.']]);
                }

                $stockBefore = (int) $stock->quantity;
                $counted = (int) $item->counted_quantity;
                $difference = $counted - $stockBefore;

                if ($difference === 0) {
                    $item->update([
                        'expected_quantity' => $stockBefore,
                        'difference' => 0,
                        'adjustment_processed_at' => now(),
                    ]);

                    continue;
                }

                $stockAfter = $stockBefore + $difference;
                if ($stockAfter < 0) {
                    throw ValidationException::withMessages(['items' => ['El ajuste no puede dejar stock negativo.']]);
                }

                $stock->update([
                    'quantity' => $stockAfter,
                    'available_quantity' => max(0, $stockAfter - (int) $stock->reserved_quantity),
                ]);

                InventoryMovement::create([
                    'warehouse_product_id' => $stock->id,
                    'warehouse_id' => $stock->warehouse_id,
                    'product_id' => $stock->product_id,
                    'movement_type' => InventoryMovementTypeEnum::ADJUSTMENT->value,
                    'quantity' => $difference,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'reference_type' => StockCount::class,
                    'reference_id' => $stockCount->id,
                    'notes' => "Ajuste generado por conteo físico {$stockCount->number}.",
                    'created_by' => $userId,
                ]);

                $item->update([
                    'expected_quantity' => $stockBefore,
                    'difference' => $difference,
                    'adjustment_processed_at' => now(),
                ]);
            }

            $stockCount->forceFill([
                'status' => StockCountStatusEnum::ADJUSTED->value,
                'completed_at' => $stockCount->completed_at ?? now(),
                'adjusted_at' => now(),
                'approved_by' => $stockCount->approved_by ?? $userId,
            ])->save();

            app(NotificationService::class)->createNotification(
                type: 'stock_count.adjusted',
                category: NotificationCategoryEnum::StockCount,
                title: 'Conteo ajustado: '.$stockCount->number,
                message: "El conteo físico {$stockCount->number} ha sido ajustado y el inventario actualizado.",
                level: NotificationLevelEnum::Info,
                data: ['count_number' => $stockCount->number, 'warehouse_id' => $stockCount->warehouse_id, 'total_items' => $items->count()],
                icon: 'clipboard-list',
                actionUrl: "/stock-counts/{$stockCount->id}",
                userId: $userId,
            );

            return $stockCount->load('items.product', 'items.warehouseProduct', 'warehouse', 'createdBy', 'approvedBy', 'inventoryMovements.product', 'inventoryMovements.warehouse', 'inventoryMovements.user');
        });
    }

    /**
     * @param  array<int, array{warehouse_product_id: string, product_id: string, counted_quantity: int}>  $items
     */
    public function syncItems(StockCount $stockCount, array $items): void
    {
        if ($this->hasDuplicates($items, 'warehouse_product_id') || $this->hasDuplicates($items, 'product_id')) {
            throw ValidationException::withMessages(['items' => ['No se permiten productos repetidos en un conteo físico.']]);
        }

        $stockCount->items()->delete();
        foreach ($items as $item) {
            /** @var WarehouseProduct|null $stock */
            $stock = WarehouseProduct::whereKey($item['warehouse_product_id'])->lockForUpdate()->first();
            if (! $stock || $stock->warehouse_id !== $stockCount->warehouse_id || $stock->product_id !== $item['product_id']) {
                throw ValidationException::withMessages(['items' => ['El producto contado no corresponde al almacén seleccionado.']]);
            }

            $expected = (int) $stock->quantity;
            $counted = (int) $item['counted_quantity'];

            $stockCount->items()->create([
                'warehouse_product_id' => $stock->id,
                'product_id' => $stock->product_id,
                'expected_quantity' => $expected,
                'counted_quantity' => $counted,
                'difference' => $counted - $expected,
            ]);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function hasDuplicates(array $items, string $key): bool
    {
        $values = array_map(function (array $item) use ($key): string {
            /** @var string|int|float|bool|null $val */
            $val = $item[$key] ?? null;

            return strval($val);
        }, $items);

        return count($values) !== count(array_unique($values));
    }

    public function ensureNoOpenCount(string $warehouseId, ?string $ignoreId = null): void
    {
        $query = StockCount::where('warehouse_id', $warehouseId)
            ->whereIn('status', [StockCountStatusEnum::DRAFT->value, StockCountStatusEnum::COUNTING->value, StockCountStatusEnum::COMPLETED->value]);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages(['warehouse_id' => ['Ya existe un conteo abierto para este almacén.']]);
        }
    }

    public function ensureEditable(StockCount $stockCount): void
    {
        if ($stockCount->status === StockCountStatusEnum::ADJUSTED) {
            throw ValidationException::withMessages(['status' => ['Un conteo ajustado no puede editarse ni eliminarse.']]);
        }
    }

    public function ensureAdjustable(StockCount $stockCount): void
    {
        if ($stockCount->status === StockCountStatusEnum::ADJUSTED || $stockCount->adjusted_at !== null || InventoryMovement::where('reference_type', StockCount::class)->where('reference_id', $stockCount->id)->exists()) {
            throw ValidationException::withMessages(['status' => ['Este conteo físico ya fue ajustado.']]);
        }

        if ($stockCount->status === StockCountStatusEnum::CANCELLED) {
            throw ValidationException::withMessages(['status' => ['No se puede ajustar un conteo cancelado.']]);
        }
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        $lastStockCount = StockCount::with('warehouse')->latest('created_at')->first();

        return [
            'open' => StockCount::whereIn('status', [StockCountStatusEnum::DRAFT->value, StockCountStatusEnum::COUNTING->value, StockCountStatusEnum::COMPLETED->value])->count(),
            'adjusted' => StockCount::where('status', StockCountStatusEnum::ADJUSTED->value)->count(),
            'cancelled' => StockCount::where('status', StockCountStatusEnum::CANCELLED->value)->count(),
            'total_difference' => (int) DB::table('stock_count_items')->sum('difference'),
            'last_stock_count' => $lastStockCount,
        ];
    }
}
