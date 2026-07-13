<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateCustomerReturnRequest extends BaseCustomerReturnRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('customer-returns.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
