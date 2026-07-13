<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProductStatusEnum;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $stock = fake()->numberBetween(0, 200);
        $stockMin = fake()->numberBetween(5, 25);

        return [
            'sku' => strtoupper(fake()->bothify('PRD-####-??')),
            'barcode' => fake()->ean13(),
            'name' => fake()->words(3, true),
            'description' => fake()->optional()->sentence(),
            'brand' => fake()->company(),
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'unit' => fake()->randomElement(['unit', 'box', 'kg', 'lt']),
            'cost' => fake()->randomFloat(2, 5, 600),
            'price' => fake()->randomFloat(2, 10, 1200),
            'tax_rate' => fake()->randomElement([0, 8, 12, 18]),
            'stock_min' => $stockMin,
            'stock_max' => fake()->numberBetween(100, 500),
            'current_stock' => $stock,
            'status' => $stock === 0 ? ProductStatusEnum::OUT_OF_STOCK->value : ($stock <= $stockMin ? ProductStatusEnum::LOW_STOCK->value : ProductStatusEnum::ACTIVE->value),
            'variants' => [],
            'history' => [['event' => 'created', 'label' => 'Producto creado', 'at' => now()->toISOString()]],
        ];
    }
}
