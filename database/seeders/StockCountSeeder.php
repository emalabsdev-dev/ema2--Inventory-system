<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\StockCountStatusEnum;
use App\Models\StockCount;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class StockCountSeeder extends Seeder
{
    public function run(): void
    {
        $warehouse = Warehouse::query()->where('status', 'active')->first();
        if (! $warehouse) {
            return;
        }

        $stocks = $warehouse->warehouseProducts()->with('product')->limit(3)->get();
        if ($stocks->isEmpty()) {
            return;
        }

        $stockCount = StockCount::create([
            'warehouse_id' => $warehouse->id,
            'created_by' => null,
            'status' => StockCountStatusEnum::DRAFT->value,
            'started_at' => now(),
            'notes' => 'Conteo físico de ejemplo.',
        ]);

        foreach ($stocks as $stock) {
            $stockCount->items()->create([
                'warehouse_product_id' => $stock->id,
                'product_id' => $stock->product_id,
                'expected_quantity' => (int) $stock->quantity,
                'counted_quantity' => (int) $stock->quantity,
                'difference' => 0,
            ]);
        }
    }
}
