<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Product;
use App\Models\TransferOrder;
use App\Models\TransferOrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TransferOrderItem> */
class TransferOrderItemFactory extends Factory
{
    protected $model = TransferOrderItem::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'transfer_order_id' => TransferOrder::query()->inRandomOrder()->value('id'),
            'product_id' => Product::query()->inRandomOrder()->value('id'),
            'quantity' => fake()->numberBetween(1, 5),
        ];
    }
}
