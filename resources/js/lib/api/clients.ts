import api from '@/lib/axios';
import type { Client, PaginatedResponse } from '@/types';

export interface ClientFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    sort_by?: string;
    sort_dir?: string;
}

export interface ClientFormData {
    name: string;
    last_name?: string;
    email: string;
    phone?: string;
    document_type?: string;
    document_number?: string;
    company?: string;
    address?: string;
    city?: string;
    state?: string;
    postal_code?: string;
    country?: string;
    status?: string;
    notes?: string;
}

interface RawClientResponse {
    data: Client[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchClients(
    filters: ClientFilters = {},
): Promise<PaginatedResponse<Client>> {
    const response = await api.get<RawClientResponse>('/clients', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchClient(id: string): Promise<Client> {
    const response = await api.get<{ client: Client }>(`/clients/${id}`);
    return response.data.client;
}

export async function createClient(data: ClientFormData): Promise<Client> {
    const response = await api.post<{ client: Client }>('/clients', data);
    return response.data.client;
}

export async function updateClient(id: string, data: Partial<ClientFormData>): Promise<Client> {
    const response = await api.put<{ client: Client }>(`/clients/${id}`, data);
    return response.data.client;
}

export async function deleteClient(id: string): Promise<void> {
    await api.delete(`/clients/${id}`);
}

export async function bulkDeleteClients(ids: string[]): Promise<number> {
    const response = await api.post<{ deleted: number }>('/clients/bulk-delete', { ids });
    return response.data.deleted;
}

export interface ClientStats {
    total: number;
    active: number;
    vip: number;
    new_this_week: number;
}

export async function fetchClientStats(): Promise<ClientStats> {
    const response = await api.get<ClientStats>('/clients/stats');
    return response.data;
}

export async function exportClientsCsv(status?: string): Promise<string> {
    const response = await api.get<{ csv: string }>('/clients/export', {
        params: status ? { status } : {},
    });
    return response.data.csv;
}
