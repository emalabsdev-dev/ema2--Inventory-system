<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ReturnStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseSupplierReturnRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'purchase_order_id' => [$required, 'string', 'exists:purchase_orders,id'],
            'warehouse_id' => [$required, 'string', 'exists:warehouses,id'],
            'status' => ['sometimes', Rule::enum(ReturnStatusEnum::class)],
            'reason' => ['sometimes', 'nullable', 'string', 'max:255'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'items' => [$required, 'array', 'min:1'],
            'items.*.purchase_order_item_id' => [$required, 'string', 'exists:purchase_order_items,id', 'distinct'],
            'items.*.product_id' => [$required, 'string', 'exists:products,id', 'distinct'],
            'items.*.quantity' => [$required, 'integer', 'min:1'],
            'items.*.reason' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    abstract protected function isStore(): bool;
}
