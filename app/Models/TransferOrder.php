<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\TransferStatusEnum;
use Database\Factories\TransferOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransferOrder extends Model
{
    /** @use HasFactory<TransferOrderFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'transfer_number',
        'origin_warehouse_id',
        'destination_warehouse_id',
        'requested_by',
        'approved_by',
        'status',
        'notes',
        'transferred_at',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TransferStatusEnum::class,
            'transferred_at' => 'datetime',
            'received_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Warehouse, $this> */
    public function originWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'origin_warehouse_id');
    }

    /** @return BelongsTo<Warehouse, $this> */
    public function destinationWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'destination_warehouse_id');
    }

    /** @return BelongsTo<User, $this> */
    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    /** @return BelongsTo<User, $this> */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /** @return HasMany<TransferOrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(TransferOrderItem::class);
    }

    protected static function booted(): void
    {
        static::creating(function (TransferOrder $transfer): void {
            if (empty($transfer->transfer_number)) {
                $transfer->transfer_number = 'TR-'.now()->format('Y').'-'.str_pad((string) (static::whereYear('created_at', now()->year)->count() + 1), 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
