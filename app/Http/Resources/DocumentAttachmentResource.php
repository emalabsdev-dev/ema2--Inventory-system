<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\DocumentAttachment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin DocumentAttachment */
class DocumentAttachmentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'attachable_type' => $this->attachable_type,
            'attachable_id' => $this->attachable_id,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'notes' => $this->notes,
            'uploaded_by' => $this->uploaded_by,
            'user' => new UserResource($this->whenLoaded('user')),
            'download_url' => url("/api/document-attachments/{$this->id}/download"),
            'preview_url' => url("/api/document-attachments/{$this->id}/preview"),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
