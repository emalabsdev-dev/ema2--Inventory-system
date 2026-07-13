<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SystemSetting */
class SystemSettingResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $group = $this->group;
        $type = $this->type;

        return [
            'id' => $this->id,
            'group' => is_string($group) ? $group : $group->value,
            'key' => $this->key,
            'value' => $this->typedValue(),
            'type' => is_string($type) ? $type : $type->value,
            'description' => $this->description,
            'is_public' => (bool) $this->is_public,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'creator' => new UserResource($this->whenLoaded('creator')),
            'updater' => new UserResource($this->whenLoaded('updater')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
