<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ClientStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseClientRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'string', 'max:255'],
            'last_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'email' => [$required, 'email', 'max:255', Rule::unique('clients')->ignore($this->route('client'))],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'document_type' => ['sometimes', 'nullable', 'string', 'max:10', Rule::in(['DNI', 'RUC', 'CE', 'Pasaporte', 'Otro'])],
            'document_number' => ['sometimes', 'nullable', 'string', 'max:30'],
            'company' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address' => ['sometimes', 'nullable', 'string', 'max:500'],
            'city' => ['sometimes', 'nullable', 'string', 'max:255'],
            'state' => ['sometimes', 'nullable', 'string', 'max:255'],
            'postal_code' => ['sometimes', 'nullable', 'string', 'max:20'],
            'country' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => [$required, Rule::enum(ClientStatusEnum::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }

    abstract protected function isStore(): bool;
}
