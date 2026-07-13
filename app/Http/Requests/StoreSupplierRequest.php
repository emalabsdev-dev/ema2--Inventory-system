<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreSupplierRequest extends BaseSupplierRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('suppliers.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
