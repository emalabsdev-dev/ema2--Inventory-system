<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkDeleteNotificationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('notifications.delete') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'uuid', 'exists:notifications,id'],
        ];
    }
}
