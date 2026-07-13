<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseWarehouseProductRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'warehouse_id' => [$required, 'string', Rule::exists('warehouses', 'id')],
            'product_id' => [
                $required,
                'string',
                Rule::exists('products', 'id'),
                Rule::unique('warehouse_products')
                    ->where('warehouse_id', $this->string('warehouse_id')->toString())
                    ->ignore($this->route('warehouseProduct')),
            ],
            'quantity' => [$required, 'integer', 'min:0'],
            'reserved_quantity' => ['sometimes', 'integer', 'min:0', 'lte:quantity'],
            'minimum_stock' => ['sometimes', 'integer', 'min:0'],
            'maximum_stock' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.unique' => 'Este producto ya existe dentro del almacén seleccionado.',
            'reserved_quantity.lte' => 'La cantidad reservada no puede ser mayor que la cantidad total.',
        ];
    }

    abstract protected function isStore(): bool;
}
