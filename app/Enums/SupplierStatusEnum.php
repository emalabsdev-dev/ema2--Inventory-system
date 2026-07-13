<?php

declare(strict_types=1);

namespace App\Enums;

enum SupplierStatusEnum: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case BLOCKED = 'blocked';
}
