<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFinancialPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['amount' => ['required', 'numeric', 'min:0.01'], 'paid_at' => ['required', 'date'], 'payment_method' => ['required', 'string', 'max:40'], 'reference' => ['sometimes', 'nullable', 'string', 'max:255'], 'notes' => ['sometimes', 'nullable', 'string', 'max:5000']];
    }
}
