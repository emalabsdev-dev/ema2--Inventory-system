<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreCustomerReturnRequest extends BaseCustomerReturnRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('customer-returns.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
