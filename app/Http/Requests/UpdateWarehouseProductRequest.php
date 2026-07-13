<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateWarehouseProductRequest extends BaseWarehouseProductRequest
{
    public function authorize(): bool
    {
        $warehouseProduct = $this->route('warehouseProduct');

        return $warehouseProduct !== null && ($this->user()?->can('update', $warehouseProduct) ?? false);
    }

    protected function isStore(): bool
    {
        return false;
    }
}
