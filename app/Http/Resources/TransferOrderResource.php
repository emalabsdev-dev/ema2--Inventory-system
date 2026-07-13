<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\TransferOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin TransferOrder */
class TransferOrderResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transfer_number' => $this->transfer_number,
            'origin_warehouse_id' => $this->origin_warehouse_id,
            'origin_warehouse' => new WarehouseResource($this->whenLoaded('originWarehouse')),
            'destination_warehouse_id' => $this->destination_warehouse_id,
            'destination_warehouse' => new WarehouseResource($this->whenLoaded('destinationWarehouse')),
            'requested_by' => $this->requested_by,
            'requested_user' => new UserResource($this->whenLoaded('requestedBy')),
            'approved_by' => $this->approved_by,
            'approved_user' => new UserResource($this->whenLoaded('approvedBy')),
            'status' => $this->status,
            'notes' => $this->notes,
            'transferred_at' => $this->transferred_at,
            'received_at' => $this->received_at,
            'inventory_processed_at' => $this->received_at,
            'items' => TransferOrderItemResource::collection($this->whenLoaded('items')),
            'items_count' => $this->whenCounted('items'),
            'total_quantity' => (fn () => is_numeric($v = $this->items_sum_quantity ?? $this->items->sum('quantity')) ? (int) $v : 0)(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
