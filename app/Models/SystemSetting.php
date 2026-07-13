<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\SystemSettingGroupEnum;
use App\Enums\SystemSettingTypeEnum;
use Database\Factories\SystemSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SystemSetting extends Model
{
    /** @use HasFactory<SystemSettingFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'description',
        'is_public',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'group' => SystemSettingGroupEnum::class,
            'type' => SystemSettingTypeEnum::class,
            'value' => 'array',
            'is_public' => 'boolean',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return BelongsTo<User, $this> */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function typedValue(): mixed
    {
        $value = $this->value;

        return is_array($value) && array_key_exists('value', $value) ? $value['value'] : null;
    }
}
