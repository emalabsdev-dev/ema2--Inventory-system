<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\ClientStatusEnum;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasUuid;

    protected $fillable = [
        'name',
        'last_name',
        'email',
        'phone',
        'document_type',
        'document_number',
        'company',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'status',
        'notes',
        'last_purchase_date',
        'total_spent',
    ];

    protected function casts(): array
    {
        return [
            'status' => ClientStatusEnum::class,
            'last_purchase_date' => 'datetime',
            'total_spent' => 'decimal:2',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->name.' '.($this->last_name ?? ''));
    }
}
