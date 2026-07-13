<?php

declare(strict_types=1);

namespace App\Actions\AccountsPayable;

use App\Models\AccountsPayable;
use App\Services\AccountsPayable\AccountsPayableService;

class RestoreAccountsPayableAction
{
    public function __construct(
        private readonly AccountsPayableService $service,
    ) {}

    public function execute(string $id): AccountsPayable
    {
        return $this->service->restoreAccount($id);
    }
}
