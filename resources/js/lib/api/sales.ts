import api from '@/lib/axios';
import type { PaginatedResponse, Sale } from '@/types';

export interface SaleFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    payment_status?: string;
    client_id?: string;
    sort_by?: string;
    sort_dir?: string;
}
export interface SaleItemForm {
    product_id?: string | null;
    product_name: string;
    sku?: string | null;
    quantity: number;
    unit_price: number;
}
export interface SaleFormData {
    client_id?: string | null;
    warehouse_id?: string | null;
    sale_date: string;
    due_date?: string | null;
    currency?: string;
    payment_method?: string;
    payment_status?: string;
    status?: string;
    notes?: string | null;
    tax_percentage?: number;
    discount_percentage?: number;
    items: SaleItemForm[];
}
interface RawSalesResponse {
    data: Sale[];
    meta: { current_page: number; last_page: number; total: number };
}
export interface SaleStats {
    monthly_total: number;
    transactions: number;
    refunded: number;
    average_ticket: number;
    pending_payments: number;
    reserved_sales: number;
}

export async function fetchSales(filters: SaleFilters = {}): Promise<PaginatedResponse<Sale>> {
    const response = await api.get<RawSalesResponse>('/sales', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchSale(id: string): Promise<Sale> {
    const response = await api.get<{ sale: Sale }>(`/sales/${id}`);
    return response.data.sale;
}
export async function createSale(data: SaleFormData): Promise<Sale> {
    const response = await api.post<{ sale: Sale }>('/sales', data);
    return response.data.sale;
}
export async function updateSale(id: string, data: Partial<SaleFormData>): Promise<Sale> {
    const response = await api.put<{ sale: Sale }>(`/sales/${id}`, data);
    return response.data.sale;
}
export async function deleteSale(id: string): Promise<void> {
    await api.delete(`/sales/${id}`);
}
export async function bulkDeleteSales(ids: string[]): Promise<void> {
    await api.post('/sales/bulk-delete', { ids });
}
export async function fetchSaleStats(): Promise<SaleStats> {
    const response = await api.get<SaleStats>('/sales/stats');
    return response.data;
}
