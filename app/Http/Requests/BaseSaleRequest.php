<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentStatusEnum;
use App\Enums\SaleStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseSaleRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'client_id' => ['sometimes', 'nullable', 'string', 'exists:clients,id'],
            'warehouse_id' => ['sometimes', 'nullable', 'string', 'exists:warehouses,id', Rule::requiredIf(in_array($this->input('status'), ['pending', 'approved', 'completed'], true))],
            'sale_date' => [$required, 'date'],
            'due_date' => ['sometimes', 'nullable', 'date', 'after_or_equal:sale_date'],
            'currency' => ['sometimes', 'string', 'max:3'],
            'payment_method' => ['sometimes', 'string', 'max:40'],
            'payment_status' => ['sometimes', Rule::enum(PaymentStatusEnum::class)],
            'status' => ['sometimes', Rule::enum(SaleStatusEnum::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'tax_percentage' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'discount_percentage' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'items' => [$required, 'array', 'min:1'],
            'items.*.product_id' => ['sometimes', 'nullable', 'string', 'exists:products,id', Rule::requiredIf(in_array($this->input('status'), ['pending', 'approved', 'completed'], true))],
            'items.*.product_name' => [$required, 'string', 'max:255'],
            'items.*.sku' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.quantity' => [$required, 'integer', 'min:1'],
            'items.*.unit_price' => [$required, 'numeric', 'min:0'],
        ];
    }

    abstract protected function isStore(): bool;
}
