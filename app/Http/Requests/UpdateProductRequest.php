<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateProductRequest extends BaseProductRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('products.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
