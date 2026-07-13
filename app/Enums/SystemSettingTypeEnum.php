<?php

declare(strict_types=1);

namespace App\Enums;

enum SystemSettingTypeEnum: string
{
    case STRING = 'string';
    case INTEGER = 'integer';
    case DECIMAL = 'decimal';
    case BOOLEAN = 'boolean';
    case JSON = 'json';
    case DATE = 'date';
    case TIME = 'time';
    case EMAIL = 'email';
    case URL = 'url';
}
