<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\CustomerReturnItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerReturnItem extends Model
{
    /** @use HasFactory<CustomerReturnItemFactory> */
    use HasFactory;

    use HasUuid;

    protected $fillable = ['customer_return_id', 'sale_item_id', 'product_id', 'quantity', 'reason'];

    protected function casts(): array
    {
        return ['quantity' => 'integer'];
    }

    /** @return BelongsTo<CustomerReturn, $this> */
    public function customerReturn(): BelongsTo
    {
        return $this->belongsTo(CustomerReturn::class);
    }

    /** @return BelongsTo<SaleItem, $this> */
    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
