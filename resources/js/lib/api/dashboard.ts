import api from '@/lib/axios';
import type {
    DashboardActivityItem,
    DashboardCharts,
    DashboardFilters,
    DashboardOverview,
    DashboardStats,
    DashboardTopProducts,
    DashboardTopWarehouses,
} from '@/types';

export async function fetchDashboard(filters: DashboardFilters = {}): Promise<DashboardOverview> {
    const response = await api.get<{ data: DashboardOverview }>('/dashboard', { params: filters });
    return response.data.data;
}

export async function fetchDashboardStats(filters: DashboardFilters = {}): Promise<DashboardStats> {
    const response = await api.get<{ data: DashboardStats }>('/dashboard/stats', {
        params: filters,
    });
    return response.data.data;
}

export async function fetchDashboardCharts(
    filters: DashboardFilters = {},
): Promise<DashboardCharts> {
    const response = await api.get<{ data: DashboardCharts }>('/dashboard/charts', {
        params: filters,
    });
    return response.data.data;
}

export async function fetchDashboardActivity(
    filters: DashboardFilters = {},
): Promise<DashboardActivityItem[]> {
    const response = await api.get<{ data: DashboardActivityItem[] }>('/dashboard/activity', {
        params: filters,
    });
    return response.data.data;
}

export async function fetchDashboardTopProducts(
    filters: DashboardFilters = {},
): Promise<DashboardTopProducts> {
    const response = await api.get<DashboardTopProducts>('/dashboard/top-products', {
        params: filters,
    });
    return response.data;
}

export async function fetchDashboardTopWarehouses(
    filters: DashboardFilters = {},
): Promise<DashboardTopWarehouses> {
    const response = await api.get<DashboardTopWarehouses>('/dashboard/top-warehouses', {
        params: filters,
    });
    return response.data;
}
