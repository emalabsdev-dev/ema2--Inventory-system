<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SaleItem> */
class SaleItemFactory extends Factory
{
    protected $model = SaleItem::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $product = Product::query()->inRandomOrder()->first();
        $quantity = fake()->numberBetween(1, 8);
        $price = $product ? (float) $product->price : fake()->randomFloat(2, 10, 500);

        return [
            'sale_id' => Sale::query()->inRandomOrder()->value('id'),
            'product_id' => $product?->id,
            'product_name' => $product?->name ?? fake()->words(3, true),
            'sku' => $product?->sku,
            'quantity' => $quantity,
            'unit_price' => $price,
            'subtotal' => $quantity * $price,
        ];
    }
}
