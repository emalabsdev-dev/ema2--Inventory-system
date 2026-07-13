<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\ProductStatusEnum;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseProductRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';
        $product = $this->route('product');
        $productId = $product instanceof Product ? $product->id : null;

        return [
            'sku' => [$required, 'string', 'max:80', Rule::unique('products', 'sku')->ignore($productId)],
            'barcode' => ['sometimes', 'nullable', 'string', 'max:120', Rule::unique('products', 'barcode')->ignore($productId)],
            'name' => [$required, 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'image_path' => ['sometimes', 'nullable', 'string', 'max:500'],
            'brand' => ['sometimes', 'nullable', 'string', 'max:120'],
            'category_id' => ['sometimes', 'nullable', 'string', 'exists:categories,id'],
            'unit' => ['sometimes', 'string', 'max:30'],
            'cost' => ['sometimes', 'numeric', 'min:0'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'tax_rate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'stock_min' => ['sometimes', 'integer', 'min:0'],
            'stock_max' => ['sometimes', 'integer', 'min:0'],
            'current_stock' => ['sometimes', 'integer', 'min:0'],
            'status' => ['sometimes', Rule::enum(ProductStatusEnum::class)],
            'variants' => ['sometimes', 'nullable', 'array'],
        ];
    }

    abstract protected function isStore(): bool;
}
