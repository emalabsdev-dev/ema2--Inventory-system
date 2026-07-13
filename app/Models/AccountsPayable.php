<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\FinancialAccountStatusEnum;
use Database\Factories\AccountsPayableFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountsPayable extends Model
{
    /** @use HasFactory<AccountsPayableFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $table = 'accounts_payable';

    protected $fillable = ['purchase_order_id', 'supplier_id', 'total_amount', 'paid_amount', 'pending_amount', 'issued_at', 'due_at', 'status'];

    protected function casts(): array
    {
        return ['total_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'pending_amount' => 'decimal:2', 'issued_at' => 'date', 'due_at' => 'date', 'status' => FinancialAccountStatusEnum::class];
    }

    /** @return BelongsTo<PurchaseOrder, $this> */
    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    /** @return BelongsTo<Supplier, $this> */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /** @return HasMany<AccountsPayablePayment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(AccountsPayablePayment::class);
    }
}
