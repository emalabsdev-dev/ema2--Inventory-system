<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdatePurchaseOrderRequest extends BasePurchaseOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('purchases.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
