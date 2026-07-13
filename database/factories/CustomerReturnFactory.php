<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ReturnStatusEnum;
use App\Models\CustomerReturn;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CustomerReturn> */
class CustomerReturnFactory extends Factory
{
    protected $model = CustomerReturn::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $sale = Sale::query()->whereNotNull('warehouse_id')->inRandomOrder()->first();

        return ['sale_id' => $sale?->id, 'warehouse_id' => $sale?->warehouse_id, 'created_by' => User::query()->inRandomOrder()->value('id'), 'approved_by' => null, 'status' => ReturnStatusEnum::DRAFT->value, 'reason' => fake()->sentence(3), 'notes' => fake()->optional()->sentence(), 'completed_at' => null];
    }
}
