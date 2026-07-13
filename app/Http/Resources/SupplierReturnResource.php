<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\SupplierReturn;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SupplierReturn */
class SupplierReturnResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'purchase_order_id' => $this->purchase_order_id,
            'purchase_order' => new PurchaseOrderResource($this->whenLoaded('purchaseOrder')),
            'warehouse_id' => $this->warehouse_id,
            'warehouse' => new WarehouseResource($this->whenLoaded('warehouse')),
            'created_by' => $this->created_by,
            'created_user' => new UserResource($this->whenLoaded('createdBy')),
            'approved_by' => $this->approved_by,
            'approved_user' => new UserResource($this->whenLoaded('approvedBy')),
            'status' => $this->status,
            'reason' => $this->reason,
            'notes' => $this->notes,
            'completed_at' => $this->completed_at,
            'items' => SupplierReturnItemResource::collection($this->whenLoaded('items')),
            'movements' => InventoryMovementResource::collection($this->whenLoaded('inventoryMovements')),
            'items_count' => $this->whenCounted('items'),
            'total_quantity' => (fn () => is_numeric($v = $this->items_sum_quantity ?? $this->items->sum('quantity')) ? (int) $v : 0)(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
