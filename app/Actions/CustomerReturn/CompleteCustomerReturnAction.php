<?php

declare(strict_types=1);

namespace App\Actions\CustomerReturn;

use App\Models\CustomerReturn;
use App\Services\CustomerReturn\CustomerReturnService;

class CompleteCustomerReturnAction
{
    public function __construct(
        private readonly CustomerReturnService $customerReturnService,
    ) {}

    public function execute(string $id, string $userId): CustomerReturn
    {
        return $this->customerReturnService->completeReturn($id, $userId);
    }
}
