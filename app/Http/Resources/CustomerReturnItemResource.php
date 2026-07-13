<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\CustomerReturnItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin CustomerReturnItem */
class CustomerReturnItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer_return_id' => $this->customer_return_id,
            'sale_item_id' => $this->sale_item_id,
            'sale_item' => new SaleItemResource($this->whenLoaded('saleItem')),
            'product_id' => $this->product_id,
            'product' => new ProductResource($this->whenLoaded('product')),
            'quantity' => (int) $this->quantity,
            'reason' => $this->reason,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
