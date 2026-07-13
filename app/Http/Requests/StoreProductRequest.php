<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreProductRequest extends BaseProductRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('products.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
