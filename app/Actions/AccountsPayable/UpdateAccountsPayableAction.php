<?php

declare(strict_types=1);

namespace App\Actions\AccountsPayable;

use App\Models\AccountsPayable;
use App\Services\AccountsPayable\AccountsPayableService;

class UpdateAccountsPayableAction
{
    public function __construct(
        private readonly AccountsPayableService $service,
    ) {}

    /** @param array<string, mixed> $data */
    public function execute(AccountsPayable $accountsPayable, array $data): AccountsPayable
    {
        return $this->service->updateAccount($accountsPayable, $data);
    }
}
