<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use Database\Factories\NotificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** @property NotificationLevelEnum $level */
/** @property NotificationCategoryEnum $category */
class Notification extends Model
{
    /** @use HasFactory<NotificationFactory> */
    use HasFactory;

    use HasUuid;
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'category',
        'level',
        'title',
        'message',
        'data',
        'icon',
        'action_url',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_read' => 'boolean',
            'level' => NotificationLevelEnum::class,
            'category' => NotificationCategoryEnum::class,
            'read_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
