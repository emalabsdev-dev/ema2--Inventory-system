<?php

declare(strict_types=1);

namespace App\Services\AccountsReceivable;

use App\Enums\FinancialAccountStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Models\AccountsReceivable;
use App\Models\Sale;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AccountsReceivableService
{
    /** @return LengthAwarePaginator<int, AccountsReceivable> */
    public function listAccounts(Request $request): LengthAwarePaginator
    {
        $sortBy = $request->string('sort_by', 'issued_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $sortable = ['total_amount', 'paid_amount', 'pending_amount', 'issued_at', 'due_at', 'status'];

        return AccountsReceivable::with('sale', 'client')->when($request->boolean('trashed'), fn ($q) => $q->onlyTrashed())->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))->when($request->filled('search'), function ($q) use ($request): void {
            $search = $request->string('search')->toString();
            $q->where(fn ($nested) => $nested->whereHas('sale', fn ($s) => $s->where('invoice_number', 'like', "%{$search}%"))->orWhereHas('client', fn ($c) => $c->where('name', 'like', "%{$search}%")));
        })->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'issued_at', $sortDir)->paginate($request->integer('per_page', 15));
    }

    public function createFromSale(Sale $sale, ?string $dueAt = null): AccountsReceivable
    {
        if ($sale->status !== SaleStatusEnum::COMPLETED) {
            throw ValidationException::withMessages(['sale_id' => ['La venta debe estar completada.']]);
        }

        return AccountsReceivable::firstOrCreate(['sale_id' => $sale->id], ['client_id' => $sale->client_id, 'total_amount' => $sale->total_amount, 'paid_amount' => 0, 'pending_amount' => $sale->total_amount, 'issued_at' => $sale->sale_date, 'due_at' => $dueAt ?? $sale->due_date, 'status' => FinancialAccountStatusEnum::PENDING->value]);
    }

    /** @param array<string, mixed> $data */
    public function updateAccount(AccountsReceivable $accountsReceivable, array $data): AccountsReceivable
    {
        $accountsReceivable->update($data);

        return $accountsReceivable->fresh()?->load('sale', 'client', 'payments.user') ?? $accountsReceivable->load('sale', 'client', 'payments.user');
    }

    public function deleteAccount(AccountsReceivable $accountsReceivable): void
    {
        if ((float) $accountsReceivable->paid_amount > 0) {
            throw ValidationException::withMessages(['status' => ['No se puede eliminar una cuenta con pagos.']]);
        }
        $accountsReceivable->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteAccounts(array $ids): void
    {
        AccountsReceivable::whereIn('id', $ids)->where('paid_amount', 0)->delete();
    }

    public function restoreAccount(string $id): AccountsReceivable
    {
        $row = AccountsReceivable::onlyTrashed()->findOrFail($id);
        $row->restore();

        return $row->fresh()?->load('sale', 'client', 'payments.user') ?? $row->load('sale', 'client', 'payments.user');
    }

    /** @param array<string, mixed> $data */
    public function payAccount(AccountsReceivable $accountsReceivable, array $data, string $userId): AccountsReceivable
    {
        $account = AccountsReceivable::lockForUpdate()->findOrFail($accountsReceivable->id);
        $amount = $data['amount'];
        /** @var float|int $amount */
        $this->applyPayment($account, (float) $amount, $data, $userId);

        return $account->load('sale', 'client', 'payments.user');
    }

    public function markPaid(AccountsReceivable $accountsReceivable, string $userId): AccountsReceivable
    {
        $account = AccountsReceivable::lockForUpdate()->findOrFail($accountsReceivable->id);
        $this->applyPayment($account, (float) $account->pending_amount, ['paid_at' => now()->toDateString(), 'payment_method' => 'manual', 'reference' => 'mark-paid', 'notes' => 'Marcado como pagado.'], $userId);

        return $account->load('sale', 'client', 'payments.user');
    }

    /** @param array<string, mixed> $data */
    public function applyPayment(AccountsReceivable $account, float $amount, array $data, string $userId): void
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
        $totalReceivable = AccountsReceivable::whereNot('status', FinancialAccountStatusEnum::CANCELLED->value)->sum('pending_amount');
        $collectedMonth = DB::table('accounts_receivable_payments')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount');
        $topDebtors = AccountsReceivable::with('client')->where('pending_amount', '>', 0)->orderByDesc('pending_amount')->limit(5)->get()->map(function ($row): array {
            $amount = $row->pending_amount;

            /** @var float|int $amount */
            return ['name' => $row->client->full_name ?? $row->client->name ?? 'Cliente general', 'amount' => (float) $amount];
        });
        /** @var float|int $totalReceivable */
        /** @var float|int $collectedMonth */

        return ['total_receivable' => (float) $totalReceivable, 'collected_month' => (float) $collectedMonth, 'overdue' => AccountsReceivable::where('status', FinancialAccountStatusEnum::OVERDUE->value)->count(), 'top_debtors' => $topDebtors];
    }
}
