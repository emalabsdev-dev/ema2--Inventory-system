<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\PurchaseOrderItem;
use App\Models\SupplierReturn;
use App\Models\SupplierReturnItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SupplierReturnItem> */
class SupplierReturnItemFactory extends Factory
{
    protected $model = SupplierReturnItem::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $item = PurchaseOrderItem::query()->whereNotNull('product_id')->inRandomOrder()->first();

        return ['supplier_return_id' => SupplierReturn::query()->inRandomOrder()->value('id'), 'purchase_order_item_id' => $item?->id, 'product_id' => $item?->product_id, 'quantity' => 1, 'reason' => fake()->optional()->sentence(3)];
    }
}
