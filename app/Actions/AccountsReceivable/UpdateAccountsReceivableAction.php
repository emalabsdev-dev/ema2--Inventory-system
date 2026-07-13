<?php

declare(strict_types=1);

namespace App\Actions\AccountsReceivable;

use App\Models\AccountsReceivable;
use App\Services\AccountsReceivable\AccountsReceivableService;

class UpdateAccountsReceivableAction
{
    public function __construct(
        private readonly AccountsReceivableService $service,
    ) {}

    /** @param array<string, mixed> $data */
    public function execute(AccountsReceivable $accountsReceivable, array $data): AccountsReceivable
    {
        return $this->service->updateAccount($accountsReceivable, $data);
    }
}
