<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('notifications.create') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'uuid', 'exists:users,id'],
            'type' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', Rule::enum(NotificationCategoryEnum::class)],
            'level' => ['required', 'string', Rule::enum(NotificationLevelEnum::class)],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'data' => ['nullable', 'array'],
            'icon' => ['nullable', 'string', 'max:60'],
            'action_url' => ['nullable', 'string', 'max:500'],
        ];
    }
}
