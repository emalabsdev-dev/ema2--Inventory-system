import api from '@/lib/axios';
import type { PaginatedResponse, TransferOrder } from '@/types';

export interface TransferFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    origin_warehouse_id?: string;
    destination_warehouse_id?: string;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}
export interface TransferItemForm {
    product_id: string;
    quantity: number;
}
export interface TransferFormData {
    origin_warehouse_id: string;
    destination_warehouse_id: string;
    status?: string;
    notes?: string | null;
    items: TransferItemForm[];
}
interface RawTransfersResponse {
    data: TransferOrder[];
    meta: { current_page: number; last_page: number; total: number };
}
export interface TransferStats {
    pending: number;
    completed: number;
    products_transferred: number;
    warehouses_used: number;
    last_transfer: TransferOrder | null;
}

export async function fetchTransfers(
    filters: TransferFilters = {},
): Promise<PaginatedResponse<TransferOrder>> {
    const response = await api.get<RawTransfersResponse>('/transfers', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchTransfer(id: string): Promise<TransferOrder> {
    const response = await api.get<{ transfer: TransferOrder }>(`/transfers/${id}`);
    return response.data.transfer;
}
export async function createTransfer(data: TransferFormData): Promise<TransferOrder> {
    const response = await api.post<{ transfer: TransferOrder }>('/transfers', data);
    return response.data.transfer;
}
export async function updateTransfer(
    id: string,
    data: Partial<TransferFormData>,
): Promise<TransferOrder> {
    const response = await api.put<{ transfer: TransferOrder }>(`/transfers/${id}`, data);
    return response.data.transfer;
}
export async function deleteTransfer(id: string): Promise<void> {
    await api.delete(`/transfers/${id}`);
}
export async function bulkDeleteTransfers(ids: string[]): Promise<void> {
    await api.post('/transfers/bulk-delete', { ids });
}
export async function restoreTransfer(id: string): Promise<TransferOrder> {
    const response = await api.post<{ transfer: TransferOrder }>(`/transfers/${id}/restore`);
    return response.data.transfer;
}
export async function fetchTransferStats(): Promise<TransferStats> {
    const response = await api.get<TransferStats>('/transfers/stats');
    return response.data;
}
