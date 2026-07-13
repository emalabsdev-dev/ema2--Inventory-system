import type { User } from '@/types';

export type NotificationLevel = 'success' | 'info' | 'warning' | 'danger';

export type NotificationCategory =
    | 'purchase'
    | 'sale'
    | 'inventory'
    | 'warehouse'
    | 'transfer'
    | 'stock_count'
    | 'return'
    | 'payable'
    | 'receivable'
    | 'audit'
    | 'finance'
    | 'system'
    | 'security'
    | 'user';

export interface AppNotification {
    id: string;
    user_id: string | null;
    user?: User;
    type: string;
    category: NotificationCategory;
    level: NotificationLevel;
    title: string;
    message: string | null;
    data: Record<string, unknown> | null;
    icon: string | null;
    action_url: string | null;
    is_read: boolean;
    read_at: string | null;
    created_at: string;
    updated_at: string;
    deleted_at: string | null;
}

export interface NotificationStats {
    total: number;
    unread: number;
    read_today: number;
    created_today: number;
    by_category: { category: string; total: number }[];
    by_level: { level: string; total: number }[];
}

export interface NotificationFilters {
    page?: number;
    per_page?: number;
    search?: string;
    category?: string;
    level?: string;
    type?: string;
    is_read?: string;
    date_from?: string;
    date_to?: string;
    sort_by?: string;
    sort_dir?: string;
}
