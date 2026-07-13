<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'barcode' => $this->barcode,
            'name' => $this->name,
            'description' => $this->description,
            'image_path' => $this->image_path,
            'brand' => $this->brand,
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'unit' => $this->unit,
            'cost' => (float) $this->cost,
            'price' => (float) $this->price,
            'tax_rate' => (float) $this->tax_rate,
            'stock_min' => (int) $this->stock_min,
            'stock_max' => (int) $this->stock_max,
            'current_stock' => (int) $this->current_stock,
            'stock_reserved' => (int) ($this->stock_reserved ?? 0),
            'stock_committed' => (int) ($this->stock_committed ?? 0),
            'stock_available' => max(0, (int) $this->current_stock - (int) ($this->stock_reserved ?? 0) - (int) ($this->stock_committed ?? 0)),
            'status' => $this->status,
            'variants' => $this->variants ?? [],
            'history' => $this->history ?? [],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
