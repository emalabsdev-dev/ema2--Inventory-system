<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\InventoryMovementTypeEnum;
use App\Models\InventoryMovement;
use App\Models\WarehouseProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InventoryMovement> */
class InventoryMovementFactory extends Factory
{
    protected $model = InventoryMovement::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        /** @var WarehouseProduct|null $warehouseProduct */
        $warehouseProduct = WarehouseProduct::with('warehouse', 'product')->inRandomOrder()->first();
        $stockBefore = (int) ($warehouseProduct?->quantity ?? 0);
        $quantity = fake()->numberBetween(1, 20);

        return [
            'warehouse_product_id' => $warehouseProduct?->id,
            'warehouse_id' => $warehouseProduct?->warehouse_id,
            'product_id' => $warehouseProduct?->product_id,
            'movement_type' => InventoryMovementTypeEnum::INITIAL_STOCK->value,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $stockBefore + $quantity,
            'reference_type' => 'demo',
            'reference_id' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
