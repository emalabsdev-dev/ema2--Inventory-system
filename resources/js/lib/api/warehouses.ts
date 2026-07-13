import api from '@/lib/axios';
import type { PaginatedResponse, Warehouse } from '@/types';

export interface WarehouseFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    is_main?: boolean;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}

export interface WarehouseFormData {
    name: string;
    code: string;
    address?: string;
    city?: string;
    state?: string;
    country?: string;
    phone?: string;
    email?: string;
    manager?: string;
    description?: string;
    status?: string;
    is_main?: boolean;
}

interface RawWarehouseResponse {
    data: Warehouse[];
    meta: { current_page: number; last_page: number; total: number };
}

export interface WarehouseStats {
    total: number;
    active: number;
    inactive: number;
    main: number;
    new_this_month: number;
}

export async function fetchWarehouses(
    filters: WarehouseFilters = {},
): Promise<PaginatedResponse<Warehouse>> {
    const response = await api.get<RawWarehouseResponse>('/warehouses', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchWarehouse(id: string): Promise<Warehouse> {
    const response = await api.get<{ warehouse: Warehouse }>(`/warehouses/${id}`);
    return response.data.warehouse;
}

export async function createWarehouse(data: WarehouseFormData): Promise<Warehouse> {
    const response = await api.post<{ warehouse: Warehouse }>('/warehouses', data);
    return response.data.warehouse;
}

export async function updateWarehouse(
    id: string,
    data: Partial<WarehouseFormData>,
): Promise<Warehouse> {
    const response = await api.put<{ warehouse: Warehouse }>(`/warehouses/${id}`, data);
    return response.data.warehouse;
}

export async function deleteWarehouse(id: string): Promise<void> {
    await api.delete(`/warehouses/${id}`);
}

export async function bulkDeleteWarehouses(ids: string[]): Promise<number> {
    const response = await api.post<{ deleted: number }>('/warehouses/bulk-delete', { ids });
    return response.data.deleted;
}

export async function restoreWarehouse(id: string): Promise<Warehouse> {
    const response = await api.post<{ warehouse: Warehouse }>(`/warehouses/${id}/restore`);
    return response.data.warehouse;
}

export async function fetchWarehouseStats(): Promise<WarehouseStats> {
    const response = await api.get<WarehouseStats>('/warehouses/stats');
    return response.data;
}
