<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class CreateNotificationAction
{
    public function __construct(
        private readonly NotificationService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(array $validated): Notification
    {
        $type = is_string($validated['type'] ?? null) ? $validated['type'] : 'system.manual';
        $category = is_string($validated['category'] ?? null) ? $validated['category'] : 'system';
        $title = is_string($validated['title'] ?? null) ? $validated['title'] : '';
        $message = is_string($validated['message'] ?? null) ? $validated['message'] : null;
        $level = is_string($validated['level'] ?? null) ? $validated['level'] : 'info';
        $data = is_array($validated['data'] ?? null) ? $validated['data'] : null;
        /** @var array<string, mixed>|null $data */
        $icon = is_string($validated['icon'] ?? null) ? $validated['icon'] : null;
        $actionUrl = is_string($validated['action_url'] ?? null) ? $validated['action_url'] : null;
        $authId = Auth::id();
        $userId = is_string($validated['user_id'] ?? null) ? $validated['user_id'] : (is_string($authId) ? $authId : null);

        return $this->service->createNotification(
            type: $type,
            category: NotificationCategoryEnum::tryFrom($category) ?? NotificationCategoryEnum::System,
            title: $title,
            message: $message,
            level: NotificationLevelEnum::tryFrom($level) ?? NotificationLevelEnum::Info,
            data: $data,
            icon: $icon,
            actionUrl: $actionUrl,
            userId: $userId,
        );
    }
}
