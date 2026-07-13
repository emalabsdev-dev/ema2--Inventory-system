<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FinancialAccountStatusEnum;
use App\Models\AccountsReceivable;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AccountsReceivable> */
class AccountsReceivableFactory extends Factory
{
    protected $model = AccountsReceivable::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $sale = Sale::query()->doesntHave('accountsReceivable')->inRandomOrder()->first();
        $total = $sale ? (float) $sale->total_amount : fake()->randomFloat(2, 100, 5000);
        $paid = fake()->randomFloat(2, 0, $total);

        return [
            'sale_id' => $sale?->id,
            'client_id' => $sale?->client_id,
            'total_amount' => $total,
            'paid_amount' => $paid,
            'pending_amount' => $total - $paid,
            'issued_at' => $sale?->sale_date ?? fake()->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
            'due_at' => $sale?->due_date ?? fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'status' => $paid <= 0 ? FinancialAccountStatusEnum::PENDING->value : FinancialAccountStatusEnum::PARTIAL->value,
        ];
    }
}
