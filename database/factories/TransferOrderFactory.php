<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TransferStatusEnum;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<TransferOrder> */
class TransferOrderFactory extends Factory
{
    protected $model = TransferOrder::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $origin = Warehouse::query()->where('status', 'active')->inRandomOrder()->value('id');
        $destination = Warehouse::query()->where('status', 'active')->where('id', '!=', $origin)->inRandomOrder()->value('id');

        return [
            'origin_warehouse_id' => $origin,
            'destination_warehouse_id' => $destination,
            'requested_by' => User::query()->inRandomOrder()->value('id'),
            'approved_by' => null,
            'status' => fake()->randomElement(TransferStatusEnum::cases())->value,
            'notes' => fake()->optional()->sentence(),
            'transferred_at' => null,
            'received_at' => null,
        ];
    }
}
