<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ReturnStatusEnum;
use App\Models\PurchaseOrder;
use App\Models\SupplierReturn;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SupplierReturn> */
class SupplierReturnFactory extends Factory
{
    protected $model = SupplierReturn::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $order = PurchaseOrder::query()->whereNotNull('warehouse_id')->inRandomOrder()->first();

        return ['purchase_order_id' => $order?->id, 'warehouse_id' => $order?->warehouse_id, 'created_by' => User::query()->inRandomOrder()->value('id'), 'approved_by' => null, 'status' => ReturnStatusEnum::DRAFT->value, 'reason' => fake()->sentence(3), 'notes' => fake()->optional()->sentence(), 'completed_at' => null];
    }
}
