<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SupplierStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseSupplierRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'company_name' => [$required, 'string', 'max:255'],
            'contact_name' => [$required, 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255', Rule::unique('suppliers')->ignore($this->route('supplier'))],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'tax_id' => ['sometimes', 'nullable', 'string', 'max:30'],
            'address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'city' => ['sometimes', 'nullable', 'string', 'max:255'],
            'country' => ['sometimes', 'nullable', 'string', 'max:100'],
            'website' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status' => [$required, Rule::enum(SupplierStatusEnum::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }

    abstract protected function isStore(): bool;
}
