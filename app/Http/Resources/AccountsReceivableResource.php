<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\AccountsReceivable;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AccountsReceivable */
class AccountsReceivableResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'sale_id' => $this->sale_id, 'sale' => new SaleResource($this->whenLoaded('sale')), 'client_id' => $this->client_id, 'client' => new ClientResource($this->whenLoaded('client')), 'total_amount' => (float) $this->total_amount, 'paid_amount' => (float) $this->paid_amount, 'pending_amount' => (float) $this->pending_amount, 'issued_at' => $this->issued_at, 'due_at' => $this->due_at, 'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status, 'payments' => AccountsReceivablePaymentResource::collection($this->whenLoaded('payments')), 'created_at' => $this->created_at, 'updated_at' => $this->updated_at, 'deleted_at' => $this->deleted_at];
    }
}
