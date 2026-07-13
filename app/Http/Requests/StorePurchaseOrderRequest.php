<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StorePurchaseOrderRequest extends BasePurchaseOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('purchases.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
