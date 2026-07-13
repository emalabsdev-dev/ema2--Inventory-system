<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CustomerReturn;
use App\Models\CustomerReturnItem;
use App\Models\SaleItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CustomerReturnItem> */
class CustomerReturnItemFactory extends Factory
{
    protected $model = CustomerReturnItem::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $item = SaleItem::query()->whereNotNull('product_id')->inRandomOrder()->first();

        return ['customer_return_id' => CustomerReturn::query()->inRandomOrder()->value('id'), 'sale_item_id' => $item?->id, 'product_id' => $item?->product_id, 'quantity' => 1, 'reason' => fake()->optional()->sentence(3)];
    }
}
