<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\ProductStatusEnum;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'sku', 'barcode', 'name', 'description', 'image_path', 'brand', 'category_id', 'unit',
        // Legacy stock column kept until the full system migrates to warehouse-based stock.
        'cost', 'price', 'tax_rate', 'stock_min', 'stock_max', 'current_stock', 'status',
        'stock_reserved', 'stock_committed', 'variants', 'history',
    ];

    protected function casts(): array
    {
        return [
            'cost' => 'decimal:2',
            'price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'stock_min' => 'integer',
            'stock_max' => 'integer',
            'current_stock' => 'integer',
            'stock_reserved' => 'integer',
            'stock_committed' => 'integer',
            'status' => ProductStatusEnum::class,
            'variants' => 'array',
            'history' => 'array',
        ];
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<WarehouseProduct, $this> */
    public function warehouseProducts(): HasMany
    {
        return $this->hasMany(WarehouseProduct::class);
    }

    public function totalWarehouseStock(): int
    {
        return (int) $this->warehouseProducts()->sum('quantity');
    }
}
