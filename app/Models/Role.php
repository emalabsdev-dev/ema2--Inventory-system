<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\Permission\Models\Role as SpatieRole;

/** @property RoleMetadata|null $metadata */
class Role extends SpatieRole
{
    /** @return HasOne<RoleMetadata, $this> */
    public function metadata(): HasOne
    {
        return $this->hasOne(RoleMetadata::class, 'role_id');
    }

    /** @return MorphToMany<User, $this> */
    public function users(): MorphToMany
    {
        return $this->morphedByMany(
            User::class,
            'model',
            'model_has_roles',
            'role_id',
            'model_uuid'
        );
    }
}
