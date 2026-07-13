<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\AccountsPayable\BulkDeleteAccountsPayableAction;
use App\Actions\AccountsPayable\CreateAccountsPayableAction;
use App\Actions\AccountsPayable\DeleteAccountsPayableAction;
use App\Actions\AccountsPayable\MarkPaidAccountsPayableAction;
use App\Actions\AccountsPayable\PayAccountsPayableAction;
use App\Actions\AccountsPayable\RestoreAccountsPayableAction;
use App\Actions\AccountsPayable\UpdateAccountsPayableAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountsPayableRequest;
use App\Http\Requests\StoreFinancialPaymentRequest;
use App\Http\Requests\UpdateAccountsPayableRequest;
use App\Http\Resources\AccountsPayableResource;
use App\Models\AccountsPayable;
use App\Models\PurchaseOrder;
use App\Services\AccountsPayable\AccountsPayableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AccountsPayableController extends Controller
{
    public function __construct(
        private readonly AccountsPayableService $accountsPayableService,
        private readonly CreateAccountsPayableAction $createAccountsPayableAction,
        private readonly UpdateAccountsPayableAction $updateAccountsPayableAction,
        private readonly DeleteAccountsPayableAction $deleteAccountsPayableAction,
        private readonly BulkDeleteAccountsPayableAction $bulkDeleteAccountsPayableAction,
        private readonly RestoreAccountsPayableAction $restoreAccountsPayableAction,
        private readonly PayAccountsPayableAction $payAccountsPayableAction,
        private readonly MarkPaidAccountsPayableAction $markPaidAccountsPayableAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', AccountsPayable::class);

        $rows = $this->accountsPayableService->listAccounts($request);

        return AccountsPayableResource::collection($rows);
    }

    public function store(StoreAccountsPayableRequest $request): JsonResponse
    {
        $validated = $request->validated();
        /** @var PurchaseOrder $order */
        $order = PurchaseOrder::findOrFail($validated['purchase_order_id']);
        /** @var string|null $dueAt */
        $dueAt = $validated['due_at'] ?? null;
        $account = $this->createAccountsPayableAction->execute($order, $dueAt);

        return response()->json([
            'account' => new AccountsPayableResource($account->load('purchaseOrder', 'supplier', 'payments.user')),
        ], 201);
    }

    public function show(AccountsPayable $accountsPayable): JsonResponse
    {
        $this->authorize('view', $accountsPayable);

        return response()->json([
            'account' => new AccountsPayableResource($accountsPayable->load('purchaseOrder', 'supplier', 'payments.user')),
        ]);
    }

    public function update(UpdateAccountsPayableRequest $request, AccountsPayable $accountsPayable): JsonResponse
    {
        $this->authorize('update', $accountsPayable);

        $accountsPayable = $this->updateAccountsPayableAction->execute($accountsPayable, $request->validated());

        return response()->json([
            'account' => new AccountsPayableResource($accountsPayable),
        ]);
    }

    public function destroy(AccountsPayable $accountsPayable): JsonResponse
    {
        $this->authorize('delete', $accountsPayable);

        $this->deleteAccountsPayableAction->execute($accountsPayable);

        return response()->json(['message' => 'Cuenta por pagar eliminada.']);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', new AccountsPayable);

        /** @var array{ids: array<int, string>} $data */
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:accounts_payable,id'],
        ]);

        $this->bulkDeleteAccountsPayableAction->execute($data['ids']);

        return response()->json(['message' => 'Cuentas eliminadas.']);
    }

    public function restore(string $id): JsonResponse
    {
        $row = AccountsPayable::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $row);

        $row = $this->restoreAccountsPayableAction->execute($id);

        return response()->json([
            'account' => new AccountsPayableResource($row),
        ]);
    }

    public function pay(StoreFinancialPaymentRequest $request, AccountsPayable $accountsPayable): JsonResponse
    {
        $this->authorize('pay', $accountsPayable);

        $row = $this->payAccountsPayableAction->execute(
            $accountsPayable,
            $request->validated(),
            (string) $request->user()?->id,
        );

        return response()->json([
            'account' => new AccountsPayableResource($row),
        ]);
    }

    public function markPaid(AccountsPayable $accountsPayable, Request $request): JsonResponse
    {
        $this->authorize('pay', $accountsPayable);

        $row = $this->markPaidAccountsPayableAction->execute(
            $accountsPayable,
            (string) $request->user()?->id,
        );

        return response()->json([
            'account' => new AccountsPayableResource($row),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', AccountsPayable::class);

        return response()->json($this->accountsPayableService->getStats());
    }
}
