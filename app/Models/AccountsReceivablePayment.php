<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\AccountsReceivablePaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountsReceivablePayment extends Model
{
    /** @use HasFactory<AccountsReceivablePaymentFactory> */
    use HasFactory;

    use HasUuid;

    protected $fillable = ['accounts_receivable_id', 'amount', 'paid_at', 'created_by', 'payment_method', 'reference', 'notes'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'date'];
    }

    /** @return BelongsTo<AccountsReceivable, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(AccountsReceivable::class, 'accounts_receivable_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
