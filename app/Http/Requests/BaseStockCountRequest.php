<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\StockCountStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseStockCountRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'warehouse_id' => [$required, 'string', 'exists:warehouses,id'],
            'approved_by' => ['sometimes', 'nullable', 'string', 'exists:users,id'],
            'status' => ['sometimes', Rule::enum(StockCountStatusEnum::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'items' => [$required, 'array', 'min:1'],
            'items.*.warehouse_product_id' => [$required, 'string', 'exists:warehouse_products,id', 'distinct'],
            'items.*.product_id' => [$required, 'string', 'exists:products,id', 'distinct'],
            'items.*.counted_quantity' => [$required, 'integer', 'min:0'],
        ];
    }

    abstract protected function isStore(): bool;
}
