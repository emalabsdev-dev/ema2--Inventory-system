import api from '@/lib/axios';
import type { PaginatedResponse, Product } from '@/types';

export interface ProductFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    category_id?: string;
    sort_by?: string;
    sort_dir?: string;
    trashed?: boolean;
}

export interface ProductFormData {
    sku: string;
    barcode?: string | null;
    name: string;
    description?: string | null;
    image_path?: string | null;
    brand?: string | null;
    category_id?: string | null;
    unit?: string;
    cost?: number;
    price?: number;
    tax_rate?: number;
    stock_min?: number;
    stock_max?: number;
    current_stock?: number;
    status?: string;
    variants?: unknown[];
}

interface RawProductsResponse {
    data: Product[];
    meta: { current_page: number; last_page: number; total: number };
}

export interface ProductStats {
    total: number;
    active: number;
    low_stock: number;
    out_of_stock: number;
    inventory_value: number;
}

export async function fetchProducts(
    filters: ProductFilters = {},
): Promise<PaginatedResponse<Product>> {
    const response = await api.get<RawProductsResponse>('/products', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchProduct(id: string): Promise<Product> {
    const response = await api.get<{ product: Product }>(`/products/${id}`);
    return response.data.product;
}

export async function createProduct(data: ProductFormData): Promise<Product> {
    const response = await api.post<{ product: Product }>('/products', data);
    return response.data.product;
}

export async function updateProduct(id: string, data: Partial<ProductFormData>): Promise<Product> {
    const response = await api.put<{ product: Product }>(`/products/${id}`, data);
    return response.data.product;
}

export async function deleteProduct(id: string): Promise<void> {
    await api.delete(`/products/${id}`);
}

export async function bulkDeleteProducts(ids: string[]): Promise<void> {
    await api.post('/products/bulk-delete', { ids });
}

export async function restoreProduct(id: string): Promise<Product> {
    const response = await api.post<{ product: Product }>(`/products/${id}/restore`);
    return response.data.product;
}

export async function fetchProductStats(): Promise<ProductStats> {
    const response = await api.get<ProductStats>('/products/stats');
    return response.data;
}

export async function exportProducts(
    format: 'xlsx' | 'pdf' = 'xlsx',
): Promise<{ filename: string; rows: unknown[] }> {
    const response = await api.get<{ filename: string; rows: unknown[] }>('/products/export', {
        params: { format },
    });
    return response.data;
}
