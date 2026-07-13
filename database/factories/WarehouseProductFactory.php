<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WarehouseProduct> */
class WarehouseProductFactory extends Factory
{
    protected $model = WarehouseProduct::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(5, 180);
        $reserved = fake()->numberBetween(0, min(20, $quantity));

        return [
            'warehouse_id' => Warehouse::query()->inRandomOrder()->value('id'),
            'product_id' => Product::query()->inRandomOrder()->value('id'),
            'quantity' => $quantity,
            'reserved_quantity' => $reserved,
            'available_quantity' => $quantity - $reserved,
            'minimum_stock' => fake()->numberBetween(3, 20),
            'maximum_stock' => fake()->numberBetween(100, 400),
        ];
    }
}
