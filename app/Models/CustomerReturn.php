<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\ReturnStatusEnum;
use Database\Factories\CustomerReturnFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomerReturn extends Model
{
    /** @use HasFactory<CustomerReturnFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = ['number', 'sale_id', 'warehouse_id', 'created_by', 'approved_by', 'status', 'reason', 'notes', 'completed_at'];

    protected function casts(): array
    {
        return ['status' => ReturnStatusEnum::class, 'completed_at' => 'datetime'];
    }

    /** @return BelongsTo<Sale, $this> */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /** @return BelongsTo<Warehouse, $this> */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return BelongsTo<User, $this> */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /** @return HasMany<CustomerReturnItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(CustomerReturnItem::class);
    }

    /** @return HasMany<InventoryMovement, $this> */
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class, 'reference_id')->where('reference_type', self::class);
    }

    public function loadAll(): self
    {
        return $this->load('items.product', 'items.saleItem.product', 'sale.client', 'warehouse', 'createdBy', 'approvedBy', 'inventoryMovements.product', 'inventoryMovements.warehouse', 'inventoryMovements.user');
    }

    protected static function booted(): void
    {
        static::creating(function (CustomerReturn $return): void {
            if (empty($return->number)) {
                $return->number = 'CR-'.now()->format('Y').'-'.str_pad((string) (static::whereYear('created_at', now()->year)->count() + 1), 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
