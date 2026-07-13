<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class PurchaseOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Supplier::query()->doesntExist() || Warehouse::query()->doesntExist() || Product::query()->doesntExist() || PurchaseOrder::query()->exists()) {
            return;
        }

        PurchaseOrder::factory()
            ->count(12)
            ->create()
            ->each(function (PurchaseOrder $order): void {
                PurchaseOrderItem::factory()
                    ->count(fake()->numberBetween(2, 5))
                    ->create(['purchase_order_id' => $order->id]);

                $subtotal = (float) $order->items()->sum('subtotal');
                $taxAmount = $subtotal * ((float) $order->tax_percentage / 100);
                $discountAmount = $subtotal * ((float) $order->discount_percentage / 100);

                $order->update([
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $subtotal + $taxAmount - $discountAmount + (float) $order->shipping_cost,
                ]);
            });
    }
}
