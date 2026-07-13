<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\StockCountItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin StockCountItem */
class StockCountItemResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'stock_count_id' => $this->stock_count_id,
            'warehouse_product_id' => $this->warehouse_product_id,
            'warehouse_product' => new WarehouseProductResource($this->whenLoaded('warehouseProduct')),
            'product_id' => $this->product_id,
            'product' => new ProductResource($this->whenLoaded('product')),
            'expected_quantity' => (int) $this->expected_quantity,
            'counted_quantity' => (int) $this->counted_quantity,
            'difference' => (int) $this->difference,
            'adjustment_processed_at' => $this->adjustment_processed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
