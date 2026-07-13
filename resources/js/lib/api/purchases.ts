import api from '@/lib/axios';
import type { PurchaseOrder, PaginatedResponse } from '@/types';

export interface PurchaseFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    payment_status?: string;
    supplier_id?: string;
    sort_by?: string;
    sort_dir?: string;
}

export interface PurchaseItemForm {
    product_id?: string | null;
    product_name: string;
    sku?: string;
    quantity: number;
    unit_cost: number;
}

export interface PurchaseFormData {
    supplier_id: string;
    warehouse_id?: string | null;
    order_date: string;
    expected_date?: string;
    currency?: string;
    payment_method?: string;
    payment_status?: string;
    status?: string;
    notes?: string;
    tax_percentage?: number;
    discount_percentage?: number;
    shipping_cost?: number;
    items: PurchaseItemForm[];
}

export interface PurchaseReceiveItemForm {
    purchase_order_item_id: string;
    received_quantity: number;
}

export interface PurchaseReceiveData {
    items: PurchaseReceiveItemForm[];
}

interface RawPurchaseResponse {
    data: PurchaseOrder[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchPurchases(
    filters: PurchaseFilters = {},
): Promise<PaginatedResponse<PurchaseOrder>> {
    const response = await api.get<RawPurchaseResponse>('/purchases', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchPurchase(id: string): Promise<PurchaseOrder> {
    const response = await api.get<{ purchase_order: PurchaseOrder }>(`/purchases/${id}`);
    return response.data.purchase_order;
}

export async function createPurchase(data: PurchaseFormData): Promise<PurchaseOrder> {
    const response = await api.post<{ purchase_order: PurchaseOrder }>('/purchases', data);
    return response.data.purchase_order;
}

export async function updatePurchase(
    id: string,
    data: Partial<PurchaseFormData>,
): Promise<PurchaseOrder> {
    const response = await api.put<{ purchase_order: PurchaseOrder }>(`/purchases/${id}`, data);
    return response.data.purchase_order;
}

export async function receivePurchase(
    id: string,
    data: PurchaseReceiveData,
): Promise<PurchaseOrder> {
    const response = await api.post<{ purchase_order: PurchaseOrder }>(
        `/purchases/${id}/receive`,
        data,
    );
    return response.data.purchase_order;
}

export async function deletePurchase(id: string): Promise<void> {
    await api.delete(`/purchases/${id}`);
}

export async function bulkDeletePurchases(ids: string[]): Promise<void> {
    await api.post('/purchases/bulk-delete', { ids });
}

export interface PurchaseStats {
    total_pending_amount: number;
    orders_sent: number;
    pending_received: number;
    overdue_payments: number;
}

export async function fetchPurchaseStats(): Promise<PurchaseStats> {
    const response = await api.get<PurchaseStats>('/purchases/stats');
    return response.data;
}
