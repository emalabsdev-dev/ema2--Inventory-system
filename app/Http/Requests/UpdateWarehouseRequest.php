<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateWarehouseRequest extends BaseWarehouseRequest
{
    public function authorize(): bool
    {
        $warehouse = $this->route('warehouse');

        return $warehouse !== null && ($this->user()?->can('update', $warehouse) ?? false);
    }

    protected function isStore(): bool
    {
        return false;
    }
}
