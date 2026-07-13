import api from '@/lib/axios';
import type {
    AppNotification,
    NotificationFilters,
    NotificationStats,
    PaginatedResponse,
} from '@/types';

interface RawNotificationResponse {
    data: AppNotification[];
    meta: {
        current_page: number;
        last_page: number;
        total: number;
    };
}

export async function fetchNotifications(
    filters: NotificationFilters = {},
): Promise<PaginatedResponse<AppNotification>> {
    const response = await api.get<RawNotificationResponse>('/notifications', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}

export async function fetchNotification(id: string): Promise<AppNotification> {
    const response = await api.get<{ notification: AppNotification }>(`/notifications/${id}`);
    return response.data.notification;
}

export async function fetchNotificationStats(): Promise<NotificationStats> {
    const response = await api.get<NotificationStats>('/notifications/stats');
    return response.data;
}

export async function fetchUnreadCount(): Promise<number> {
    const response = await api.get<{ count: number }>('/notifications/unread-count');
    return response.data.count;
}

export async function markNotificationRead(id: string): Promise<AppNotification> {
    const response = await api.patch<{ notification: AppNotification }>(
        `/notifications/${id}/mark-read`,
    );
    return response.data.notification;
}

export async function markAllNotificationsRead(): Promise<{ message: string; count: number }> {
    const response = await api.patch<{ message: string; count: number }>(
        '/notifications/mark-all-read',
    );
    return response.data;
}

export async function deleteNotification(id: string): Promise<void> {
    await api.delete(`/notifications/${id}`);
}

export async function bulkDeleteNotifications(
    ids: string[],
): Promise<{ message: string; count: number }> {
    const response = await api.delete<{ message: string; count: number }>('/notifications/bulk', {
        data: { ids },
    });
    return response.data;
}

export async function deleteAllReadNotifications(): Promise<{ message: string; count: number }> {
    const response = await api.post<{ message: string; count: number }>(
        '/notifications/delete-all-read',
    );
    return response.data;
}

export function notificationExportUrl(
    format: 'csv' | 'excel',
    filters: NotificationFilters = {},
): string {
    const params = new URLSearchParams({ format });
    Object.entries(filters).forEach(([key, value]) => {
        if (value !== undefined && value !== '') {
            params.set(key, String(value));
        }
    });

    return `/api/notifications/export?${params.toString()}`;
}
