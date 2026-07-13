<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\InventoryMovementTypeEnum;
use App\Enums\TransferStatusEnum;
use App\Models\InventoryMovement;
use App\Models\TransferOrder;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WarehouseProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Warehouse::query()->count() < 2 || WarehouseProduct::query()->doesntExist() || TransferOrder::query()->exists()) {
            return;
        }

        $statuses = [TransferStatusEnum::DRAFT, TransferStatusEnum::APPROVED, TransferStatusEnum::IN_TRANSIT, TransferStatusEnum::COMPLETED, TransferStatusEnum::COMPLETED];

        foreach ($statuses as $status) {
            DB::transaction(function () use ($status): void {
                /** @var WarehouseProduct $originStock */
                $originStock = WarehouseProduct::with('product')->where('available_quantity', '>', 3)->inRandomOrder()->firstOrFail();
                $destinationId = Warehouse::where('id', '!=', $originStock->warehouse_id)->where('status', 'active')->inRandomOrder()->value('id');

                if (! is_string($destinationId)) {
                    return;
                }

                $userId = User::query()->value('id');
                /** @var TransferOrder $transfer */
                $transfer = TransferOrder::factory()->create([
                    'origin_warehouse_id' => $originStock->warehouse_id,
                    'destination_warehouse_id' => $destinationId,
                    'requested_by' => $userId,
                    'approved_by' => $status === TransferStatusEnum::DRAFT ? null : $userId,
                    'status' => $status->value,
                ]);

                $stocks = WarehouseProduct::with('product')->where('warehouse_id', $originStock->warehouse_id)->where('available_quantity', '>', 0)->inRandomOrder()->limit(fake()->numberBetween(1, 3))->get();
                foreach ($stocks as $stock) {
                    if (! $stock->product) {
                        continue;
                    }
                    $transfer->items()->create([
                        'product_id' => $stock->product_id,
                        'quantity' => min(fake()->numberBetween(1, 2), (int) $stock->available_quantity),
                    ]);
                }

                if ($status === TransferStatusEnum::COMPLETED) {
                    $this->processCompletedTransfer($transfer, (string) $userId);
                }
            });
        }
    }

    private function processCompletedTransfer(TransferOrder $transfer, string $userId): void
    {
        foreach ($transfer->items()->get() as $item) {
            /** @var WarehouseProduct $originStock */
            $originStock = WarehouseProduct::where('warehouse_id', $transfer->origin_warehouse_id)->where('product_id', $item->product_id)->lockForUpdate()->firstOrFail();
            /** @var WarehouseProduct|null $destinationStock */
            $destinationStock = WarehouseProduct::where('warehouse_id', $transfer->destination_warehouse_id)->where('product_id', $item->product_id)->lockForUpdate()->first();
            if (! $destinationStock) {
                $destinationStock = WarehouseProduct::create(['warehouse_id' => $transfer->destination_warehouse_id, 'product_id' => $item->product_id, 'quantity' => 0, 'reserved_quantity' => 0, 'available_quantity' => 0, 'minimum_stock' => 0, 'maximum_stock' => 0]);
                $destinationStock = WarehouseProduct::whereKey($destinationStock->id)->lockForUpdate()->firstOrFail();
            }

            $quantity = (int) $item->quantity;
            $originBefore = (int) $originStock->quantity;
            $originAfter = $originBefore - $quantity;
            $originStock->update(['quantity' => $originAfter, 'available_quantity' => max(0, $originAfter - (int) $originStock->reserved_quantity)]);
            InventoryMovement::create(['warehouse_product_id' => $originStock->id, 'warehouse_id' => $originStock->warehouse_id, 'product_id' => $originStock->product_id, 'movement_type' => InventoryMovementTypeEnum::TRANSFER_OUT->value, 'quantity' => $quantity, 'stock_before' => $originBefore, 'stock_after' => $originAfter, 'reference_type' => TransferOrder::class, 'reference_id' => $transfer->id, 'notes' => "Transferencia {$transfer->transfer_number} hacia almacén destino.", 'created_by' => $userId]);

            $destinationBefore = (int) $destinationStock->quantity;
            $destinationAfter = $destinationBefore + $quantity;
            $destinationStock->update(['quantity' => $destinationAfter, 'available_quantity' => max(0, $destinationAfter - (int) $destinationStock->reserved_quantity)]);
            InventoryMovement::create(['warehouse_product_id' => $destinationStock->id, 'warehouse_id' => $destinationStock->warehouse_id, 'product_id' => $destinationStock->product_id, 'movement_type' => InventoryMovementTypeEnum::TRANSFER_IN->value, 'quantity' => $quantity, 'stock_before' => $destinationBefore, 'stock_after' => $destinationAfter, 'reference_type' => TransferOrder::class, 'reference_id' => $transfer->id, 'notes' => "Transferencia {$transfer->transfer_number} recibida desde almacén origen.", 'created_by' => $userId]);
        }

        $transfer->forceFill(['transferred_at' => now(), 'received_at' => now()])->save();
    }
}
