<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PurchaseOrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PurchaseOrderItem */
class PurchaseOrderItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'purchase_order_id' => $this->purchase_order_id,
            'product_id' => $this->product_id,
            'product' => new ProductResource($this->whenLoaded('product')),
            'product_name' => $this->product_name,
            'sku' => $this->sku,
            'quantity' => (int) $this->quantity,
            'received_quantity' => (int) $this->received_quantity,
            'pending_quantity' => (int) $this->pending_quantity,
            'received_percentage' => (int) $this->quantity > 0 ? round(((int) $this->received_quantity / (int) $this->quantity) * 100, 2) : 0,
            'unit_cost' => (float) $this->unit_cost,
            'subtotal' => (float) $this->subtotal,
        ];
    }
}
