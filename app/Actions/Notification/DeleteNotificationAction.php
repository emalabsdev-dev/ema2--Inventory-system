<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Models\Notification;
use App\Services\NotificationService;

class DeleteNotificationAction
{
    public function __construct(
        private readonly NotificationService $service,
    ) {}

    public function execute(Notification $notification): void
    {
        $this->service->deleteNotification($notification->id);
    }
}
