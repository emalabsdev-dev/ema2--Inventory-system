<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\CategoryStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasUuid;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'status',
        'responsible',
    ];

    protected function casts(): array
    {
        return [
            'status' => CategoryStatusEnum::class,
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Category $category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
