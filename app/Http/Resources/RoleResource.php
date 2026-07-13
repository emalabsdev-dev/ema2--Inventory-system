<?php

namespace App\Http\Resources;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Role */
class RoleResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'guard_name' => $this->guard_name,
            'description' => $this->when(
                $this->relationLoaded('metadata') && $this->metadata !== null,
                fn () => $this->metadata?->description
            ),
            'is_system' => $this->when(
                $this->relationLoaded('metadata') && $this->metadata !== null,
                fn () => $this->metadata?->is_system,
                fn () => false
            ),
            'permissions' => PermissionResource::collection($this->whenLoaded('permissions')),
            'users_count' => $this->whenCounted('users'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
