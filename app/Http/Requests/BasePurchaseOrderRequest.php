<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\PaymentStatusEnum;
use App\Enums\PurchaseStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BasePurchaseOrderRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        $inventoryStatuses = ['partial_received', 'received'];

        return [
            'supplier_id' => [$required, 'string', 'exists:suppliers,id'],
            'warehouse_id' => ['sometimes', 'nullable', 'string', 'exists:warehouses,id', Rule::requiredIf(in_array($this->input('status'), $inventoryStatuses, true))],
            'order_date' => [$required, 'date'],
            'expected_date' => ['sometimes', 'nullable', 'date', 'after_or_equal:order_date'],
            'currency' => ['sometimes', 'string', 'max:3'],
            'payment_method' => ['sometimes', 'string', 'max:40'],
            'payment_status' => ['sometimes', Rule::enum(PaymentStatusEnum::class)],
            'status' => ['sometimes', Rule::enum(PurchaseStatusEnum::class)],
            'notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'tax_percentage' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'discount_percentage' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'shipping_cost' => ['sometimes', 'numeric', 'min:0'],

            'items' => [$required, 'array', 'min:1'],
            'items.*.product_id' => ['sometimes', 'nullable', 'string', 'exists:products,id', Rule::requiredIf(in_array($this->input('status'), $inventoryStatuses, true))],
            'items.*.product_name' => [$required, 'string', 'max:255'],
            'items.*.sku' => ['sometimes', 'nullable', 'string', 'max:100'],
            'items.*.quantity' => [$required, 'integer', 'min:1'],
            'items.*.unit_cost' => [$required, 'numeric', 'min:0'],
        ];
    }

    abstract protected function isStore(): bool;
}
