<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\AccountsReceivablePayment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AccountsReceivablePayment */
class AccountsReceivablePaymentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'amount' => (float) $this->amount, 'paid_at' => $this->paid_at, 'created_by' => $this->created_by, 'user' => new UserResource($this->whenLoaded('user')), 'payment_method' => $this->payment_method, 'reference' => $this->reference, 'notes' => $this->notes, 'created_at' => $this->created_at];
    }
}
