<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Illuminate\Database\Seeder;

class WarehouseProductSeeder extends Seeder
{
    public function run(): void
    {
        if (WarehouseProduct::query()->exists()) {
            return;
        }

        $warehouses = Warehouse::query()->orderByDesc('is_main')->orderBy('name')->get();
        $products = Product::query()->orderBy('name')->get();

        if ($warehouses->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($warehouses as $warehouseIndex => $warehouse) {
            $productsForWarehouse = $products->slice($warehouseIndex * 4, 8)->whenEmpty(fn () => $products->take(6));

            foreach ($productsForWarehouse as $productIndex => $product) {
                $quantity = max(0, 150 - ($warehouseIndex * 25) - ($productIndex * 8));
                $reserved = min($quantity, $productIndex % 3 === 0 ? 5 : 0);

                WarehouseProduct::create([
                    'warehouse_id' => $warehouse->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'reserved_quantity' => $reserved,
                    'available_quantity' => $quantity - $reserved,
                    'minimum_stock' => 10,
                    'maximum_stock' => 250,
                ]);
            }
        }
    }
}
