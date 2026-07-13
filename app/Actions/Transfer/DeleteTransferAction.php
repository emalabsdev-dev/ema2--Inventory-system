<?php

declare(strict_types=1);

namespace App\Actions\Transfer;

use App\Models\TransferOrder;
use App\Services\Transfer\TransferService;

class DeleteTransferAction
{
    public function __construct(
        private readonly TransferService $transferService,
    ) {}

    public function execute(TransferOrder $transfer): void
    {
        $this->transferService->deleteTransfer($transfer);
    }
}
