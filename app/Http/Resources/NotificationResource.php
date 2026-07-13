<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Notification;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Notification */
class NotificationResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'type' => $this->type,
            'category' => $this->categoryValue(),
            'level' => $this->levelValue(),
            'title' => $this->title,
            'message' => $this->message,
            'data' => $this->data,
            'icon' => $this->icon,
            'action_url' => $this->action_url,
            'is_read' => $this->is_read,
            'read_at' => $this->readAtValue(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }

    private function categoryValue(): string
    {
        return is_string($this->category) ? $this->category : $this->category->value;
    }

    private function levelValue(): string
    {
        return is_string($this->level) ? $this->level : $this->level->value;
    }

    private function readAtValue(): ?string
    {
        if (is_string($this->read_at)) {
            return $this->read_at;
        }

        return $this->read_at instanceof CarbonInterface ? $this->read_at->toISOString() : null;
    }
}
