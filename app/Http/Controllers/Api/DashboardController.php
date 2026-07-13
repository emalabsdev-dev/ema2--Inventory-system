<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DashboardChartResource;
use App\Http\Resources\DashboardResource;
use App\Http\Resources\DashboardStatsResource;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {}

    public function index(Request $request): DashboardResource
    {
        $this->authorize('viewDashboard');

        return new DashboardResource($this->dashboardService->overview($this->filters($request)));
    }

    public function stats(Request $request): DashboardStatsResource
    {
        $this->authorize('viewDashboard');

        return new DashboardStatsResource($this->dashboardService->stats($this->filters($request)));
    }

    public function charts(Request $request): DashboardChartResource
    {
        $this->authorize('viewDashboard');

        return new DashboardChartResource($this->dashboardService->charts($this->filters($request)));
    }

    /** @return array<string, mixed> */
    public function activity(Request $request): array
    {
        $this->authorize('viewDashboard');

        return ['data' => $this->dashboardService->activity($this->filters($request))];
    }

    /** @return array<string, mixed> */
    public function topProducts(Request $request): array
    {
        $this->authorize('viewDashboard');

        return $this->dashboardService->topProducts($this->filters($request));
    }

    /** @return array<string, mixed> */
    public function topWarehouses(Request $request): array
    {
        $this->authorize('viewDashboard');

        return $this->dashboardService->topWarehouses($this->filters($request));
    }

    /** @return array<string, mixed> */
    public function financial(Request $request): array
    {
        $this->authorize('viewDashboard');

        return $this->dashboardService->financial($this->filters($request));
    }

    /** @return array<string, mixed> */
    public function inventory(Request $request): array
    {
        $this->authorize('viewDashboard');

        return $this->dashboardService->inventory($this->filters($request));
    }

    /** @return array<string, mixed> */
    private function filters(Request $request): array
    {
        /** @var array<string, mixed> $validated */
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'warehouse_id' => ['nullable', 'uuid', 'exists:warehouses,id'],
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'product_id' => ['nullable', 'uuid', 'exists:products,id'],
            'user_id' => ['nullable', 'uuid', 'exists:users,id'],
            'branch' => ['nullable', 'string', 'max:120'],
        ]);

        return $validated;
    }
}
