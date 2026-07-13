<?php

declare(strict_types=1);

namespace App\Services\Inventory;

use App\Enums\InventoryMovementTypeEnum;
use App\Models\InventoryMovement;
use App\Models\WarehouseProduct;
use App\Services\NotificationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    /** @return LengthAwarePaginator<int, InventoryMovement> */
    public function listMovements(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['movement_type', 'quantity', 'stock_before', 'stock_after', 'created_at'];

        return InventoryMovement::with('warehouse', 'product.category', 'warehouseProduct', 'user')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->where('notes', 'ilike', "%{$search}%")
                        ->orWhere('reference_type', 'ilike', "%{$search}%")
                        ->orWhereHas('product', fn ($product) => $product->where('name', 'ilike', "%{$search}%")->orWhere('sku', 'ilike', "%{$search}%"))
                        ->orWhereHas('warehouse', fn ($warehouse) => $warehouse->where('name', 'ilike', "%{$search}%")->orWhere('code', 'ilike', "%{$search}%"))
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'ilike', "%{$search}%")->orWhere('email', 'ilike', "%{$search}%"));
                });
            })
            ->when($request->filled('movement_type'), fn ($query) => $query->where('movement_type', $request->string('movement_type')))
            ->when($request->filled('product_id'), fn ($query) => $query->where('product_id', $request->string('product_id')))
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->string('warehouse_id')))
            ->when($request->filled('created_by'), fn ($query) => $query->where('created_by', $request->string('created_by')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, string|int|float|bool|null> $data */
    public function createMovement(array $data, string $userId): InventoryMovement
    {
        return DB::transaction(function () use ($data, $userId): InventoryMovement {
            /** @var WarehouseProduct|null $stock */
            $stock = WarehouseProduct::where('warehouse_id', $data['warehouse_id'])
                ->where('product_id', $data['product_id'])
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                throw ValidationException::withMessages([
                    'product_id' => ['El producto seleccionado no tiene stock base en el almacén seleccionado.'],
                ]);
            }

            $type = InventoryMovementTypeEnum::from(strval($data['movement_type'] ?? ''));
            $quantity = intval($data['quantity'] ?? 0);
            $stockBefore = (int) $stock->quantity;

            if ($type !== InventoryMovementTypeEnum::ADJUSTMENT && $quantity <= 0) {
                throw ValidationException::withMessages(['quantity' => ['La cantidad debe ser mayor que cero para este tipo de movimiento.']]);
            }

            if ($type === InventoryMovementTypeEnum::INITIAL_STOCK && InventoryMovement::where('warehouse_product_id', $stock->id)->where('movement_type', $type->value)->exists()) {
                throw ValidationException::withMessages(['movement_type' => ['El stock inicial solo puede registrarse una vez por producto y almacén.']]);
            }

            $stockAfter = $this->stockAfter($stockBefore, $quantity, $type);

            if ($stockAfter < 0) {
                throw ValidationException::withMessages(['quantity' => ['El movimiento no puede dejar stock negativo.']]);
            }

            $reserved = (int) $stock->reserved_quantity;
            $stock->update([
                'quantity' => $stockAfter,
                'available_quantity' => max(0, $stockAfter - $reserved),
            ]);

            $movement = InventoryMovement::create([
                'warehouse_product_id' => $stock->id,
                'warehouse_id' => $stock->warehouse_id,
                'product_id' => $stock->product_id,
                'movement_type' => $type->value,
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => $data['reference_type'] ?? null,
                'reference_id' => $data['reference_id'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            if ($stockAfter < (int) $stock->minimum_stock && $stockAfter > 0) {
                app(NotificationService::class)->sendLowStockAlert($stock);
            } elseif ($stockAfter <= 0 && $stockBefore > 0) {
                app(NotificationService::class)->sendOutOfStockAlert($stock);
            }

            return $movement;
        });
    }

    public function showMovement(InventoryMovement $movement): InventoryMovement
    {
        return $movement->load('warehouse', 'product.category', 'warehouseProduct', 'user');
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'movements' => InventoryMovement::count(),
            'today' => InventoryMovement::whereDate('created_at', today())->count(),
            'manual_entries' => InventoryMovement::where('movement_type', InventoryMovementTypeEnum::MANUAL_ENTRY->value)->count(),
            'manual_exits' => InventoryMovement::where('movement_type', InventoryMovementTypeEnum::MANUAL_EXIT->value)->count(),
            'adjustments' => InventoryMovement::where('movement_type', InventoryMovementTypeEnum::ADJUSTMENT->value)->count(),
        ];
    }

    private function stockAfter(int $stockBefore, int $quantity, InventoryMovementTypeEnum $type): int
    {
        return match ($type) {
            InventoryMovementTypeEnum::MANUAL_ENTRY,
            InventoryMovementTypeEnum::INITIAL_STOCK,
            InventoryMovementTypeEnum::PURCHASE,
            InventoryMovementTypeEnum::TRANSFER_IN,
            InventoryMovementTypeEnum::RETURN_CUSTOMER => $stockBefore + $quantity,
            InventoryMovementTypeEnum::MANUAL_EXIT,
            InventoryMovementTypeEnum::SALE,
            InventoryMovementTypeEnum::TRANSFER_OUT,
            InventoryMovementTypeEnum::RETURN_SUPPLIER => $stockBefore - $quantity,
            InventoryMovementTypeEnum::ADJUSTMENT => $stockBefore + $quantity,
        };
    }
}
