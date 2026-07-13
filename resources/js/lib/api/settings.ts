import api from '@/lib/axios';
import type {
    PaginatedResponse,
    SystemSetting,
    SystemSettingFilters,
    SystemSettingStats,
} from '@/types';

interface RawSettingsResponse {
    data: SystemSetting[];
    meta: { current_page: number; last_page: number; total: number };
}

export interface SystemSettingFormData {
    group: string;
    key: string;
    type: string;
    value: unknown;
    description?: string | null;
    is_public?: boolean;
}

export async function fetchSettings(
    filters: SystemSettingFilters = {},
): Promise<PaginatedResponse<SystemSetting>> {
    const response = await api.get<RawSettingsResponse>('/settings', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchSetting(id: string): Promise<SystemSetting> {
    const response = await api.get<{ setting: SystemSetting }>(`/settings/${id}`);
    return response.data.setting;
}

export async function createSetting(data: SystemSettingFormData): Promise<SystemSetting> {
    const response = await api.post<{ setting: SystemSetting }>('/settings', data);
    return response.data.setting;
}

export async function updateSetting(
    id: string,
    data: Partial<SystemSettingFormData>,
): Promise<SystemSetting> {
    const response = await api.put<{ setting: SystemSetting }>(`/settings/${id}`, data);
    return response.data.setting;
}

export async function deleteSetting(id: string): Promise<void> {
    await api.delete(`/settings/${id}`);
}

export async function restoreSetting(id: string): Promise<SystemSetting> {
    const response = await api.post<{ setting: SystemSetting }>(`/settings/${id}/restore`);
    return response.data.setting;
}

export async function fetchSettingStats(): Promise<SystemSettingStats> {
    const response = await api.get<SystemSettingStats>('/settings/stats');
    return response.data;
}
