<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PurchaseOrderItem>
 */
class PurchaseOrderItemFactory extends Factory
{
    protected $model = PurchaseOrderItem::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $product = Product::query()->inRandomOrder()->first();
        $quantity = fake()->numberBetween(1, 80);
        $unitCost = fake()->randomFloat(2, 5, 1200);

        return [
            'purchase_order_id' => PurchaseOrder::query()->inRandomOrder()->value('id'),
            'product_id' => $product?->id,
            'product_name' => $product?->name ?? fake()->words(3, true),
            'sku' => $product?->sku ?? strtoupper(fake()->bothify('SKU-####-??')),
            'quantity' => $quantity,
            'received_quantity' => 0,
            'pending_quantity' => $quantity,
            'unit_cost' => $unitCost,
            'subtotal' => $quantity * $unitCost,
        ];
    }
}
