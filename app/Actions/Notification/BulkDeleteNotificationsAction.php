<?php

declare(strict_types=1);

namespace App\Actions\Notification;

use App\Services\NotificationService;

class BulkDeleteNotificationsAction
{
    public function __construct(
        private readonly NotificationService $service,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): int
    {
        return $this->service->bulkDelete($ids);
    }
}
