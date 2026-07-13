import api from '@/lib/axios';
import type { Role, Permission, PaginatedResponse } from '@/types';

export interface RoleFilters {
    page?: number;
    per_page?: number;
    search?: string;
    sort_by?: string;
    sort_dir?: string;
    all?: boolean;
}

export interface RoleFormData {
    name: string;
    description?: string;
    permissions?: number[];
}

interface RawRoleResponse {
    data: Role[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchRoles(filters: RoleFilters = {}): Promise<PaginatedResponse<Role>> {
    const response = await api.get<RawRoleResponse | { data: Role[] }>('/roles', {
        params: filters,
    });
    if ('meta' in response.data) {
        return {
            data: response.data.data,
            current_page: response.data.meta.current_page,
            last_page: response.data.meta.last_page,
            per_page: filters.per_page ?? 15,
            total: response.data.meta.total,
        };
    }
    return {
        data: response.data.data,
        current_page: 1,
        last_page: 1,
        per_page: response.data.data.length,
        total: response.data.data.length,
    };
}

export async function fetchRole(id: number): Promise<Role> {
    const response = await api.get<{ role: Role }>(`/roles/${id}`);
    return response.data.role;
}

export async function createRole(data: RoleFormData): Promise<Role> {
    const response = await api.post<{ role: Role }>('/roles', data);
    return response.data.role;
}

export async function updateRole(id: number, data: Partial<RoleFormData>): Promise<Role> {
    const response = await api.put<{ role: Role }>(`/roles/${id}`, data);
    return response.data.role;
}

export async function deleteRole(id: number): Promise<void> {
    await api.delete(`/roles/${id}`);
}

export async function fetchPermissions(): Promise<Permission[]> {
    const response = await api.get<{ data: Permission[] }>('/permissions');
    return response.data.data;
}
