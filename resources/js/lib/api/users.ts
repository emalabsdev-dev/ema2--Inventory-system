import api from '@/lib/axios';
import type { User } from '@/types';
import type { PaginatedResponse } from '@/types';

export interface UserFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    sort_by?: string;
    sort_dir?: string;
}

export interface UserFormData {
    name: string;
    email: string;
    password?: string;
    status?: string;
    roles?: number[];
}

interface RawResponse {
    data: User[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchUsers(filters: UserFilters = {}): Promise<PaginatedResponse<User>> {
    const response = await api.get<RawResponse>('/users', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchUser(id: string): Promise<User> {
    const response = await api.get<{ user: User }>(`/users/${id}`);
    return response.data.user;
}

export async function createUser(data: UserFormData): Promise<User> {
    const response = await api.post<{ user: User }>('/users', data);
    return response.data.user;
}

export async function updateUser(id: string, data: Partial<UserFormData>): Promise<User> {
    const response = await api.put<{ user: User }>(`/users/${id}`, data);
    return response.data.user;
}

export async function deleteUser(id: string): Promise<void> {
    await api.delete(`/users/${id}`);
}
