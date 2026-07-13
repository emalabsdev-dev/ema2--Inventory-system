<?php

declare(strict_types=1);

namespace App\Services\AccountsPayable;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\PurchaseStatusEnum;
use App\Models\AccountsPayable;
use App\Models\PurchaseOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountsPayableService
{
    /** @return LengthAwarePaginator<int, AccountsPayable> */
    public function listAccounts(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'issued_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['total_amount', 'paid_amount', 'pending_amount', 'issued_at', 'due_at', 'status'];

        return AccountsPayable::with('purchaseOrder', 'supplier')->when($request->boolean('trashed'), fn ($q) => $q->onlyTrashed())->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))->when($request->filled('search'), function ($q) use ($request): void {
            $search = $request->string('search')->toString();
            $q->where(fn ($nested) => $nested->whereHas('purchaseOrder', fn ($o) => $o->where('order_number', 'like', "%{$search}%"))->orWhereHas('supplier', fn ($s) => $s->where('company_name', 'like', "%{$search}%")));
        })->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'issued_at', $sortDir)->paginate($request->integer('per_page', 15));
    }

    public function createFromPurchase(PurchaseOrder $order, ?string $dueAt = null): AccountsPayable
    {
        if ($order->status !== PurchaseStatusEnum::RECEIVED) {
            throw ValidationException::withMessages(['purchase_order_id' => ['La compra debe estar recibida.']]);
        }

        return AccountsPayable::firstOrCreate(['purchase_order_id' => $order->id], ['supplier_id' => $order->supplier_id, 'total_amount' => $order->total_amount, 'paid_amount' => 0, 'pending_amount' => $order->total_amount, 'issued_at' => $order->order_date, 'due_at' => $dueAt ?? $order->expected_date, 'status' => FinancialAccountStatusEnum::PENDING->value]);
    }

    /** @param array<string, mixed> $data */
    public function updateAccount(AccountsPayable $accountsPayable, array $data): AccountsPayable
    {
        $accountsPayable->update($data);

        return $accountsPayable->fresh()?->load('purchaseOrder', 'supplier', 'payments.user') ?? $accountsPayable->load('purchaseOrder', 'supplier', 'payments.user');
    }

    public function deleteAccount(AccountsPayable $accountsPayable): void
    {
        if ((float) $accountsPayable->paid_amount > 0) {
            throw ValidationException::withMessages(['status' => ['No se puede eliminar una cuenta con pagos.']]);
        }
        $accountsPayable->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteAccounts(array $ids): void
    {
        AccountsPayable::whereIn('id', $ids)->where('paid_amount', 0)->delete();
    }

    public function restoreAccount(string $id): AccountsPayable
    {
        $row = AccountsPayable::onlyTrashed()->findOrFail($id);
        $row->restore();

        return $row->fresh()?->load('purchaseOrder', 'supplier', 'payments.user') ?? $row->load('purchaseOrder', 'supplier', 'payments.user');
    }

    /** @param array<string, mixed> $data */
    public function payAccount(AccountsPayable $accountsPayable, array $data, string $userId): AccountsPayable
    {
        $account = AccountsPayable::lockForUpdate()->findOrFail($accountsPayable->id);
        $amount = $data['amount'];
        /** @var float|int $amount */
        $this->applyPayment($account, (float) $amount, $data, $userId);

        return $account->load('purchaseOrder', 'supplier', 'payments.user');
    }

    public function markPaid(AccountsPayable $accountsPayable, string $userId): AccountsPayable
    {
        $account = AccountsPayable::lockForUpdate()->findOrFail($accountsPayable->id);
        $this->applyPayment($account, (float) $account->pending_amount, ['paid_at' => now()->toDateString(), 'payment_method' => 'manual', 'reference' => 'mark-paid', 'notes' => 'Marcado como pagado.'], $userId);

        return $account->load('purchaseOrder', 'supplier', 'payments.user');
    }

    /** @param array<string, mixed> $data */
    public function applyPayment(AccountsPayable $account, float $amount, array $data, string $userId): void
    {
        if ($account->status === FinancialAccountStatusEnum::CANCELLED) {
            throw ValidationException::withMessages(['status' => ['No se puede pagar una cuenta cancelada.']]);
        }
        if ($amount <= 0 || $amount > (float) $account->pending_amount) {
            throw ValidationException::withMessages(['amount' => ['Monto de pago inválido.']]);
        }
        $account->payments()->create(['amount' => $amount, 'paid_at' => $data['paid_at'], 'created_by' => $userId, 'payment_method' => $data['payment_method'], 'reference' => $data['reference'] ?? null, 'notes' => $data['notes'] ?? null]);
        $paid = (float) $account->paid_amount + $amount;
        $pending = max(0, (float) $account->total_amount - $paid);
        $account->update(['paid_amount' => $paid, 'pending_amount' => $pending, 'status' => $pending <= 0 ? FinancialAccountStatusEnum::PAID->value : FinancialAccountStatusEnum::PARTIAL->value]);
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        $totalPayable = AccountsPayable::whereNot('status', FinancialAccountStatusEnum::CANCELLED->value)->sum('pending_amount');
        $paidMonth = DB::table('accounts_payable_payments')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount');
        $topSuppliers = AccountsPayable::with('supplier')->where('pending_amount', '>', 0)->orderByDesc('pending_amount')->limit(5)->get()->map(function ($row): array {
            $amount = $row->pending_amount;

            /** @var float|int $amount */
            return ['name' => $row->supplier->company_name ?? 'Proveedor', 'amount' => (float) $amount];
        });
        /** @var float|int $totalPayable */
        /** @var float|int $paidMonth */

        return ['total_payable' => (float) $totalPayable, 'paid_month' => (float) $paidMonth, 'overdue' => AccountsPayable::where('status', FinancialAccountStatusEnum::OVERDUE->value)->count(), 'top_suppliers' => $topSuppliers];
    }
}
