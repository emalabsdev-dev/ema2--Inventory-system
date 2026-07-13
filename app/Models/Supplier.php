<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\SupplierStatusEnum;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasUuid;

    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'tax_id',
        'address',
        'city',
        'country',
        'website',
        'status',
        'notes',
        'total_orders',
        'total_spent',
        'last_order_date',
    ];

    protected function casts(): array
    {
        return [
            'status' => SupplierStatusEnum::class,
            'last_order_date' => 'datetime',
            'total_spent' => 'decimal:2',
            'total_orders' => 'integer',
        ];
    }
}
