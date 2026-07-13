<?php

declare(strict_types=1);

namespace App\Enums;

enum SystemSettingGroupEnum: string
{
    case COMPANY = 'company';
    case INVENTORY = 'inventory';
    case PURCHASES = 'purchases';
    case SALES = 'sales';
    case TRANSFERS = 'transfers';
    case NOTIFICATIONS = 'notifications';
    case DASHBOARD = 'dashboard';
    case REPORTS = 'reports';
    case AUDIT = 'audit';
    case SYSTEM = 'system';
}
