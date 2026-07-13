<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\FinancialAccountStatusEnum;
use App\Models\AccountsPayable;
use App\Models\PurchaseOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<AccountsPayable> */
class AccountsPayableFactory extends Factory
{
    protected $model = AccountsPayable::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $order = PurchaseOrder::query()->doesntHave('accountsPayable')->inRandomOrder()->first();
        $total = $order ? (float) $order->total_amount : fake()->randomFloat(2, 100, 5000);
        $paid = fake()->randomFloat(2, 0, $total);

        return [
            'purchase_order_id' => $order?->id,
            'supplier_id' => $order?->supplier_id,
            'total_amount' => $total,
            'paid_amount' => $paid,
            'pending_amount' => $total - $paid,
            'issued_at' => $order?->order_date ?? fake()->dateTimeBetween('-60 days', 'now')->format('Y-m-d'),
            'due_at' => $order?->expected_date ?? fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'status' => $paid <= 0 ? FinancialAccountStatusEnum::PENDING->value : FinancialAccountStatusEnum::PARTIAL->value,
        ];
    }
}
