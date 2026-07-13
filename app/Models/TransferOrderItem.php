<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\TransferOrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransferOrderItem extends Model
{
    /** @use HasFactory<TransferOrderItemFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = ['transfer_order_id', 'product_id', 'quantity'];

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    /** @return BelongsTo<TransferOrder, $this> */
    public function transferOrder(): BelongsTo
    {
        return $this->belongsTo(TransferOrder::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
