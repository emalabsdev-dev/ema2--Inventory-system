<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\InventoryMovementTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseInventoryMovementRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'warehouse_id' => ['required', 'string', 'exists:warehouses,id'],
            'product_id' => ['required', 'string', 'exists:products,id'],
            'movement_type' => ['required', Rule::enum(InventoryMovementTypeEnum::class)],
            'quantity' => ['required', 'integer', 'not_in:0'],
            'reference_type' => ['sometimes', 'nullable', 'string', 'max:120'],
            'reference_id' => ['sometimes', 'nullable', 'uuid'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }

    abstract protected function isStore(): bool;
}
