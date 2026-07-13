import api from '@/lib/axios';
import type { KardexEntry, PaginatedResponse } from '@/types';

export interface KardexFilters {
    page?: number;
    per_page?: number;
    search?: string;
    product_id?: string;
    warehouse_id?: string;
    movement_type?: string;
    created_by?: string;
    date_from?: string;
    date_to?: string;
    reference?: string;
    sort_by?: string;
    sort_dir?: string;
}

interface RawKardexResponse {
    data: KardexEntry[];
    meta: { current_page: number; last_page: number; total: number };
}

export interface KardexStats {
    total_movements: number;
    entries: number;
    exits: number;
    affected_products: number;
    used_warehouses: number;
    last_movement: KardexEntry | null;
}

export interface KardexExportResponse {
    content: string;
    filename: string;
    mime: string;
}

export async function fetchKardex(
    filters: KardexFilters = {},
): Promise<PaginatedResponse<KardexEntry>> {
    const response = await api.get<RawKardexResponse>('/kardex', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchKardexStats(filters: KardexFilters = {}): Promise<KardexStats> {
    const response = await api.get<KardexStats>('/kardex/stats', { params: filters });
    return response.data;
}

export async function exportKardex(
    filters: KardexFilters = {},
    format: 'csv' | 'xlsx',
): Promise<KardexExportResponse> {
    const response = await api.get<KardexExportResponse>('/kardex/export', {
        params: { ...filters, format },
    });
    return response.data;
}
