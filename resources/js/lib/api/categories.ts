import api from '@/lib/axios';
import type { Category, PaginatedResponse } from '@/types';

export interface CategoryFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    sort_by?: string;
    sort_dir?: string;
}

export interface CategoryFormData {
    name: string;
    description?: string;
    icon?: string;
    status?: string;
    responsible?: string;
}

interface RawCategoryResponse {
    data: Category[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchCategories(
    filters: CategoryFilters = {},
): Promise<PaginatedResponse<Category>> {
    const response = await api.get<RawCategoryResponse>('/categories', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchCategory(id: string): Promise<Category> {
    const response = await api.get<{ category: Category }>(`/categories/${id}`);
    return response.data.category;
}

export async function createCategory(data: CategoryFormData): Promise<Category> {
    const response = await api.post<{ category: Category }>('/categories', data);
    return response.data.category;
}

export async function updateCategory(
    id: string,
    data: Partial<CategoryFormData>,
): Promise<Category> {
    const response = await api.put<{ category: Category }>(`/categories/${id}`, data);
    return response.data.category;
}

export async function deleteCategory(id: string): Promise<void> {
    await api.delete(`/categories/${id}`);
}
