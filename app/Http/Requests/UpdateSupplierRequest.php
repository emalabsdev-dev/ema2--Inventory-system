<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateSupplierRequest extends BaseSupplierRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('suppliers.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
