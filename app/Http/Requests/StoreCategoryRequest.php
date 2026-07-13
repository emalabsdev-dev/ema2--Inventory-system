<?php

declare(strict_types=1);

namespace App\Http\Requests;

class StoreCategoryRequest extends BaseCategoryRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('categories.create') ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
