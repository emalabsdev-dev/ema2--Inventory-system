<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Sale;
use App\Models\WarehouseProduct;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Sale */
class SaleResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'client_id' => $this->client_id,
            'client' => new ClientResource($this->whenLoaded('client')),
            'warehouse_id' => $this->warehouse_id,
            'warehouse' => new WarehouseResource($this->whenLoaded('warehouse')),
            'sale_date' => $this->sale_date,
            'due_date' => $this->due_date,
            'currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'status' => $this->status,
            'reservation_status' => $this->reservationStatus(),
            'inventory_summary' => $this->inventorySummary(),
            'delivered_at' => $this->delivered_at,
            'inventory_processed_at' => $this->inventory_processed_at,
            'notes' => $this->notes,
            'items' => SaleItemResource::collection($this->whenLoaded('items')),
            'subtotal' => (float) $this->subtotal,
            'tax_percentage' => (float) $this->tax_percentage,
            'tax_amount' => (float) $this->tax_amount,
            'discount_percentage' => (float) $this->discount_percentage,
            'discount_amount' => (float) $this->discount_amount,
            'total_amount' => (float) $this->total_amount,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private function reservationStatus(): string
    {
        $s = $this->status;
        $status = $s instanceof \BackedEnum ? $s->value : (is_string($s) ? $s : '');
        $status = (string) $status;

        if ($this->inventory_processed_at !== null) {
            return 'processed';
        }

        if ($status === 'cancelled') {
            return 'cancelled';
        }

        if (in_array($status, ['pending', 'approved'], true)) {
            return 'reserved';
        }

        return 'unreserved';
    }

    /** @return array{physical_stock: int, reserved_stock: int, available_stock: int, sale_reserved_quantity: int} */
    private function inventorySummary(): array
    {
        if ($this->warehouse_id === null || ! $this->relationLoaded('items')) {
            return ['physical_stock' => 0, 'reserved_stock' => 0, 'available_stock' => 0, 'sale_reserved_quantity' => 0];
        }

        $productIds = $this->items->pluck('product_id')->filter()->unique()->values();
        if ($productIds->isEmpty()) {
            return ['physical_stock' => 0, 'reserved_stock' => 0, 'available_stock' => 0, 'sale_reserved_quantity' => 0];
        }

        $stocks = WarehouseProduct::where('warehouse_id', $this->warehouse_id)
            ->whereIn('product_id', $productIds)
            ->get(['quantity', 'reserved_quantity', 'available_quantity']);

        return [
            'physical_stock' => (fn () => is_numeric($v = $stocks->sum('quantity')) ? (int) $v : 0)(),
            'reserved_stock' => (fn () => is_numeric($v = $stocks->sum('reserved_quantity')) ? (int) $v : 0)(),
            'available_stock' => (fn () => is_numeric($v = $stocks->sum('available_quantity')) ? (int) $v : 0)(),
            'sale_reserved_quantity' => $this->reservationStatus() === 'reserved' ? (fn () => is_numeric($v = $this->items->sum('quantity')) ? (int) $v : 0)() : 0,
        ];
    }
}
