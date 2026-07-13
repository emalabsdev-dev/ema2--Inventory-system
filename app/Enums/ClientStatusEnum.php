<?php

declare(strict_types=1);

namespace App\Enums;

enum ClientStatusEnum: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case VIP = 'vip';
    case PENDING = 'pending';
}
