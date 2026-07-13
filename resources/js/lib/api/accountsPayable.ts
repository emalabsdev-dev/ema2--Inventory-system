import api from '@/lib/axios';
import type { AccountsPayable, PaginatedResponse } from '@/types';
import type { FinanceFilters, PaymentFormData } from '@/lib/api/accountsReceivable';

export interface AccountsPayableStats {
    total_payable: number;
    paid_month: number;
    overdue: number;
    top_suppliers: { name: string; amount: number }[];
}
interface RawResponse {
    data: AccountsPayable[];
    meta: { current_page: number; last_page: number; total: number };
}

export async function fetchAccountsPayable(
    filters: FinanceFilters = {},
): Promise<PaginatedResponse<AccountsPayable>> {
    const response = await api.get<RawResponse>('/accounts-payable', { params: filters });
    return {
        data: response.data.data,
        current_page: response.data.meta.current_page,
        last_page: response.data.meta.last_page,
        per_page: filters.per_page ?? 15,
        total: response.data.meta.total,
    };
}
export async function fetchAccountsPayableItem(id: string): Promise<AccountsPayable> {
    const response = await api.get<{ account: AccountsPayable }>(`/accounts-payable/${id}`);
    return response.data.account;
}
export async function createAccountsPayable(data: {
    purchase_order_id: string;
    due_at?: string | null;
}): Promise<AccountsPayable> {
    const response = await api.post<{ account: AccountsPayable }>('/accounts-payable', data);
    return response.data.account;
}
export async function updateAccountsPayable(
    id: string,
    data: { due_at?: string | null; status?: string },
): Promise<AccountsPayable> {
    const response = await api.put<{ account: AccountsPayable }>(`/accounts-payable/${id}`, data);
    return response.data.account;
}
export async function deleteAccountsPayable(id: string): Promise<void> {
    await api.delete(`/accounts-payable/${id}`);
}
export async function bulkDeleteAccountsPayable(ids: string[]): Promise<void> {
    await api.post('/accounts-payable/bulk-delete', { ids });
}
export async function payAccountsPayable(
    id: string,
    data: PaymentFormData,
): Promise<AccountsPayable> {
    const response = await api.post<{ account: AccountsPayable }>(
        `/accounts-payable/${id}/payments`,
        data,
    );
    return response.data.account;
}
export async function markAccountsPayablePaid(id: string): Promise<AccountsPayable> {
    const response = await api.post<{ account: AccountsPayable }>(
        `/accounts-payable/${id}/mark-paid`,
    );
    return response.data.account;
}
export async function fetchAccountsPayableStats(): Promise<AccountsPayableStats> {
    const response = await api.get<AccountsPayableStats>('/accounts-payable/stats');
    return response.data;
}
