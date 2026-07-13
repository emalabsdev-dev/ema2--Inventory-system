import api from '@/lib/axios';
import type { CustomerReturn, PaginatedResponse } from '@/types';

export interface CustomerReturnFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    warehouse_id?: string;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}
export interface CustomerReturnItemForm {
    sale_item_id: string;
    product_id: string;
    quantity: number;
    reason?: string | null;
}
export interface CustomerReturnFormData {
    sale_id: string;
    warehouse_id: string;
    status?: string;
    reason?: string | null;
    notes?: string | null;
    items: CustomerReturnItemForm[];
}
interface RawResponse {
    data: CustomerReturn[];
    meta: { current_page: number; last_page: number; total: number };
}
export interface ReturnStats {
    draft: number;
    completed: number;
    cancelled: number;
    quantity: number;
}

export async function fetchCustomerReturns(
    filters: CustomerReturnFilters = {},
): Promise<PaginatedResponse<CustomerReturn>> {
    const response = await api.get<RawResponse>('/customer-returns', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchCustomerReturn(id: string): Promise<CustomerReturn> {
    const response = await api.get<{ customer_return: CustomerReturn }>(`/customer-returns/${id}`);
    return response.data.customer_return;
}
export async function createCustomerReturn(data: CustomerReturnFormData): Promise<CustomerReturn> {
    const response = await api.post<{ customer_return: CustomerReturn }>('/customer-returns', data);
    return response.data.customer_return;
}
export async function updateCustomerReturn(
    id: string,
    data: Partial<CustomerReturnFormData>,
): Promise<CustomerReturn> {
    const response = await api.put<{ customer_return: CustomerReturn }>(
        `/customer-returns/${id}`,
        data,
    );
    return response.data.customer_return;
}
export async function deleteCustomerReturn(id: string): Promise<void> {
    await api.delete(`/customer-returns/${id}`);
}
export async function bulkDeleteCustomerReturns(ids: string[]): Promise<void> {
    await api.post('/customer-returns/bulk-delete', { ids });
}
export async function completeCustomerReturn(id: string): Promise<CustomerReturn> {
    const response = await api.post<{ customer_return: CustomerReturn }>(
        `/customer-returns/${id}/complete`,
    );
    return response.data.customer_return;
}
export async function fetchCustomerReturnStats(): Promise<ReturnStats> {
    const response = await api.get<ReturnStats>('/customer-returns/stats');
    return response.data;
}
