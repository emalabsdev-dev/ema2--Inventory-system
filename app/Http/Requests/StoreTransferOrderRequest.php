<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreTransferOrderRequest extends BaseTransferOrderRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('transfers.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
