import api from '@/lib/axios';
import type { InventoryMovement, InventoryMovementType, PaginatedResponse } from '@/types';

export interface InventoryMovementFilters {
    page?: number;
    per_page?: number;
    search?: string;
    movement_type?: string;
    product_id?: string;
    warehouse_id?: string;
    created_by?: string;
    date_from?: string;
    date_to?: string;
    sort_by?: string;
    sort_dir?: string;
}

export interface InventoryMovementFormData {
    warehouse_id: string;
    product_id: string;
    movement_type: InventoryMovementType;
    quantity: number;
    notes?: string | null;
}

interface RawInventoryMovementsResponse {
    data: InventoryMovement[];
    meta: { current_page: number; last_page: number; total: number };
}

export interface InventoryMovementStats {
    movements: number;
    today: number;
    manual_entries: number;
    manual_exits: number;
    adjustments: number;
}

export async function fetchInventoryMovements(
    filters: InventoryMovementFilters = {},
): Promise<PaginatedResponse<InventoryMovement>> {
    const response = await api.get<RawInventoryMovementsResponse>('/inventory-movements', {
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

export async function fetchInventoryMovement(id: string): Promise<InventoryMovement> {
    const response = await api.get<{ movement: InventoryMovement }>(`/inventory-movements/${id}`);
    return response.data.movement;
}

export async function createInventoryMovement(
    data: InventoryMovementFormData,
): Promise<InventoryMovement> {
    const response = await api.post<{ movement: InventoryMovement }>('/inventory-movements', data);
    return response.data.movement;
}

export async function fetchInventoryMovementStats(): Promise<InventoryMovementStats> {
    const response = await api.get<InventoryMovementStats>('/inventory-movements/stats');
    return response.data;
}
