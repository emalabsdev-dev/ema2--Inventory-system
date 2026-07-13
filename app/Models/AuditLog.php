<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Traits\HasUuid;
use Database\Factories\AuditLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    /** @use HasFactory<AuditLogFactory> */
    use HasFactory;

    use HasUuid;

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'event', 'module', 'model_type', 'model_id', 'action', 'old_values', 'new_values',
        'ip_address', 'user_agent', 'url', 'method', 'description',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function save(array $options = []): bool
    {
        if ($this->exists) {
            throw new \RuntimeException('Audit logs are immutable.');
        }

        return parent::save($options);
    }

    public function delete(): ?bool
    {
        throw new \RuntimeException('Audit logs cannot be deleted.');
    }
}
