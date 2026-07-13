<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\WarehouseStatusEnum;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Warehouse> */
class WarehouseFactory extends Factory
{
    protected $model = Warehouse::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Warehouse',
            'code' => strtoupper(fake()->unique()->bothify('WH-###')),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->country(),
            'phone' => fake()->optional()->phoneNumber(),
            'email' => fake()->optional()->companyEmail(),
            'manager' => fake()->name(),
            'description' => fake()->optional()->sentence(),
            'status' => fake()->randomElement([WarehouseStatusEnum::ACTIVE->value, WarehouseStatusEnum::INACTIVE->value]),
            'is_main' => false,
        ];
    }
}
