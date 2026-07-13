<?php

declare(strict_types=1);

namespace App\Enums;

enum SaleStatusEnum: string
{
    case DRAFT = 'draft';
    case QUOTE = 'quote';
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case COMPLETED = 'completed';
    case INVOICED = 'invoiced';
    case PAID = 'paid';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
}
