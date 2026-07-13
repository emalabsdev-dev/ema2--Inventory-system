<?php

declare(strict_types=1);

namespace App\Enums;

enum CategoryStatusEnum: string
{
    case ACTIVE = 'active';
    case LOW_STOCK = 'low_stock';
    case INACTIVE = 'inactive';
}
