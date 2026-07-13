<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\AccountsReceivable\BulkDeleteAccountsReceivableAction;
use App\Actions\AccountsReceivable\CreateAccountsReceivableAction;
use App\Actions\AccountsReceivable\DeleteAccountsReceivableAction;
use App\Actions\AccountsReceivable\MarkPaidAccountsReceivableAction;
use App\Actions\AccountsReceivable\PayAccountsReceivableAction;
use App\Actions\AccountsReceivable\RestoreAccountsReceivableAction;
use App\Actions\AccountsReceivable\UpdateAccountsReceivableAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountsReceivableRequest;
use App\Http\Requests\StoreFinancialPaymentRequest;
use App\Http\Requests\UpdateAccountsReceivableRequest;
use App\Http\Resources\AccountsReceivableResource;
use App\Models\AccountsReceivable;
use App\Models\Sale;
use App\Services\AccountsReceivable\AccountsReceivableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AccountsReceivableController extends Controller
{
    public function __construct(
        private readonly AccountsReceivableService $accountsReceivableService,
        private readonly CreateAccountsReceivableAction $createAccountsReceivableAction,
        private readonly UpdateAccountsReceivableAction $updateAccountsReceivableAction,
        private readonly DeleteAccountsReceivableAction $deleteAccountsReceivableAction,
        private readonly BulkDeleteAccountsReceivableAction $bulkDeleteAccountsReceivableAction,
        private readonly RestoreAccountsReceivableAction $restoreAccountsReceivableAction,
        private readonly PayAccountsReceivableAction $payAccountsReceivableAction,
        private readonly MarkPaidAccountsReceivableAction $markPaidAccountsReceivableAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', AccountsReceivable::class);

        $rows = $this->accountsReceivableService->listAccounts($request);

        return AccountsReceivableResource::collection($rows);
    }

    public function store(StoreAccountsReceivableRequest $request): JsonResponse
    {
        $validated = $request->validated();
        /** @var Sale $sale */
        $sale = Sale::findOrFail($validated['sale_id']);
        /** @var string|null $dueAt */
        $dueAt = $validated['due_at'] ?? null;
        $account = $this->createAccountsReceivableAction->execute($sale, $dueAt);

        return response()->json([
            'account' => new AccountsReceivableResource($account->load('sale', 'client', 'payments.user')),
        ], 201);
    }

    public function show(AccountsReceivable $accountsReceivable): JsonResponse
    {
        $this->authorize('view', $accountsReceivable);

        return response()->json([
            'account' => new AccountsReceivableResource($accountsReceivable->load('sale', 'client', 'payments.user')),
        ]);
    }

    public function update(UpdateAccountsReceivableRequest $request, AccountsReceivable $accountsReceivable): JsonResponse
    {
        $this->authorize('update', $accountsReceivable);

        $accountsReceivable = $this->updateAccountsReceivableAction->execute($accountsReceivable, $request->validated());

        return response()->json([
            'account' => new AccountsReceivableResource($accountsReceivable),
        ]);
    }

    public function destroy(AccountsReceivable $accountsReceivable): JsonResponse
    {
        $this->authorize('delete', $accountsReceivable);

        $this->deleteAccountsReceivableAction->execute($accountsReceivable);

        return response()->json(['message' => 'Cuenta por cobrar eliminada.']);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new AccountsReceivable);

        /** @var array{ids: array<int, string>} $data */
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:accounts_receivable,id'],
        ]);

        $this->bulkDeleteAccountsReceivableAction->execute($data['ids']);

        return response()->json(['message' => 'Cuentas eliminadas.']);
    }

    public function restore(string $id): JsonResponse
    {
        $row = AccountsReceivable::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $row);

        $row = $this->restoreAccountsReceivableAction->execute($id);

        return response()->json([
            'account' => new AccountsReceivableResource($row),
        ]);
    }

    public function pay(StoreFinancialPaymentRequest $request, AccountsReceivable $accountsReceivable): JsonResponse
    {
        $this->authorize('pay', $accountsReceivable);

        $row = $this->payAccountsReceivableAction->execute(
            $accountsReceivable,
            $request->validated(),
            (string) $request->user()?->id,
        );

        return response()->json([
            'account' => new AccountsReceivableResource($row),
        ]);
    }

    public function markPaid(AccountsReceivable $accountsReceivable, Request $request): JsonResponse
    {
        $this->authorize('pay', $accountsReceivable);

        $row = $this->markPaidAccountsReceivableAction->execute(
            $accountsReceivable,
            (string) $request->user()?->id,
        );

        return response()->json([
            'account' => new AccountsReceivableResource($row),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', AccountsReceivable::class);

        return response()->json($this->accountsReceivableService->getStats());
    }
}
