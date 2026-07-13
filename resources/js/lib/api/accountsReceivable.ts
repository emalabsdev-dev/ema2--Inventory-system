import api from '@/lib/axios';
import type { AccountsReceivable, PaginatedResponse } from '@/types';

export interface FinanceFilters {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    sort_by?: string;
    sort_dir?: string;
}
export interface PaymentFormData {
    amount: number;
    paid_at: string;
    payment_method: string;
    reference?: string | null;
    notes?: string | null;
}
export interface AccountsReceivableStats {
    total_receivable: number;
    collected_month: number;
    overdue: number;
    top_debtors: { name: string; amount: number }[];
}
interface RawResponse {
    data: AccountsReceivable[];
    meta: { current_page: number; last_page: number; total: number };
}

export async function fetchAccountsReceivable(
    filters: FinanceFilters = {},
): Promise<PaginatedResponse<AccountsReceivable>> {
    const response = await api.get<RawResponse>('/accounts-receivable', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchAccountsReceivableItem(id: string): Promise<AccountsReceivable> {
    const response = await api.get<{ account: AccountsReceivable }>(`/accounts-receivable/${id}`);
    return response.data.account;
}
export async function createAccountsReceivable(data: {
    sale_id: string;
    due_at?: string | null;
}): Promise<AccountsReceivable> {
    const response = await api.post<{ account: AccountsReceivable }>('/accounts-receivable', data);
    return response.data.account;
}
export async function updateAccountsReceivable(
    id: string,
    data: { due_at?: string | null; status?: string },
): Promise<AccountsReceivable> {
    const response = await api.put<{ account: AccountsReceivable }>(
        `/accounts-receivable/${id}`,
        data,
    );
    return response.data.account;
}
export async function deleteAccountsReceivable(id: string): Promise<void> {
    await api.delete(`/accounts-receivable/${id}`);
}
export async function bulkDeleteAccountsReceivable(ids: string[]): Promise<void> {
    await api.post('/accounts-receivable/bulk-delete', { ids });
}
export async function payAccountsReceivable(
    id: string,
    data: PaymentFormData,
): Promise<AccountsReceivable> {
    const response = await api.post<{ account: AccountsReceivable }>(
        `/accounts-receivable/${id}/payments`,
        data,
    );
    return response.data.account;
}
export async function markAccountsReceivablePaid(id: string): Promise<AccountsReceivable> {
    const response = await api.post<{ account: AccountsReceivable }>(
        `/accounts-receivable/${id}/mark-paid`,
    );
    return response.data.account;
}
export async function fetchAccountsReceivableStats(): Promise<AccountsReceivableStats> {
    const response = await api.get<AccountsReceivableStats>('/accounts-receivable/stats');
    return response.data;
}
