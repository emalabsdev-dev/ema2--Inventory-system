<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Models\Notification;
use App\Services\NotificationService;

class MarkNotificationReadAction
{
    public function __construct(
        private readonly NotificationService $service,
    ) {}

    public function execute(string $id): ?Notification
    {
        return $this->service->markAsRead($id);
    }
}
