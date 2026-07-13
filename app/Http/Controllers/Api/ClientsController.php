<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Client\BulkDeleteClientsAction;
use App\Actions\Client\CreateClientAction;
use App\Actions\Client\DeleteClientAction;
use App\Actions\Client\UpdateClientAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use App\Services\Client\ClientService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClientsController extends Controller
{
    public function __construct(
        private ClientService $clientService,
        private CreateClientAction $createClientAction,
        private UpdateClientAction $updateClientAction,
        private DeleteClientAction $deleteClientAction,
        private BulkDeleteClientsAction $bulkDeleteClientsAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Client::class);

        return ClientResource::collection(
            $this->clientService->listClients($request)
        );
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        $client = $this->createClientAction->execute($request->validated());

        return response()->json([
            'message' => __('clients.created'),
            'client' => new ClientResource($client),
        ], 201);
    }

    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        return response()->json([
            'client' => new ClientResource($client),
        ]);
    }

    public function update(UpdateClientRequest $request, Client $client): JsonResponse
    {
        $client = $this->updateClientAction->execute($client, $request->validated());

        return response()->json([
            'message' => __('clients.updated'),
            'client' => new ClientResource($client),
        ]);
    }

    public function destroy(Client $client): JsonResponse
    {
        $this->authorize('delete', $client);

        $this->deleteClientAction->execute($client);

        return response()->json(['message' => __('clients.deleted')]);
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->authorize('delete', Client::class);

        /** @var array{ids: array<int, string>} $validated */
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string', 'exists:clients,id'],
        ]);
        $deleted = $this->bulkDeleteClientsAction->execute($validated['ids']);

        return response()->json([
            'message' => __('clients.bulk_deleted', ['count' => $deleted]),
            'deleted' => $deleted,
        ]);
    }

    public function export(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Client::class);

        $clients = $this->clientService->exportClients($request);
        $csv = $this->clientService->buildCsv($clients);

        return response()->json(['csv' => $csv]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', Client::class);

        return response()->json($this->clientService->getStats());
    }
}
