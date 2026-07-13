<?php

declare(strict_types=1);

namespace App\Enums;

enum ReturnStatusEnum: string
{
    case DRAFT = 'draft';
    case APPROVED = 'approved';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
