<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreSupplierReturnRequest extends BaseSupplierReturnRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('supplier-returns.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
