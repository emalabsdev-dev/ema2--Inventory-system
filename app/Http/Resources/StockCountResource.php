<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\StockCount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin StockCount */
class StockCountResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'warehouse_id' => $this->warehouse_id,
            'warehouse' => new WarehouseResource($this->whenLoaded('warehouse')),
            'created_by' => $this->created_by,
            'created_user' => new UserResource($this->whenLoaded('createdBy')),
            'approved_by' => $this->approved_by,
            'approved_user' => new UserResource($this->whenLoaded('approvedBy')),
            'status' => $this->status,
            'started_at' => $this->started_at,
            'completed_at' => $this->completed_at,
            'adjusted_at' => $this->adjusted_at,
            'notes' => $this->notes,
            'items' => StockCountItemResource::collection($this->whenLoaded('items')),
            'movements' => InventoryMovementResource::collection($this->whenLoaded('inventoryMovements')),
            'items_count' => $this->whenCounted('items'),
            'total_expected' => (fn () => is_numeric($v = $this->items_sum_expected_quantity ?? $this->items->sum('expected_quantity')) ? (int) $v : 0)(),
            'total_counted' => (fn () => is_numeric($v = $this->items_sum_counted_quantity ?? $this->items->sum('counted_quantity')) ? (int) $v : 0)(),
            'total_difference' => (fn () => is_numeric($v = $this->items_sum_difference ?? $this->items->sum('difference')) ? (int) $v : 0)(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
