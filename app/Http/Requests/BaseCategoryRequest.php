<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\CategoryStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseCategoryRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'icon' => ['sometimes', 'nullable', 'string', 'max:50'],
            'status' => [$required, Rule::enum(CategoryStatusEnum::class)],
            'responsible' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    abstract protected function isStore(): bool;
}
