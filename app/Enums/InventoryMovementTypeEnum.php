<?php

declare(strict_types=1);

namespace App\Enums;

enum InventoryMovementTypeEnum: string
{
    case MANUAL_ENTRY = 'manual_entry';
    case MANUAL_EXIT = 'manual_exit';
    case ADJUSTMENT = 'adjustment';
    case INITIAL_STOCK = 'initial_stock';
    case PURCHASE = 'purchase';
    case SALE = 'sale';
    case TRANSFER_IN = 'transfer_in';
    case TRANSFER_OUT = 'transfer_out';
    case RETURN_CUSTOMER = 'return_customer';
    case RETURN_SUPPLIER = 'return_supplier';
}
