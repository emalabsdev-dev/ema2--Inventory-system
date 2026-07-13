<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateSaleRequest extends BaseSaleRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('sales.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
