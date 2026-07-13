<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreStockCountRequest extends BaseStockCountRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('stock-counts.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
