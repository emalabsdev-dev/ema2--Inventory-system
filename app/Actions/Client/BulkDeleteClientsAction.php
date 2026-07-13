<?php

declare(strict_types=1);

namespace App\Actions\Client;

use App\Services\Client\ClientService;

class BulkDeleteClientsAction
{
    public function __construct(
        private readonly ClientService $service,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): int
    {
        return $this->service->bulkDeleteClients($ids);
    }
}
