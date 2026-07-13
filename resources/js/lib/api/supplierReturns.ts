import api from '@/lib/axios';
import type { PaginatedResponse, SupplierReturn } from '@/types';

export interface SupplierReturnFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    warehouse_id?: string;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}
export interface SupplierReturnItemForm {
    purchase_order_item_id: string;
    product_id: string;
    quantity: number;
    reason?: string | null;
}
export interface SupplierReturnFormData {
    purchase_order_id: string;
    warehouse_id: string;
    status?: string;
    reason?: string | null;
    notes?: string | null;
    items: SupplierReturnItemForm[];
}
interface RawResponse {
    data: SupplierReturn[];
    meta: { current_page: number; last_page: number; total: number };
}
export interface ReturnStats {
    draft: number;
    completed: number;
    cancelled: number;
    quantity: number;
}

export async function fetchSupplierReturns(
    filters: SupplierReturnFilters = {},
): Promise<PaginatedResponse<SupplierReturn>> {
    const response = await api.get<RawResponse>('/supplier-returns', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchSupplierReturn(id: string): Promise<SupplierReturn> {
    const response = await api.get<{ supplier_return: SupplierReturn }>(`/supplier-returns/${id}`);
    return response.data.supplier_return;
}
export async function createSupplierReturn(data: SupplierReturnFormData): Promise<SupplierReturn> {
    const response = await api.post<{ supplier_return: SupplierReturn }>('/supplier-returns', data);
    return response.data.supplier_return;
}
export async function updateSupplierReturn(
    id: string,
    data: Partial<SupplierReturnFormData>,
): Promise<SupplierReturn> {
    const response = await api.put<{ supplier_return: SupplierReturn }>(
        `/supplier-returns/${id}`,
        data,
    );
    return response.data.supplier_return;
}
export async function deleteSupplierReturn(id: string): Promise<void> {
    await api.delete(`/supplier-returns/${id}`);
}
export async function bulkDeleteSupplierReturns(ids: string[]): Promise<void> {
    await api.post('/supplier-returns/bulk-delete', { ids });
}
export async function completeSupplierReturn(id: string): Promise<SupplierReturn> {
    const response = await api.post<{ supplier_return: SupplierReturn }>(
        `/supplier-returns/${id}/complete`,
    );
    return response.data.supplier_return;
}
export async function fetchSupplierReturnStats(): Promise<ReturnStats> {
    const response = await api.get<ReturnStats>('/supplier-returns/stats');
    return response.data;
}
