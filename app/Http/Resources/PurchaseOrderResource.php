<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PurchaseOrder */
class PurchaseOrderResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'supplier_id' => $this->supplier_id,
            'supplier' => new SupplierResource($this->whenLoaded('supplier')),
            'warehouse_id' => $this->warehouse_id,
            'warehouse' => new WarehouseResource($this->whenLoaded('warehouse')),
            'order_date' => $this->order_date,
            'expected_date' => $this->expected_date,
            'currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'status' => $this->status,
            'received_at' => $this->received_at,
            'inventory_processed_at' => $this->inventory_processed_at,
            'notes' => $this->notes,
            'items' => PurchaseOrderItemResource::collection($this->whenLoaded('items')),
            'movements' => InventoryMovementResource::collection($this->whenLoaded('inventoryMovements')),
            'total_ordered_quantity' => (fn () => is_numeric($v = $this->items->sum('quantity')) ? (int) $v : 0)(),
            'total_received_quantity' => (fn () => is_numeric($v = $this->items->sum('received_quantity')) ? (int) $v : 0)(),
            'total_pending_quantity' => (fn () => is_numeric($v = $this->items->sum('pending_quantity')) ? (int) $v : 0)(),
            'received_percentage' => (fn () => is_numeric($v = $this->items->sum('quantity')) && (int) $v > 0 ? round(((fn () => is_numeric($rv = $this->items->sum('received_quantity')) ? (int) $rv : 0)() / (fn () => is_numeric($qv = $this->items->sum('quantity')) ? (int) $qv : 0)()) * 100, 2) : 0)(),
            'subtotal' => (float) $this->subtotal,
            'tax_percentage' => (float) $this->tax_percentage,
            'tax_amount' => (float) $this->tax_amount,
            'discount_percentage' => (float) $this->discount_percentage,
            'discount_amount' => (float) $this->discount_amount,
            'shipping_cost' => (float) $this->shipping_cost,
            'total_amount' => (float) $this->total_amount,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
