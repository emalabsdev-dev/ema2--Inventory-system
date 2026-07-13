<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AccountsPayable;
use App\Models\AccountsPayablePayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AccountsPayablePayment> */
class AccountsPayablePaymentFactory extends Factory
{
    protected $model = AccountsPayablePayment::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'accounts_payable_id' => AccountsPayable::query()->inRandomOrder()->value('id'),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'paid_at' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'created_by' => User::query()->inRandomOrder()->value('id'),
            'payment_method' => fake()->randomElement(['cash', 'credit_card', 'bank_transfer']),
            'reference' => fake()->optional()->bothify('PAY-####'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
