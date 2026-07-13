<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReportResource;
use App\Services\AuditLogService;
use App\Services\ReportCenterService;
use App\Services\ReportExportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportCenterController extends Controller
{
    public function __construct(
        private readonly ReportCenterService $reports,
        private readonly ReportExportService $exports,
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): ReportResource
    {
        $this->authorize('viewReports');

        return new ReportResource($this->reports->overview($this->filters($request)));
    }

    public function inventory(Request $request): ReportResource
    {
        return $this->show('inventory', $request);
    }

    public function purchases(Request $request): ReportResource
    {
        return $this->show('purchases', $request);
    }

    public function sales(Request $request): ReportResource
    {
        return $this->show('sales', $request);
    }

    public function transfers(Request $request): ReportResource
    {
        return $this->show('transfers', $request);
    }

    public function stockCounts(Request $request): ReportResource
    {
        return $this->show('stock-counts', $request);
    }

    public function customerReturns(Request $request): ReportResource
    {
        return $this->show('customer-returns', $request);
    }

    public function supplierReturns(Request $request): ReportResource
    {
        return $this->show('supplier-returns', $request);
    }

    public function kardex(Request $request): ReportResource
    {
        return $this->show('kardex', $request);
    }

    public function accountsPayable(Request $request): ReportResource
    {
        return $this->show('accounts-payable', $request);
    }

    public function accountsReceivable(Request $request): ReportResource
    {
        return $this->show('accounts-receivable', $request);
    }

    public function activity(Request $request): ReportResource
    {
        return $this->show('activity', $request);
    }

    public function profitLoss(Request $request): ReportResource
    {
        return $this->show('profit-loss', $request);
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('exportReports');

        /** @var array<string, mixed> $exportOptions */
        $exportOptions = $request->validate([
            'report' => ['required', 'string', 'in:'.implode(',', ReportCenterService::TYPES)],
            'format' => ['required', 'string', 'in:csv,xlsx,pdf'],
        ]);
        $filters = array_merge($this->filters($request), $exportOptions);
        $reportType = is_string($filters['report'] ?? null) ? $filters['report'] : 'inventory';
        $format = is_string($filters['format'] ?? null) ? $filters['format'] : 'csv';
        /** @var array<string, mixed> $report */
        $report = $this->reports->report($reportType, $filters);
        $user = $request->user();
        abort_if($user === null, 401);

        $this->auditLogService->log(
            event: 'report.generated',
            module: 'reports',
            action: 'exported',
            newValues: ['report' => $reportType, 'format' => $format, 'filters' => $filters],
            description: "Reporte {$reportType} exportado en formato {$format}",
            userId: $user->id,
            request: $request,
        );

        $export = $this->exports->export($report, $format, $user);

        $content = $export['content'];
        $filename = $export['filename'];
        $mime = $export['mime'];

        return response()->streamDownload(static function () use ($content): void {
            echo $content;
        }, $filename, ['Content-Type' => $mime]);
    }

    private function show(string $type, Request $request): ReportResource
    {
        $this->authorize('viewReports');

        return new ReportResource($this->reports->report($type, $this->filters($request)));
    }

    /** @return array<string, mixed> */
    private function filters(Request $request): array
    {
        /** @var array<string, mixed> $validated */
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'product_id' => ['nullable', 'uuid', 'exists:products,id'],
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'warehouse_id' => ['nullable', 'uuid', 'exists:warehouses,id'],
            'supplier_id' => ['nullable', 'uuid', 'exists:suppliers,id'],
            'client_id' => ['nullable', 'uuid', 'exists:clients,id'],
            'user_id' => ['nullable', 'uuid', 'exists:users,id'],
            'status' => ['nullable', 'string', 'max:80'],
            'type' => ['nullable', 'string', 'max:80'],
            'search' => ['nullable', 'string', 'max:160'],
        ]);

        return $validated;
    }
}
