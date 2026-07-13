import api from '@/lib/axios';
import type { PaginatedResponse, WarehouseProduct } from '@/types';

export interface WarehouseProductFilters {
    page?: number;
    per_page?: number;
    search?: string;
    warehouse_id?: string;
    product_id?: string;
    stock_status?: string;
    trashed?: boolean;
    sort_by?: string;
    sort_dir?: string;
}

export interface WarehouseProductFormData {
    warehouse_id: string;
    product_id: string;
    quantity: number;
    reserved_quantity?: number;
    minimum_stock?: number;
    maximum_stock?: number;
}

interface RawWarehouseProductsResponse {
    data: WarehouseProduct[];
    meta: { current_page: number; last_page: number; total: number };
}

export interface WarehouseProductStats {
    records: number;
    total_quantity: number;
    reserved_quantity: number;
    available_quantity: number;
    products_reserved: number;
    low_stock: number;
    out_of_stock: number;
}

export async function fetchWarehouseProducts(
    filters: WarehouseProductFilters = {},
): Promise<PaginatedResponse<WarehouseProduct>> {
    const response = await api.get<RawWarehouseProductsResponse>('/warehouse-products', {
        params: filters,
    });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchWarehouseProduct(id: string): Promise<WarehouseProduct> {
    const response = await api.get<{ warehouse_product: WarehouseProduct }>(
        `/warehouse-products/${id}`,
    );
    return response.data.warehouse_product;
}

export async function createWarehouseProduct(
    data: WarehouseProductFormData,
): Promise<WarehouseProduct> {
    const response = await api.post<{ warehouse_product: WarehouseProduct }>(
        '/warehouse-products',
        data,
    );
    return response.data.warehouse_product;
}

export async function updateWarehouseProduct(
    id: string,
    data: Partial<WarehouseProductFormData>,
): Promise<WarehouseProduct> {
    const response = await api.put<{ warehouse_product: WarehouseProduct }>(
        `/warehouse-products/${id}`,
        data,
    );
    return response.data.warehouse_product;
}

export async function deleteWarehouseProduct(id: string): Promise<void> {
    await api.delete(`/warehouse-products/${id}`);
}

export async function bulkDeleteWarehouseProducts(ids: string[]): Promise<number> {
    const response = await api.post<{ deleted: number }>('/warehouse-products/bulk-delete', {
        ids,
    });
    return response.data.deleted;
}

export async function restoreWarehouseProduct(id: string): Promise<WarehouseProduct> {
    const response = await api.post<{ warehouse_product: WarehouseProduct }>(
        `/warehouse-products/${id}/restore`,
    );
    return response.data.warehouse_product;
}

export async function fetchWarehouseProductStats(): Promise<WarehouseProductStats> {
    const response = await api.get<WarehouseProductStats>('/warehouse-products/stats');
    return response.data;
}
