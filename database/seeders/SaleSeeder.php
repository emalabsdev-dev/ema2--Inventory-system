<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\SaleStatusEnum;
use App\Models\Client;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        if (Client::query()->doesntExist() || Product::query()->doesntExist() || Warehouse::query()->doesntExist() || WarehouseProduct::query()->doesntExist() || Sale::query()->exists()) {
            return;
        }

        $statuses = [
            SaleStatusEnum::DRAFT,
            SaleStatusEnum::PENDING,
            SaleStatusEnum::APPROVED,
            SaleStatusEnum::COMPLETED,
            SaleStatusEnum::CANCELLED,
            SaleStatusEnum::PENDING,
            SaleStatusEnum::APPROVED,
            SaleStatusEnum::COMPLETED,
        ];

        foreach ($statuses as $status) {
            DB::transaction(function () use ($status): void {
                /** @var WarehouseProduct $baseStock */
                $baseStock = WarehouseProduct::with('product')->where('available_quantity', '>', 3)->inRandomOrder()->firstOrFail();

                /** @var Sale $sale */
                $sale = Sale::factory()->create([
                    'warehouse_id' => $baseStock->warehouse_id,
                    'status' => $status->value,
                    'payment_status' => $status === SaleStatusEnum::COMPLETED ? 'paid' : 'pending',
                ]);

                $stocks = WarehouseProduct::with('product')
                    ->where('warehouse_id', $baseStock->warehouse_id)
                    ->where('available_quantity', '>', 0)
                    ->inRandomOrder()
                    ->limit(fake()->numberBetween(1, 3))
                    ->get();

                foreach ($stocks as $stock) {
                    $product = $stock->product;
                    if (! $product) {
                        continue;
                    }

                    $quantity = min(fake()->numberBetween(1, 2), (int) $stock->available_quantity);
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'quantity' => $quantity,
                        'unit_price' => $product->price,
                        'subtotal' => $quantity * (float) $product->price,
                    ]);
                }

                $subtotal = (float) $sale->items()->sum('subtotal');
                $taxAmount = $subtotal * ((float) $sale->tax_percentage / 100);
                $discountAmount = $subtotal * ((float) $sale->discount_percentage / 100);
                $sale->update([
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $subtotal + $taxAmount - $discountAmount,
                ]);

                if ($status === SaleStatusEnum::COMPLETED) {
                    $this->processCompletedSale($sale);
                } elseif (in_array($status, [SaleStatusEnum::PENDING, SaleStatusEnum::APPROVED], true)) {
                    $this->reserveSale($sale);
                }
            });
        }
    }

    private function reserveSale(Sale $sale): void
    {
        foreach ($sale->items()->get() as $item) {
            /** @var WarehouseProduct $stock */
            $stock = WarehouseProduct::where('warehouse_id', $sale->warehouse_id)
                ->where('product_id', $item->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $reserved = (int) $stock->reserved_quantity + (int) $item->quantity;
            $stock->update([
                'reserved_quantity' => $reserved,
                'available_quantity' => (int) $stock->quantity - $reserved,
            ]);
        }
    }

    private function processCompletedSale(Sale $sale): void
    {
        $userId = User::query()->value('id');

        foreach ($sale->items()->get() as $item) {
            /** @var WarehouseProduct $stock */
            $stock = WarehouseProduct::where('warehouse_id', $sale->warehouse_id)
                ->where('product_id', $item->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = (int) $stock->quantity;
            $quantity = (int) $item->quantity;
            $stockAfter = $stockBefore - $quantity;
            $reserved = (int) $stock->reserved_quantity;

            $stock->update([
                'quantity' => $stockAfter,
                'available_quantity' => max(0, $stockAfter - $reserved),
            ]);

            InventoryMovement::create([
                'warehouse_product_id' => $stock->id,
                'warehouse_id' => $stock->warehouse_id,
                'product_id' => $stock->product_id,
                'movement_type' => InventoryMovementTypeEnum::SALE->value,
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'reference_type' => Sale::class,
                'reference_id' => $sale->id,
                'notes' => "Salida automática por venta {$sale->invoice_number}.",
                'created_by' => $userId,
            ]);
        }

        $sale->forceFill([
            'delivered_at' => now(),
            'inventory_processed_at' => now(),
        ])->save();
    }
}
