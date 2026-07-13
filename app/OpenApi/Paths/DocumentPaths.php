<?php

declare(strict_types=1);

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

class DocumentPaths
{
    #[OA\Get(path: '/api/documents/{documentType}/{documentId}/attachments', summary: 'Listar adjuntos documentales', operationId: 'documentsAttachmentsIndex', tags: ['Documentos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'documentType', in: 'path', required: true, schema: new OA\Schema(type: 'string', enum: ['purchase', 'sale', 'transfer', 'stock-count', 'customer-return', 'supplier-return', 'accounts-payable', 'accounts-receivable', 'payment', 'collection'])), new OA\Parameter(name: 'documentId', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Adjuntos', content: new OA\JsonContent(properties: [new OA\Property(property: 'attachments', type: 'array', items: new OA\Items(ref: '#/components/schemas/DocumentAttachment'))], type: 'object'))])]
    public static function attachments(): void {}

    #[OA\Post(path: '/api/documents/{documentType}/{documentId}/attachments', summary: 'Subir adjunto documental', operationId: 'documentsAttachmentsStore', tags: ['Documentos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'documentType', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'documentId', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(required: ['file'], properties: [new OA\Property(property: 'file', type: 'string', format: 'binary'), new OA\Property(property: 'notes', type: 'string', nullable: true)], type: 'object'))), responses: [new OA\Response(response: 201, description: 'Adjunto creado', content: new OA\JsonContent(properties: [new OA\Property(property: 'attachment', ref: '#/components/schemas/DocumentAttachment')], type: 'object')), new OA\Response(response: 422, description: 'Error de validación', content: new OA\JsonContent(ref: '#/components/schemas/ErrorResponse'))])]
    public static function storeAttachment(): void {}

    #[OA\Get(path: '/api/documents/{documentType}/{documentId}/timeline', summary: 'Timeline documental', operationId: 'documentsTimeline', tags: ['Documentos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'documentType', in: 'path', required: true, schema: new OA\Schema(type: 'string')), new OA\Parameter(name: 'documentId', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Timeline', content: new OA\JsonContent(properties: [new OA\Property(property: 'timeline', type: 'array', items: new OA\Items(ref: '#/components/schemas/DocumentTimelineItem'))], type: 'object'))])]
    public static function timeline(): void {}

    #[OA\Get(path: '/api/document-attachments/{attachment}/download', summary: 'Descargar adjunto', operationId: 'documentAttachmentsDownload', tags: ['Documentos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'attachment', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Archivo')])]
    public static function download(): void {}

    #[OA\Get(path: '/api/document-attachments/{attachment}/preview', summary: 'Previsualizar adjunto', operationId: 'documentAttachmentsPreview', tags: ['Documentos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'attachment', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Archivo inline')])]
    public static function preview(): void {}

    #[OA\Delete(path: '/api/document-attachments/{attachment}', summary: 'Eliminar adjunto', operationId: 'documentAttachmentsDestroy', tags: ['Documentos'], security: [['sanctum' => []]], parameters: [new OA\Parameter(name: 'attachment', in: 'path', required: true, schema: new OA\Schema(type: 'string', format: 'uuid'))], responses: [new OA\Response(response: 200, description: 'Adjunto eliminado', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse'))])]
    public static function deleteAttachment(): void {}
}
