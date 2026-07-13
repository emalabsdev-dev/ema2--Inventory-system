<?php

declare(strict_types=1);

namespace App\Actions\Client;

use App\Models\Client;
use App\Services\Client\ClientService;

class CreateClientAction
{
    public function __construct(
        private readonly ClientService $service,
    ) {}

    /** @param array<string, mixed> $validated */
    public function execute(array $validated): Client
    {
        return $this->service->createClient($validated);
    }
}
