<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\AccountsPayablePaymentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountsPayablePayment extends Model
{
    /** @use HasFactory<AccountsPayablePaymentFactory> */
    use HasFactory;

    use HasUuid;

    protected $fillable = ['accounts_payable_id', 'amount', 'paid_at', 'created_by', 'payment_method', 'reference', 'notes'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'date'];
    }

    /** @return BelongsTo<AccountsPayable, $this> */
    public function account(): BelongsTo
    {
        return $this->belongsTo(AccountsPayable::class, 'accounts_payable_id');
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
