<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\StockCountStatusEnum;
use App\Models\StockCount;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<StockCount> */
class StockCountFactory extends Factory
{
    protected $model = StockCount::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::query()->where('status', 'active')->inRandomOrder()->value('id'),
            'created_by' => User::query()->inRandomOrder()->value('id'),
            'approved_by' => null,
            'status' => fake()->randomElement([StockCountStatusEnum::DRAFT->value, StockCountStatusEnum::COUNTING->value, StockCountStatusEnum::COMPLETED->value]),
            'started_at' => now(),
            'completed_at' => null,
            'adjusted_at' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
