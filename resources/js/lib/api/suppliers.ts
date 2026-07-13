import api from '@/lib/axios';
import type { Supplier, PaginatedResponse } from '@/types';

export interface SupplierFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    sort_by?: string;
    sort_dir?: string;
}

export interface SupplierFormData {
    company_name: string;
    contact_name: string;
    email: string;
    phone?: string;
    tax_id?: string;
    address?: string;
    city?: string;
    country?: string;
    website?: string;
    status?: string;
    notes?: string;
}

interface RawSupplierResponse {
    data: Supplier[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchSuppliers(
    filters: SupplierFilters = {},
): Promise<PaginatedResponse<Supplier>> {
    const response = await api.get<RawSupplierResponse>('/suppliers', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchSupplier(id: string): Promise<Supplier> {
    const response = await api.get<{ supplier: Supplier }>(`/suppliers/${id}`);
    return response.data.supplier;
}

export async function createSupplier(data: SupplierFormData): Promise<Supplier> {
    const response = await api.post<{ supplier: Supplier }>('/suppliers', data);
    return response.data.supplier;
}

export async function updateSupplier(
    id: string,
    data: Partial<SupplierFormData>,
): Promise<Supplier> {
    const response = await api.put<{ supplier: Supplier }>(`/suppliers/${id}`, data);
    return response.data.supplier;
}

export async function deleteSupplier(id: string): Promise<void> {
    await api.delete(`/suppliers/${id}`);
}

export interface SupplierStats {
    total: number;
    active: number;
    inactive: number;
    blocked: number;
    new_this_month: number;
}

export async function fetchSupplierStats(): Promise<SupplierStats> {
    const response = await api.get<SupplierStats>('/suppliers/stats');
    return response.data;
}
