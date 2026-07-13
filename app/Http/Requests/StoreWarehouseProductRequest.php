<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\WarehouseProduct;

class StoreWarehouseProductRequest extends BaseWarehouseProductRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', WarehouseProduct::class) ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
