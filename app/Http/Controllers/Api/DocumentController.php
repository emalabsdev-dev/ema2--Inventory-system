<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentAttachmentRequest;
use App\Http\Resources\DocumentAttachmentResource;
use App\Models\DocumentAttachment;
use App\Services\Document\DocumentService;
use App\Services\Document\DocumentTimelineService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService,
        private readonly DocumentTimelineService $timelineService,
    ) {}

    public function attachments(string $documentType, string $documentId): JsonResponse
    {
        $document = $this->documentService->resolveDocument($documentType, $documentId);
        $this->authorize('view', $this->documentService->authorizationSubject($document));

        return response()->json([
            'attachments' => DocumentAttachmentResource::collection($this->documentService->listAttachments($document)),
        ]);
    }

    public function storeAttachment(StoreDocumentAttachmentRequest $request, string $documentType, string $documentId): JsonResponse
    {
        $document = $this->documentService->resolveDocument($documentType, $documentId);
        $this->authorize($this->documentService->manageAbility($document), $this->documentService->authorizationSubject($document));

        $validated = $request->validated();
        $file = $request->file('file');

        if (! $file instanceof UploadedFile) {
            throw ValidationException::withMessages(['file' => ['Archivo inválido.']]);
        }

        $attachment = $this->documentService->storeAttachment(
            $document,
            $file,
            is_string($validated['notes'] ?? null) ? $validated['notes'] : null,
            (string) $request->user()?->id,
        );

        return response()->json([
            'attachment' => new DocumentAttachmentResource($attachment),
        ], 201);
    }

    public function deleteAttachment(DocumentAttachment $attachment): JsonResponse
    {
        $document = $attachment->attachable;

        if (! $document instanceof Model) {
            throw ValidationException::withMessages(['attachment' => ['El documento adjunto no tiene entidad asociada.']]);
        }

        $this->authorize($this->documentService->manageAbility($document), $this->documentService->attachmentSubject($attachment));

        $this->documentService->deleteAttachment($attachment);

        return response()->json(['message' => 'Adjunto eliminado.']);
    }

    public function download(DocumentAttachment $attachment): StreamedResponse
    {
        $this->authorize('view', $this->documentService->attachmentSubject($attachment));

        return Storage::disk($attachment->disk)->download($attachment->path, $attachment->original_name);
    }

    public function preview(DocumentAttachment $attachment): StreamedResponse
    {
        $this->authorize('view', $this->documentService->attachmentSubject($attachment));

        return Storage::disk($attachment->disk)->response($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="'.$attachment->original_name.'"',
        ]);
    }

    public function timeline(string $documentType, string $documentId): JsonResponse
    {
        $document = $this->documentService->resolveDocument($documentType, $documentId);
        $this->authorize('view', $this->documentService->authorizationSubject($document));

        return response()->json([
            'timeline' => $this->timelineService->timeline($document),
        ]);
    }
}
