<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Services\AccountsReceivable\AccountsReceivableService;

class BulkDeleteAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    /** @param array<int, string> $ids */
    public function execute(array $ids): void
    {
        $this->service->bulkDeleteAccounts($ids);
    }
}
