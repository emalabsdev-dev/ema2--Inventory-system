import api from '@/lib/axios';
import type {
    ReportCenterFilters,
    ReportCenterOverview,
    ReportFormat,
    ReportPayload,
    ReportType,
} from '@/types';

export async function fetchReportsOverview(
    filters: ReportCenterFilters = {},
): Promise<ReportCenterOverview> {
    const response = await api.get<{ data: ReportCenterOverview }>('/reports', { params: filters });
    return response.data.data;
}

export async function fetchReport(
    type: ReportType,
    filters: ReportCenterFilters = {},
): Promise<ReportPayload> {
    const response = await api.get<{ data: ReportPayload }>(`/reports/${type}`, {
        params: filters,
    });
    return response.data.data;
}

export async function exportReport(
    type: ReportType,
    format: ReportFormat,
    filters: ReportCenterFilters = {},
): Promise<Blob> {
    const response = await api.get('/reports/export', {
        params: { ...filters, report: type, format },
        responseType: 'blob',
    });
    return response.data;
}
