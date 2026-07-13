<?php

declare(strict_types=1);

namespace App\Enums;

enum PurchaseStatusEnum: string
{
    case DRAFT = 'draft';
    case APPROVED = 'approved';
    case ORDERED = 'ordered';
    case SENT = 'sent';
    case PARTIAL_RECEIVED = 'partial_received';
    case RECEIVED = 'received';
    case CANCELLED = 'cancelled';
}
