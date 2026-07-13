<?php

declare(strict_types=1);

namespace App\Enums;

enum TransferStatusEnum: string
{
    case DRAFT = 'draft';
    case APPROVED = 'approved';
    case IN_TRANSIT = 'in_transit';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
