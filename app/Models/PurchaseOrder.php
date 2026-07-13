<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\PaymentStatusEnum;
use App\Enums\PurchaseStatusEnum;
use Database\Factories\PurchaseOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property Supplier $supplier
 * @property Warehouse|null $warehouse
 */
class PurchaseOrder extends Model
{
    /** @use HasFactory<PurchaseOrderFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'supplier_id',
        'warehouse_id',
        'order_date',
        'expected_date',
        'currency',
        'payment_method',
        'payment_status',
        'status',
        'received_at',
        'inventory_processed_at',
        'notes',
        'subtotal',
        'tax_percentage',
        'tax_amount',
        'discount_percentage',
        'discount_amount',
        'shipping_cost',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'expected_date' => 'date',
            'payment_status' => PaymentStatusEnum::class,
            'status' => PurchaseStatusEnum::class,
            'received_at' => 'datetime',
            'inventory_processed_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'tax_percentage' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'discount_percentage' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /** @return BelongsTo<Supplier, $this> */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** @return BelongsTo<Warehouse, $this> */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /** @return HasMany<PurchaseOrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /** @return HasMany<InventoryMovement, $this> */
    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class, 'reference_id')->where('reference_type', self::class);
    }

    /** @return HasOne<AccountsPayable, $this> */
    public function accountsPayable(): HasOne
    {
        return $this->hasOne(AccountsPayable::class);
    }

    protected static function booted(): void
    {
        static::creating(function (PurchaseOrder $order): void {
            if (empty($order->order_number)) {
                $order->order_number = 'PO-'.now()->format('Y').'-'.str_pad(
                    (string) (static::whereYear('created_at', now()->year)->count() + 1),
                    4,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }
}
