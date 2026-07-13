<?php

declare(strict_types=1);

namespace App\Services\Client;

use App\Enums\ClientStatusEnum;
use App\Models\Client;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientService
{
    /** @return LengthAwarePaginator<int, Client> */
    public function listClients(Request $request): LengthAwarePaginator
    {
        return Client::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where(DB::raw('LOWER(name || \' \' || COALESCE(last_name, \'\'))'), 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%")
                        ->orWhere('company', 'ilike', "%{$search}%")
                        ->orWhere('document_number', 'ilike', "%{$search}%")
                        ->orWhere('phone', 'ilike', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->orderBy(
                $request->string('sort_by', 'created_at')->toString(),
                $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc'
            )
            ->paginate($request->integer('per_page', 15));
    }

    /** @param array<string, mixed> $validated */
    public function createClient(array $validated): Client
    {
        return Client::create([
            'name' => $validated['name'],
            'last_name' => $validated['last_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'document_type' => $validated['document_type'] ?? null,
            'document_number' => $validated['document_number'] ?? null,
            'company' => $validated['company'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'country' => $validated['country'] ?? null,
            'status' => $validated['status'] ?? 'active',
            'notes' => $validated['notes'] ?? null,
        ]);
    }

    /** @param array<string, mixed> $validated */
    public function updateClient(Client $client, array $validated): Client
    {
        $fillable = array_filter([
            'name' => $validated['name'] ?? null,
            'last_name' => $validated['last_name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'document_type' => $validated['document_type'] ?? null,
            'document_number' => $validated['document_number'] ?? null,
            'company' => $validated['company'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'country' => $validated['country'] ?? null,
            'status' => $validated['status'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ], static fn ($v) => $v !== null);

        if ($fillable !== []) {
            $client->update($fillable);
        }

        return $client;
    }

    public function deleteClient(Client $client): void
    {
        $client->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDeleteClients(array $ids): int
    {
        $deleted = Client::whereIn('id', $ids)->delete();

        /** @var int $deleted */
        return $deleted;
    }

    /** @return Collection<int, Client> */
    public function exportClients(Request $request): Collection
    {
        return Client::query()
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->string('status'));
            })
            ->orderBy('name')
            ->get();
    }

    /** @param Collection<int, Client> $clients */
    public function buildCsv(Collection $clients): string
    {
        $headers = ['Nombre', 'Apellido', 'Email', 'Teléfono', 'Tipo Doc.', 'N° Documento', 'Empresa', 'Dirección', 'Ciudad', 'Estado', 'CP', 'País', 'Estado', 'Notas', 'Total Gastado', 'Fecha Registro'];

        /** @var list<list<string>> $rows */
        $rows = [];
        foreach ($clients as $c) {
            $status = $c->status instanceof ClientStatusEnum ? $c->status->value : (string) $c->status;
            $rows[] = [
                $c->name,
                $c->last_name ?? '',
                $c->email,
                $c->phone ?? '',
                $c->document_type ?? '',
                $c->document_number ?? '',
                $c->company ?? '',
                $c->address ?? '',
                $c->city ?? '',
                $c->state ?? '',
                $c->postal_code ?? '',
                $c->country ?? '',
                $status,
                str_replace(["\r", "\n"], ' ', $c->notes ?? ''),
                (string) $c->total_spent,
                $c->created_at?->format('Y-m-d H:i:s') ?? '',
            ];
        }

        $callback = function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        };

        ob_start();
        $callback();

        return ob_get_clean();
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return [
            'total' => Client::count(),
            'active' => Client::where('status', 'active')->count(),
            'vip' => Client::where('status', 'vip')->count(),
            'new_this_week' => Client::where('created_at', '>=', now()->subWeek())->count(),
        ];
    }
}
