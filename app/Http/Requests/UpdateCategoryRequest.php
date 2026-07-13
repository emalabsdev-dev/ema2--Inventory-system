<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateCategoryRequest extends BaseCategoryRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('categories.edit') ?? false;
    }

    protected function isStore(): bool
    {
        return false;
    }
}
