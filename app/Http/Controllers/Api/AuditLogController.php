<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Filters\AuditLogFilters;
use App\Http\Controllers\Controller;
use App\Http\Resources\AuditLogResource;
use App\Models\AuditLog;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request, AuditLogFilters $filters): AnonymousResourceCollection
    {
        $this->authorize('viewAny', AuditLog::class);

        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $perPage = $request->integer('per_page', 15);

        /** @var array<string, mixed> $requestData */
        $requestData = $request->all();
        $logs = $this->auditLogService->listLogs($filters, $sortBy, $sortDir, $perPage, $requestData);

        return AuditLogResource::collection($logs);
    }

    /** @return array<string, AuditLogResource> */
    public function show(AuditLog $auditLog): array
    {
        $this->authorize('view', $auditLog);

        return [
            'audit_log' => new AuditLogResource($auditLog->load('user')),
        ];
    }

    /** @return array<string, mixed> */
    public function stats(): array
    {
        $this->authorize('viewAny', AuditLog::class);

        return $this->auditLogService->getStats();
    }

    public function export(Request $request, AuditLogFilters $filters): StreamedResponse
    {
        $this->authorize('export', AuditLog::class);

        $format = $request->string('format', 'csv')->toString() === 'excel' ? 'excel' : 'csv';
        $extension = $format === 'excel' ? 'xls' : 'csv';
        $contentType = $format === 'excel' ? 'application/vnd.ms-excel' : 'text/csv; charset=UTF-8';

        /** @var array<string, mixed> $requestData */
        $requestData = $request->all();
        $logs = $this->auditLogService->getExportQuery($filters, $requestData);

        return response()->streamDownload(function () use ($logs): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['ID', 'Usuario', 'Evento', 'Modulo', 'Accion', 'Modelo', 'Registro', 'IP', 'Metodo', 'URL', 'Fecha', 'Descripcion']);

            $logs->chunk(500, function ($chunk) use ($output): void {
                foreach ($chunk as $log) {
                    /** @var AuditLog $log */
                    fputcsv($output, [
                        $log->id,
                        $log->user?->email,
                        $log->event,
                        $log->module,
                        $log->action,
                        $log->model_type,
                        $log->model_id,
                        $log->ip_address,
                        $log->method,
                        $log->url,
                        $log->created_at?->toDateTimeString(),
                        $log->description,
                    ]);
                }
            });

            fclose($output);
        }, 'audit-logs-'.now()->format('Ymd-His').'.'.$extension, [
            'Content-Type' => $contentType,
        ]);
    }
}
