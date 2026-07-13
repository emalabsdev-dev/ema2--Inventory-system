<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Models\Client;
use App\Models\Sale;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Sale> */
class SaleFactory extends Factory
{
    protected $model = Sale::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 80, 8000);
        $tax = $subtotal * 0.18;

        return [
            'client_id' => Client::query()->inRandomOrder()->value('id'),
            'warehouse_id' => Warehouse::query()->inRandomOrder()->value('id'),
            'sale_date' => fake()->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'currency' => 'USD',
            'payment_method' => fake()->randomElement(['cash', 'credit_card', 'bank_transfer']),
            'payment_status' => fake()->randomElement(PaymentStatusEnum::cases())->value,
            'status' => fake()->randomElement(SaleStatusEnum::cases())->value,
            'subtotal' => $subtotal,
            'tax_percentage' => 18,
            'tax_amount' => $tax,
            'discount_percentage' => 0,
            'discount_amount' => 0,
            'total_amount' => $subtotal + $tax,
        ];
    }
}
