<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreSaleRequest extends BaseSaleRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('sales.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
