<?php

declare(strict_types=1);

namespace App\Actions\Transfer;

use App\Models\TransferOrder;
use App\Services\Transfer\TransferService;

class RestoreTransferAction
{
    public function __construct(
        private readonly TransferService $transferService,
    ) {}

    public function execute(string $id): TransferOrder
    {
        return $this->transferService->restoreTransfer($id);
    }
}
