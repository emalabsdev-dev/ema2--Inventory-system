<?php

declare(strict_types=1);

namespace App\Services\Document;

use App\Models\AccountsPayable;
use App\Models\AccountsPayablePayment;
use App\Models\AccountsReceivable;
use App\Models\AccountsReceivablePayment;
use App\Models\CustomerReturn;
use App\Models\DocumentAttachment;
use App\Models\PurchaseOrder;
use App\Models\Sale;
use App\Models\StockCount;
use App\Models\SupplierReturn;
use App\Models\TransferOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DocumentService
{
    /** @var array<string, class-string<Model>> */
    private const array DOCUMENT_TYPES = [
        'purchase' => PurchaseOrder::class,
        'sale' => Sale::class,
        'transfer' => TransferOrder::class,
        'stock-count' => StockCount::class,
        'customer-return' => CustomerReturn::class,
        'supplier-return' => SupplierReturn::class,
        'accounts-payable' => AccountsPayable::class,
        'accounts-receivable' => AccountsReceivable::class,
        'payment' => AccountsPayablePayment::class,
        'collection' => AccountsReceivablePayment::class,
    ];

    /** @return array<int, DocumentAttachment> */
    public function listAttachments(Model $document): array
    {
        return DocumentAttachment::with('user')
            ->where('attachable_type', $document::class)
            ->where('attachable_id', $this->modelKey($document))
            ->latest()
            ->get()
            ->all();
    }

    public function storeAttachment(Model $document, UploadedFile $file, ?string $notes, ?string $userId): DocumentAttachment
    {
        $extension = strtolower((string) $file->getClientOriginalExtension());
        $path = $file->storeAs(
            'document-attachments/'.$this->directoryName($document).'/'.$this->modelKey($document),
            Str::uuid()->toString().'.'.$extension,
        );

        if (! is_string($path)) {
            throw ValidationException::withMessages(['file' => ['No se pudo almacenar el archivo.']]);
        }

        return DocumentAttachment::create([
            'attachable_type' => $document::class,
            'attachable_id' => $this->modelKey($document),
            'disk' => 'local',
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize() ?: 0,
            'notes' => $notes,
            'uploaded_by' => $userId,
        ])->load('user');
    }

    public function deleteAttachment(DocumentAttachment $attachment): void
    {
        if (Storage::disk($attachment->disk)->exists($attachment->path)) {
            Storage::disk($attachment->disk)->delete($attachment->path);
        }

        $attachment->delete();
    }

    public function resolveDocument(string $documentType, string $documentId): Model
    {
        $class = self::DOCUMENT_TYPES[$documentType] ?? null;

        if ($class === null) {
            throw ValidationException::withMessages(['document_type' => ['Tipo documental no soportado.']]);
        }

        return $class::query()->findOrFail($documentId);
    }

    public function authorizationSubject(Model $document): Model
    {
        if ($document instanceof AccountsPayablePayment) {
            return $document->account()->firstOrFail();
        }

        if ($document instanceof AccountsReceivablePayment) {
            return $document->account()->firstOrFail();
        }

        return $document;
    }

    public function manageAbility(Model $document): string
    {
        return $document instanceof AccountsPayablePayment || $document instanceof AccountsReceivablePayment ? 'pay' : 'update';
    }

    public function attachmentSubject(DocumentAttachment $attachment): Model
    {
        $subject = $attachment->attachable;

        if (! $subject instanceof Model) {
            throw ValidationException::withMessages(['attachment' => ['El documento adjunto no tiene entidad asociada.']]);
        }

        return $this->authorizationSubject($subject);
    }

    private function directoryName(Model $document): string
    {
        return Str::of(class_basename($document))->kebab()->toString();
    }

    private function modelKey(Model $document): string
    {
        $key = $document->getKey();

        if (is_string($key) || is_int($key)) {
            return (string) $key;
        }

        throw ValidationException::withMessages(['document_id' => ['Documento inválido.']]);
    }
}
