<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\FinancialAccountStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAccountsPayableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('accounts-payable.create') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['purchase_order_id' => ['required', 'string', 'exists:purchase_orders,id'], 'due_at' => ['sometimes', 'nullable', 'date'], 'status' => ['sometimes', Rule::enum(FinancialAccountStatusEnum::class)]];
    }
}
