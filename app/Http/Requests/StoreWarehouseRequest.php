<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Warehouse;

class StoreWarehouseRequest extends BaseWarehouseRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Warehouse::class) ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
