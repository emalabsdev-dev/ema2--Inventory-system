<?php

declare(strict_types=1);

namespace App\Enums;

enum StockCountStatusEnum: string
{
    case DRAFT = 'draft';
    case COUNTING = 'counting';
    case COMPLETED = 'completed';
    case ADJUSTED = 'adjusted';
    case CANCELLED = 'cancelled';
}
