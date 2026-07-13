<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\InventoryMovement;
use App\Models\WarehouseProduct;
use Illuminate\Database\Seeder;

class InventoryMovementSeeder extends Seeder
{
    public function run(): void
    {
        if (WarehouseProduct::query()->doesntExist() || InventoryMovement::query()->exists()) {
            return;
        }

        WarehouseProduct::query()->with('warehouse', 'product')->limit(30)->get()->each(function (WarehouseProduct $stock): void {
            InventoryMovement::create([
                'warehouse_product_id' => $stock->id,
                'warehouse_id' => $stock->warehouse_id,
                'product_id' => $stock->product_id,
                'movement_type' => 'initial_stock',
                'quantity' => $stock->quantity,
                'stock_before' => 0,
                'stock_after' => $stock->quantity,
                'reference_type' => 'seed',
                'notes' => 'Stock inicial de demostración.',
            ]);
        });
    }
}
