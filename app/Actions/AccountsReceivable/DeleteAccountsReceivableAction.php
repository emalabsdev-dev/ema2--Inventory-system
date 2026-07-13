<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Models\AccountsReceivable;
use App\Services\AccountsReceivable\AccountsReceivableService;

class DeleteAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    public function execute(AccountsReceivable $accountsReceivable): void
    {
        $this->service->deleteAccount($accountsReceivable);
    }
}
