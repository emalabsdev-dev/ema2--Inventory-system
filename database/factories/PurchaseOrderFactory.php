<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PaymentStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    protected $model = PurchaseOrder::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 300, 25000);
        $taxPercentage = fake()->randomElement([0, 8, 12, 18]);
        $discountPercentage = fake()->randomElement([0, 2, 5, 10]);
        $shippingCost = fake()->randomFloat(2, 0, 500);
        $taxAmount = $subtotal * ($taxPercentage / 100);
        $discountAmount = $subtotal * ($discountPercentage / 100);

        return [
            'supplier_id' => Supplier::query()->inRandomOrder()->value('id'),
            'warehouse_id' => Warehouse::query()->where('status', 'active')->inRandomOrder()->value('id'),
            'order_date' => fake()->dateTimeBetween('-90 days', 'now')->format('Y-m-d'),
            'expected_date' => fake()->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'currency' => fake()->randomElement(['USD', 'EUR', 'PEN']),
            'payment_method' => fake()->randomElement(['bank_transfer', 'credit_card', 'cash', 'supplier_credit']),
            'payment_status' => fake()->randomElement(PaymentStatusEnum::cases())->value,
            'status' => fake()->randomElement(PurchaseStatusEnum::cases())->value,
            'received_at' => null,
            'inventory_processed_at' => null,
            'notes' => fake()->optional()->sentence(),
            'subtotal' => $subtotal,
            'tax_percentage' => $taxPercentage,
            'tax_amount' => $taxAmount,
            'discount_percentage' => $discountPercentage,
            'discount_amount' => $discountAmount,
            'shipping_cost' => $shippingCost,
            'total_amount' => $subtotal + $taxAmount - $discountAmount + $shippingCost,
        ];
    }
}
