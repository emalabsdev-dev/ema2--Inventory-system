<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Services\NotificationService;

class MarkAllNotificationsReadAction
{
    public function __construct(
        private readonly NotificationService $service,
    ) {}

    public function execute(): int
    {
        return $this->service->markAllAsRead();
    }
}
