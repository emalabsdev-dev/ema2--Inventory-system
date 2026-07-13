<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\InventoryMovementTypeEnum;
use App\Models\InventoryMovement;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin InventoryMovement */
class KardexResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->created_at?->toDateString(),
            'time' => $this->created_at?->format('H:i:s'),
            'created_at' => $this->created_at,
            'product_id' => $this->product_id,
            'product' => new ProductResource($this->whenLoaded('product')),
            'sku' => $this->product?->sku,
            'warehouse_id' => $this->warehouse_id,
            'warehouse' => new WarehouseResource($this->whenLoaded('warehouse')),
            'warehouse_product_id' => $this->warehouse_product_id,
            'warehouse_product' => new WarehouseProductResource($this->whenLoaded('warehouseProduct')),
            'movement_type' => $this->movement_type,
            'user' => new UserResource($this->whenLoaded('user')),
            'created_by' => $this->created_by,
            'quantity' => (int) $this->quantity,
            'entry' => $this->entryQuantity(),
            'exit' => $this->exitQuantity(),
            'stock_before' => (int) $this->stock_before,
            'stock_after' => (int) $this->stock_after,
            'reference_type' => $this->reference_type,
            'reference_id' => $this->reference_id,
            'reference' => $this->referenceLabel(),
            'document' => $this->documentLabel(),
            'notes' => $this->notes,
        ];
    }

    private function entryQuantity(): int
    {
        $type = $this->movement_type instanceof InventoryMovementTypeEnum ? $this->movement_type : InventoryMovementTypeEnum::from((string) $this->movement_type);

        return match ($type) {
            InventoryMovementTypeEnum::MANUAL_ENTRY,
            InventoryMovementTypeEnum::INITIAL_STOCK,
            InventoryMovementTypeEnum::PURCHASE,
            InventoryMovementTypeEnum::TRANSFER_IN,
            InventoryMovementTypeEnum::RETURN_CUSTOMER => (int) $this->quantity,
            InventoryMovementTypeEnum::ADJUSTMENT => (int) $this->quantity > 0 ? (int) $this->quantity : 0,
            default => 0,
        };
    }

    private function exitQuantity(): int
    {
        $type = $this->movement_type instanceof InventoryMovementTypeEnum ? $this->movement_type : InventoryMovementTypeEnum::from((string) $this->movement_type);

        return match ($type) {
            InventoryMovementTypeEnum::MANUAL_EXIT,
            InventoryMovementTypeEnum::SALE,
            InventoryMovementTypeEnum::TRANSFER_OUT,
            InventoryMovementTypeEnum::RETURN_SUPPLIER => (int) $this->quantity,
            InventoryMovementTypeEnum::ADJUSTMENT => (int) $this->quantity < 0 ? abs((int) $this->quantity) : 0,
            default => 0,
        };
    }

    private function referenceLabel(): ?string
    {
        if ($this->reference_type === null || $this->reference_id === null) {
            return null;
        }

        return class_basename($this->reference_type).' #'.$this->reference_id;
    }

    private function documentLabel(): ?string
    {
        $reference = $this->whenLoaded('reference');

        if ($reference instanceof PurchaseOrder) {
            return $reference->order_number;
        }

        if ($reference instanceof Sale) {
            return $reference->invoice_number;
        }

        return $this->referenceLabel();
    }
}
