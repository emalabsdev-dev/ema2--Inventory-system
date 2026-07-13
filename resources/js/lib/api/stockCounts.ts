import api from '@/lib/axios';
import type { PaginatedResponse, StockCount } from '@/types';

export interface StockCountFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    warehouse_id?: string;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}
export interface StockCountItemForm {
    warehouse_product_id: string;
    product_id: string;
    counted_quantity: number;
}
export interface StockCountFormData {
    warehouse_id: string;
    status?: string;
    notes?: string | null;
    items: StockCountItemForm[];
}
interface RawStockCountsResponse {
    data: StockCount[];
    meta: { current_page: number; last_page: number; total: number };
}
export interface StockCountStats {
    open: number;
    adjusted: number;
    cancelled: number;
    total_difference: number;
    last_stock_count: StockCount | null;
}

export async function fetchStockCounts(
    filters: StockCountFilters = {},
): Promise<PaginatedResponse<StockCount>> {
    const response = await api.get<RawStockCountsResponse>('/stock-counts', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchStockCount(id: string): Promise<StockCount> {
    const response = await api.get<{ stock_count: StockCount }>(`/stock-counts/${id}`);
    return response.data.stock_count;
}
export async function createStockCount(data: StockCountFormData): Promise<StockCount> {
    const response = await api.post<{ stock_count: StockCount }>('/stock-counts', data);
    return response.data.stock_count;
}
export async function updateStockCount(
    id: string,
    data: Partial<StockCountFormData>,
): Promise<StockCount> {
    const response = await api.put<{ stock_count: StockCount }>(`/stock-counts/${id}`, data);
    return response.data.stock_count;
}
export async function deleteStockCount(id: string): Promise<void> {
    await api.delete(`/stock-counts/${id}`);
}
export async function bulkDeleteStockCounts(ids: string[]): Promise<void> {
    await api.post('/stock-counts/bulk-delete', { ids });
}
export async function restoreStockCount(id: string): Promise<StockCount> {
    const response = await api.post<{ stock_count: StockCount }>(`/stock-counts/${id}/restore`);
    return response.data.stock_count;
}
export async function adjustStockCount(id: string): Promise<StockCount> {
    const response = await api.post<{ stock_count: StockCount }>(`/stock-counts/${id}/adjust`);
    return response.data.stock_count;
}
export async function fetchStockCountStats(): Promise<StockCountStats> {
    const response = await api.get<StockCountStats>('/stock-counts/stats');
    return response.data;
}
