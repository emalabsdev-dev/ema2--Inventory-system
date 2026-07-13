import api from '@/lib/axios';
import type { AuditLog, AuditLogStats, PaginatedResponse } from '@/types';

export interface AuditLogFilters {
    page?: number;
    per_page?: number;
    search?: string;
    user_id?: string;
    module?: string;
    model_type?: string;
    action?: string;
    date_from?: string;
    date_to?: string;
    ip?: string;
    sort_by?: string;
    sort_dir?: string;
}

interface RawAuditLogsResponse {
    data: AuditLog[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchAuditLogs(
    filters: AuditLogFilters = {},
): Promise<PaginatedResponse<AuditLog>> {
    const response = await api.get<RawAuditLogsResponse>('/audit-logs', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchAuditLog(id: string): Promise<AuditLog> {
    const response = await api.get<{ audit_log: AuditLog }>(`/audit-logs/${id}`);
    return response.data.audit_log;
}

export async function fetchAuditLogStats(): Promise<AuditLogStats> {
    const response = await api.get<AuditLogStats>('/audit-logs/stats');
    return response.data;
}

export function auditLogExportUrl(filters: AuditLogFilters, format: 'csv' | 'excel'): string {
    const params = new URLSearchParams();
    Object.entries({ ...filters, format }).forEach(([key, value]) => {
        if (value !== undefined && value !== '') {
            params.set(key, String(value));
        }
    });

    return `/api/audit-logs/export?${params.toString()}`;
}
