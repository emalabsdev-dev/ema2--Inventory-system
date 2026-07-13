<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreInventoryMovementRequest extends BaseInventoryMovementRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('inventory.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
