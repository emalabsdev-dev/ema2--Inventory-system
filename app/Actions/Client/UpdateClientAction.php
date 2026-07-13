<?php

declare(strict_types=1);

namespace App\Actions\Client;

use App\Models\Client;
use App\Services\Client\ClientService;

class UpdateClientAction
{
    public function __construct(
        private readonly ClientService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(Client $client, array $validated): Client
    {
        return $this->service->updateClient($client, $validated);
    }
}
