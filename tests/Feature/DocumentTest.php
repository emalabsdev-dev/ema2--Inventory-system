<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\DocumentAttachment;
use App\Models\Notification;
use App\Models\PurchaseOrder;
use App\Models\Warehouse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    private PurchaseOrder $purchaseOrder;

    protected function setUp(): void
    {
        parent::setUp();

        $this->authenticate();

        $this->purchaseOrder = PurchaseOrder::factory()->create([
            'supplier_id' => $this->createSupplier()->id,
            'warehouse_id' => Warehouse::factory()->create(['status' => 'active'])->id,
            'status' => 'draft',
        ]);
    }

    public function test_document_attachment_can_be_uploaded_listed_previewed_downloaded_and_deleted(): void
    {
        Storage::fake('local');

        $upload = $this->postJson("/api/documents/purchase/{$this->purchaseOrder->id}/attachments", [
            'file' => UploadedFile::fake()->create('invoice.pdf', 64, 'application/pdf'),
            'notes' => 'Factura de proveedor',
        ]);

        $upload->assertCreated()
            ->assertJsonPath('attachment.original_name', 'invoice.pdf')
            ->assertJsonPath('attachment.notes', 'Factura de proveedor');

        $attachmentId = (string) $upload->json('attachment.id');
        $attachment = DocumentAttachment::findOrFail($attachmentId);

        Storage::disk('local')->assertExists($attachment->path);

        $this->getJson("/api/documents/purchase/{$this->purchaseOrder->id}/attachments")
            ->assertOk()
            ->assertJsonCount(1, 'attachments')
            ->assertJsonPath('attachments.0.id', $attachmentId);

        $this->get("/api/document-attachments/{$attachmentId}/preview")
            ->assertOk()
            ->assertHeader('content-disposition', 'inline; filename="invoice.pdf"');

        $this->get("/api/document-attachments/{$attachmentId}/download")
            ->assertOk();

        $this->deleteJson("/api/document-attachments/{$attachmentId}")
            ->assertOk()
            ->assertJsonPath('message', 'Adjunto eliminado.');

        $this->assertDatabaseMissing('document_attachments', ['id' => $attachmentId]);
        Storage::disk('local')->assertMissing($attachment->path);
    }

    public function test_document_attachment_validates_file_type_and_document_type(): void
    {
        Storage::fake('local');

        $this->postJson("/api/documents/purchase/{$this->purchaseOrder->id}/attachments", [
            'file' => UploadedFile::fake()->create('script.exe', 4, 'application/octet-stream'),
        ])->assertUnprocessable()->assertJsonValidationErrors(['file']);

        $this->getJson("/api/documents/unknown/{$this->purchaseOrder->id}/attachments")
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['document_type']);
    }

    public function test_document_timeline_combines_audit_notifications_and_attachments(): void
    {
        Storage::fake('local');

        AuditLog::factory()->create([
            'user_id' => auth()->id(),
            'model_type' => PurchaseOrder::class,
            'model_id' => $this->purchaseOrder->id,
            'event' => 'purchase.created',
            'module' => 'purchases',
            'action' => 'created',
            'description' => 'Compra creada',
        ]);

        Notification::factory()->create([
            'user_id' => auth()->id(),
            'title' => 'Compra pendiente',
            'action_url' => "/purchases/{$this->purchaseOrder->id}",
        ]);

        $this->postJson("/api/documents/purchase/{$this->purchaseOrder->id}/attachments", [
            'file' => UploadedFile::fake()->create('evidence.pdf', 32, 'application/pdf'),
        ])->assertCreated();

        $response = $this->getJson("/api/documents/purchase/{$this->purchaseOrder->id}/timeline")
            ->assertOk()
            ->assertJsonStructure(['timeline' => [['type', 'title', 'description', 'occurred_at', 'user', 'metadata']]]);

        $types = collect($response->json('timeline'))->pluck('type')->all();

        $this->assertContains('audit', $types);
        $this->assertContains('notification', $types);
        $this->assertContains('attachment', $types);
    }
}
