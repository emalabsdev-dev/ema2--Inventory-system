<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\StockCount;
use App\Models\StockCountItem;
use App\Models\WarehouseProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockCountItem> */
class StockCountItemFactory extends Factory
{
    protected $model = StockCountItem::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        /** @var WarehouseProduct|null $stock */
        $stock = WarehouseProduct::query()->inRandomOrder()->first();
        $expected = (int) ($stock?->quantity ?? 0);
        $counted = max(0, $expected + fake()->numberBetween(-3, 3));

        return [
            'stock_count_id' => StockCount::query()->inRandomOrder()->value('id'),
            'warehouse_product_id' => $stock?->id,
            'product_id' => $stock?->product_id,
            'expected_quantity' => $expected,
            'counted_quantity' => $counted,
            'difference' => $counted - $expected,
            'adjustment_processed_at' => null,
        ];
    }
}
