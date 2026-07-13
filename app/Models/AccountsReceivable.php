<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\FinancialAccountStatusEnum;
use Database\Factories\AccountsReceivableFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountsReceivable extends Model
{
    /** @use HasFactory<AccountsReceivableFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $table = 'accounts_receivable';

    protected $fillable = ['sale_id', 'client_id', 'total_amount', 'paid_amount', 'pending_amount', 'issued_at', 'due_at', 'status'];

    protected function casts(): array
    {
        return ['total_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'pending_amount' => 'decimal:2', 'issued_at' => 'date', 'due_at' => 'date', 'status' => FinancialAccountStatusEnum::class];
    }

    /** @return BelongsTo<Sale, $this> */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /** @return BelongsTo<Client, $this> */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** @return HasMany<AccountsReceivablePayment, $this> */
    public function payments(): HasMany
    {
        return $this->hasMany(AccountsReceivablePayment::class);
    }
}
