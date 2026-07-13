<?php

declare(strict_types=1);

namespace App\Enums;

enum NotificationCategoryEnum: string
{
    case Purchase = 'purchase';
    case Sale = 'sale';
    case Inventory = 'inventory';
    case Warehouse = 'warehouse';
    case Transfer = 'transfer';
    case StockCount = 'stock_count';
    case Return = 'return';
    case Payable = 'payable';
    case Receivable = 'receivable';
    case Audit = 'audit';
    case Finance = 'finance';
    case System = 'system';
    case Security = 'security';
    case User = 'user';
}
