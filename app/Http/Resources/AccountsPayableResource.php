<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\AccountsPayable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AccountsPayable */
class AccountsPayableResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'purchase_order_id' => $this->purchase_order_id, 'purchase_order' => new PurchaseOrderResource($this->whenLoaded('purchaseOrder')), 'supplier_id' => $this->supplier_id, 'supplier' => new SupplierResource($this->whenLoaded('supplier')), 'total_amount' => (float) $this->total_amount, 'paid_amount' => (float) $this->paid_amount, 'pending_amount' => (float) $this->pending_amount, 'issued_at' => $this->issued_at, 'due_at' => $this->due_at, 'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status, 'payments' => AccountsPayablePaymentResource::collection($this->whenLoaded('payments')), 'created_at' => $this->created_at, 'updated_at' => $this->updated_at, 'deleted_at' => $this->deleted_at];
    }
}
