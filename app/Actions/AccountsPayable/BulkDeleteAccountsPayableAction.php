<?php

declare(strict_types=1);

namespace App\Actions\AccountsPayable;

use App\Services\AccountsPayable\AccountsPayableService;

class BulkDeleteAccountsPayableAction
{
    public function __construct(
        private readonly AccountsPayableService $service,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->service->bulkDeleteAccounts($ids);
    }
}
