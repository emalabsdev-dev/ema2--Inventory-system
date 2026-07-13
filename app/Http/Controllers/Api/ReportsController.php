<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Report\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportsController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    public function stockValuation(Request $request): JsonResponse
    {
        abort_unless((bool) $request->user()?->can('report.view'), 403);

        return response()->json($this->reportService->stockValuation());
    }

    public function lowStock(Request $request): JsonResponse
    {
        abort_unless((bool) $request->user()?->can('report.view'), 403);

        return response()->json($this->reportService->lowStock());
    }

    public function movements(Request $request): JsonResponse
    {
        abort_unless((bool) $request->user()?->can('report.view'), 403);

        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'type' => ['nullable', 'in:entry,exit,adjustment,transfer'],
        ]);

        return response()->json($this->reportService->movements($validated));
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless((bool) $request->user()?->can('report.export'), 403);

        /** @var array<string, bool|float|int|string|null> $validated */
        $validated = $request->validate([
            'type' => ['required', 'in:stock-valuation,low-stock,movements'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'movement_type' => ['nullable', 'string'],
        ]);

        $data = $this->reportService->export($validated);

        /** @var string $filename */
        $filename = $data['filename'] ?? 'report.csv';

        return response()->streamDownload(function () use ($data): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            /** @var array<int, string> $headers */
            $headers = $data['headers'];
            fputcsv($handle, $headers);

            /** @var array<int, array<int, string|int|float|null>> $rows */
            $rows = $data['rows'];
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
