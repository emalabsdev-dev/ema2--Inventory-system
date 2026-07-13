<?php

declare(strict_types=1);

namespace App\Services\WarehouseProduct;

use App\Models\WarehouseProduct;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseProductService
{
    /** @return LengthAwarePaginator<int, WarehouseProduct> */
    public function listWarehouseProducts(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['quantity', 'reserved_quantity', 'available_quantity', 'minimum_stock', 'maximum_stock', 'created_at'];

        return WarehouseProduct::with('warehouse', 'product.category')
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->whereHas('warehouse', fn ($warehouse) => $warehouse->where('name', 'ilike', "%{$search}%")->orWhere('code', 'ilike', "%{$search}%"))
                        ->orWhereHas('product', fn ($product) => $product->where('name', 'ilike', "%{$search}%")->orWhere('sku', 'ilike', "%{$search}%"));
                });
            })
            ->when($request->filled('warehouse_id'), fn ($query) => $query->where('warehouse_id', $request->string('warehouse_id')))
            ->when($request->filled('product_id'), fn ($query) => $query->where('product_id', $request->string('product_id')))
            ->when($request->string('stock_status')->toString() === 'low', fn ($query) => $query->whereColumn('available_quantity', '<=', 'minimum_stock')->where('available_quantity', '>', 0))
            ->when($request->string('stock_status')->toString() === 'out', fn ($query) => $query->where('available_quantity', '<=', 0))
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, string|int|float|bool|null> $data */
    public function saveStock(WarehouseProduct $stock, array $data): WarehouseProduct
    {
        return DB::transaction(function () use ($stock, $data): WarehouseProduct {
            $quantity = intval($data['quantity'] ?? $stock->quantity ?? 0);
            $reserved = intval($data['reserved_quantity'] ?? $stock->reserved_quantity ?? 0);

            $stock->fill([
                'warehouse_id' => $data['warehouse_id'] ?? $stock->warehouse_id,
                'product_id' => $data['product_id'] ?? $stock->product_id,
                'quantity' => $quantity,
                'reserved_quantity' => $reserved,
                'available_quantity' => max(0, $quantity - $reserved),
                'minimum_stock' => $data['minimum_stock'] ?? $stock->minimum_stock ?? 0,
                'maximum_stock' => $data['maximum_stock'] ?? $stock->maximum_stock ?? 0,
            ])->save();

            return $stock->fresh() ?? $stock;
        });
    }

    public function deleteWarehouseProduct(WarehouseProduct $warehouseProduct): void
    {
        $warehouseProduct->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteWarehouseProducts(array $ids): int
    {
        $deleted = WarehouseProduct::whereIn('id', $ids)->delete();

        /** @var int $deleted */
        return $deleted;
    }

    public function restoreWarehouseProduct(string $id): ?WarehouseProduct
    {
        $stock = WarehouseProduct::onlyTrashed()->findOrFail($id);
        $stock->restore();

        return $stock->fresh()?->load('warehouse', 'product.category');
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'records' => WarehouseProduct::count(),
            'total_quantity' => (int) WarehouseProduct::sum('quantity'),
            'reserved_quantity' => (int) WarehouseProduct::sum('reserved_quantity'),
            'available_quantity' => (int) WarehouseProduct::sum('available_quantity'),
            'products_reserved' => WarehouseProduct::where('reserved_quantity', '>', 0)->count(),
            'low_stock' => WarehouseProduct::whereColumn('available_quantity', '<=', 'minimum_stock')->where('available_quantity', '>', 0)->count(),
            'out_of_stock' => WarehouseProduct::where('available_quantity', '<=', 0)->count(),
        ];
    }
}
