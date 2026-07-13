<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\TransferStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseTransferOrderRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'origin_warehouse_id' => [$required, 'string', 'exists:warehouses,id', 'different:destination_warehouse_id'],
            'destination_warehouse_id' => [$required, 'string', 'exists:warehouses,id', 'different:origin_warehouse_id'],
            'approved_by' => ['sometimes', 'nullable', 'string', 'exists:users,id'],
            'status' => ['sometimes', Rule::enum(TransferStatusEnum::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'items' => [$required, 'array', 'min:1'],
            'items.*.product_id' => [$required, 'string', 'exists:products,id', 'distinct'],
            'items.*.quantity' => [$required, 'integer', 'min:1'],
        ];
    }

    abstract protected function isStore(): bool;
}
