<?php

declare(strict_types=1);

namespace App\Actions\Client;

use App\Models\Client;
use App\Services\Client\ClientService;

class DeleteClientAction
{
    public function __construct(
        private readonly ClientService $service,
    ) {}

    public function execute(Client $client): void
    {
        $this->service->deleteClient($client);
    }
}
