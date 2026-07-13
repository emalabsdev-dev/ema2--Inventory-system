<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateStockCountRequest extends BaseStockCountRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('stock-counts.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
