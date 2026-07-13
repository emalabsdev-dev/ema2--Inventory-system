<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\StockCountItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockCountItem extends Model
{
    /** @use HasFactory<StockCountItemFactory> */
    use HasFactory;

    use HasUuid;

    protected $fillable = [
        'stock_count_id',
        'warehouse_product_id',
        'product_id',
        'expected_quantity',
        'counted_quantity',
        'difference',
        'adjustment_processed_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_quantity' => 'integer',
            'counted_quantity' => 'integer',
            'difference' => 'integer',
            'adjustment_processed_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<StockCount, $this> */
    public function stockCount(): BelongsTo
    {
        return $this->belongsTo(StockCount::class);
    }

    /** @return BelongsTo<WarehouseProduct, $this> */
    public function warehouseProduct(): BelongsTo
    {
        return $this->belongsTo(WarehouseProduct::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
