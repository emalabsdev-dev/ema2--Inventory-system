<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Enums\ProductStatusEnum;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductService
{
    /** @return LengthAwarePaginator<int, Product> */
    public function listProducts(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['name', 'sku', 'brand', 'price', 'cost', 'current_stock', 'status', 'created_at'];

        return Product::with('category')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('sku', 'ilike', "%{$search}%")
                        ->orWhere('barcode', 'ilike', "%{$search}%")
                        ->orWhere('brand', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->string('category_id')))
            ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
            ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'created_at', $sortDir)
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, mixed> $data */
    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data): Product {
            $data['history'] = [[
                'event' => 'created',
                'label' => 'Producto creado',
                'at' => now()->toISOString(),
            ]];

            return Product::create($data)->load('category');
        });
    }

    /** @param array<string, mixed> $data */
    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data): Product {
            $history = (array) ($product->history ?? []);
            $history[] = [
                'event' => 'updated',
                'label' => 'Producto actualizado',
                'at' => now()->toISOString(),
            ];

            $product->update([...$data, 'history' => $history]);

            return $product->load('category');
        });
    }

    public function deleteProduct(Product $product): void
    {
        $product->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteProducts(array $ids): void
    {
        Product::whereIn('id', $ids)->delete();
    }

    public function restoreProduct(string $id): Product
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return $product->load('category');
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        $inventoryValue = Product::selectRaw('COALESCE(SUM(current_stock * cost), 0) as value')->value('value');
        /** @var float|int $inventoryValue */

        return [
            'total' => Product::count(),
            'active' => Product::where('status', 'active')->count(),
            'low_stock' => Product::whereColumn('current_stock', '<=', 'stock_min')->count(),
            'out_of_stock' => Product::where('current_stock', 0)->count(),
            'inventory_value' => floatval($inventoryValue),
        ];
    }

    /** @return array<string, mixed> */
    public function exportProducts(Request $request): array
    {
        $format = $request->string('format', 'xlsx')->toString();
        $rows = [];
        foreach (Product::with('category')->orderBy('name')->get() as $product) {
            $rows[] = [
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'name' => $product->name,
                'brand' => $product->brand,
                'category' => $product->category?->name,
                'unit' => $product->unit,
                'cost' => (float) $product->cost,
                'price' => (float) $product->price,
                'tax_rate' => (float) $product->tax_rate,
                'stock' => (int) $product->current_stock,
                'status' => $product->status instanceof ProductStatusEnum ? $product->status->value : (string) $product->status,
            ];
        }

        return [
            'format' => in_array($format, ['xlsx', 'pdf'], true) ? $format : 'xlsx',
            'filename' => 'productos.'.(in_array($format, ['pdf'], true) ? 'pdf' : 'xlsx'),
            'rows' => $rows,
        ];
    }

    /** @param array<int, array<string, mixed>> $products */
    public function importProducts(array $products): int
    {
        return DB::transaction(function () use ($products): int {
            $count = 0;
            foreach ($products as $row) {
                /** @var array<string, mixed> $row */
                Product::updateOrCreate(
                    ['sku' => $row['sku']],
                    [
                        'name' => $row['name'],
                        'price' => $row['price'] ?? 0,
                        'unit' => $row['unit'] ?? 'unit',
                        'status' => $row['status'] ?? 'active',
                    ]
                );
                $count++;
            }

            return $count;
        });
    }
}
