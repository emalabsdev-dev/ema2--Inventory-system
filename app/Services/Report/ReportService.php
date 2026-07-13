<?php

declare(strict_types=1);

namespace App\Services\Report;

use App\Http\Resources\InventoryMovementResource;
use App\Http\Resources\ProductResource;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\Performance\CacheService;
use BackedEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ReportService
{
    private readonly CacheService $cacheService;

    public function __construct(?CacheService $cacheService = null)
    {
        $this->cacheService = $cacheService ?? new CacheService;
    }

    /** @return array<string, mixed> */
    public function stockValuation(): array
    {
        return $this->cacheService->remember('reports', ['method' => 'stockValuation'], 180, function (): array {
            $products = Product::with('category')
                ->orderBy('name')
                ->get();

            /** @var int $totalStock */
            $totalStock = $products->sum('current_stock');
            /** @var float $totalValue */
            $totalValue = $products->sum(fn (Product $product): float => floatval($product->cost) * intval($product->current_stock));

            return [
                'summary' => [
                    'products' => $products->count(),
                    'total_stock' => $totalStock,
                    'total_value' => round($totalValue, 2),
                    'average_unit_cost' => $totalStock > 0 ? round($totalValue / $totalStock, 2) : 0,
                ],
                'data' => ProductResource::collection($products),
            ];
        });
    }

    /** @return array<string, mixed> */
    public function lowStock(): array
    {
        return $this->cacheService->remember('reports', ['method' => 'lowStock'], 120, function (): array {
            $products = Product::with('category')
                ->where(function ($query): void {
                    $query->whereColumn('current_stock', '<=', 'stock_min')
                        ->orWhere('current_stock', '<=', 0);
                })
                ->orderBy('current_stock')
                ->orderBy('name')
                ->get();

            return [
                'summary' => [
                    'products' => $products->count(),
                    'out_of_stock' => $products->where('current_stock', '<=', 0)->count(),
                    'low_stock' => $products->filter(fn (Product $product): bool => (int) $product->current_stock > 0 && (int) $product->current_stock <= (int) $product->stock_min)->count(),
                    'total_value_at_risk' => round((float) $products->sum(fn (Product $product): float => (float) $product->cost * (int) $product->current_stock), 2),
                ],
                'data' => ProductResource::collection($products),
            ];
        });
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $filters
     * @return array<string, mixed>
     */
    public function movements(array $filters): array
    {
        return $this->cacheService->remember('reports', ['method' => 'movements', 'filters' => $filters], 120, function () use ($filters): array {
            /** @var Collection<int, InventoryMovement> $movements */
            $movements = $this->movementsQuery($filters)->orderByDesc('created_at')->get();

            return [
                'summary' => [
                    'movements' => $movements->count(),
                    'entries' => $movements->where('movement_type.value', 'manual_entry')->count(),
                    'exits' => $movements->where('movement_type.value', 'manual_exit')->count(),
                    'total_quantity' => $movements->sum('quantity'),
                    'total_value' => 0,
                ],
                'data' => InventoryMovementResource::collection($movements),
            ];
        });
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $validated
     * @return array<string, mixed>
     */
    public function export(array $validated): array
    {
        $type = strval($validated['type'] ?? '');

        return [
            'filename' => 'report-'.$type.'-'.now()->format('Ymd-His').'.csv',
            'headers' => $this->csvHeaders($type),
            'rows' => $this->csvRows($validated),
        ];
    }

    /** @return array<int, string> */
    public function csvHeaders(string $type): array
    {
        return match ($type) {
            'stock-valuation' => ['SKU', 'Producto', 'Categoria', 'Stock', 'Costo unitario', 'Valor total'],
            'low-stock' => ['SKU', 'Producto', 'Categoria', 'Stock actual', 'Stock minimo', 'Estado'],
            default => ['Fecha', 'Referencia', 'Tipo', 'SKU', 'Producto', 'Cantidad', 'Stock anterior', 'Stock posterior'],
        };
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, array<int, string|int|float|null>>
     */
    public function csvRows(array $filters): array
    {
        if ($filters['type'] === 'movements') {
            /** @var array<string, bool|float|int|string|null> $filters */
            /** @var Collection<int, InventoryMovement> $movements */
            $movements = $this->movementsQuery($filters)->orderByDesc('created_at')->get();

            return $movements->map(fn (InventoryMovement $movement): array => [
                $movement->created_at?->format('Y-m-d H:i:s'),
                $movement->reference_type,
                $movement->movement_type instanceof BackedEnum ? $movement->movement_type->value : (string) $movement->movement_type,
                $movement->product?->sku,
                $movement->product?->name,
                (int) $movement->quantity,
                (int) $movement->stock_before,
                (int) $movement->stock_after,
            ])->all();
        }

        $query = Product::with('category')->orderBy('name');

        if ($filters['type'] === 'low-stock') {
            $query->where(fn ($sub) => $sub->whereColumn('current_stock', '<=', 'stock_min')->orWhere('current_stock', '<=', 0));
        }

        return $query->get()->map(function (Product $product) use ($filters): array {
            if ($filters['type'] === 'low-stock') {
                return [$product->sku, $product->name, $product->category?->name, (int) $product->current_stock, (int) $product->stock_min, $product->status instanceof BackedEnum ? $product->status->value : (string) $product->status];
            }

            return [$product->sku, $product->name, $product->category?->name, (int) $product->current_stock, (float) $product->cost, round((float) $product->cost * (int) $product->current_stock, 2)];
        })->all();
    }

    /**
     * @param  array<string, string|int|float|bool|null>  $filters
     * @return Builder<InventoryMovement>
     */
    public function movementsQuery(array $filters): Builder
    {
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;
        $movementType = $filters['movement_type'] ?? null;

        return InventoryMovement::with('product.category')
            ->when($dateFrom, fn ($query) => $query->whereDate('created_at', '>=', strval($dateFrom)))
            ->when($dateTo, fn ($query) => $query->whereDate('created_at', '<=', strval($dateTo)))
            ->when($movementType, fn ($query) => $query->where('movement_type', strval($movementType)));
    }
}
