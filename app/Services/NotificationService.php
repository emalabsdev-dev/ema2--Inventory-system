<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\NotificationCategoryEnum;
use App\Enums\NotificationLevelEnum;
use App\Models\Notification;
use App\Models\User;
use App\Models\WarehouseProduct;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    /**
     * @param  array<string, mixed>|null  $data
     */
    public function create(
        string $type,
        NotificationCategoryEnum $category,
        string $title,
        ?string $message = null,
        ?NotificationLevelEnum $level = null,
        ?array $data = null,
        ?string $icon = null,
        ?string $actionUrl = null,
        ?string $userId = null,
    ): Notification {
        return Notification::query()->create([
            'user_id' => $userId ?? Auth::id(),
            'type' => $type,
            'category' => $category,
            'level' => $level ?? NotificationLevelEnum::Info,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'icon' => $icon,
            'action_url' => $actionUrl,
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function createNotification(
        string $type,
        NotificationCategoryEnum $category,
        string $title,
        ?string $message = null,
        ?NotificationLevelEnum $level = null,
        ?array $data = null,
        ?string $icon = null,
        ?string $actionUrl = null,
        ?string $userId = null,
    ): Notification {
        return $this->create($type, $category, $title, $message, $level, $data, $icon, $actionUrl, $userId);
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function createForUser(
        User $user,
        string $type,
        NotificationCategoryEnum $category,
        string $title,
        ?string $message = null,
        ?NotificationLevelEnum $level = null,
        ?array $data = null,
        ?string $icon = null,
        ?string $actionUrl = null,
    ): Notification {
        /** @var array<string, mixed>|null $data */
        return $this->create(
            type: $type,
            category: $category,
            title: $title,
            message: $message,
            level: $level,
            data: $data,
            icon: $icon,
            actionUrl: $actionUrl,
            userId: $user->id,
        );
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function createForAllAdmins(
        string $type,
        NotificationCategoryEnum $category,
        string $title,
        ?string $message = null,
        ?NotificationLevelEnum $level = null,
        ?array $data = null,
        ?string $icon = null,
        ?string $actionUrl = null,
    ): void {
        $admins = User::query()->whereHas('roles', fn ($q) => $q->whereIn('name', ['Admin', 'Super Admin']))->get();

        foreach ($admins as $admin) {
            $this->createForUser(
                user: $admin,
                type: $type,
                category: $category,
                title: $title,
                message: $message,
                level: $level,
                data: $data,
                icon: $icon,
                actionUrl: $actionUrl,
            );
        }
    }

    public function markAsRead(string $id): ?Notification
    {
        /** @var Notification|null $notification */
        $notification = Notification::query()
            ->where('user_id', Auth::id())
            ->find($id);

        if ($notification && ! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return $notification;
    }

    public function markAllAsRead(?string $userId = null): int
    {
        return Notification::query()
            ->where('user_id', $userId ?? Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public function unreadCount(?string $userId = null): int
    {
        return Notification::query()
            ->where('user_id', $userId ?? Auth::id())
            ->where('is_read', false)
            ->count();
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function sendInventoryAlert(
        string $type,
        string $title,
        string $message,
        NotificationLevelEnum $level,
        ?array $data = null,
        ?string $actionUrl = null,
        ?string $userId = null,
    ): Notification {
        return $this->create($type, NotificationCategoryEnum::Inventory, $title, $message, $level, $data, 'alert-triangle', $actionUrl, $userId);
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function sendSystemNotification(
        string $title,
        string $message,
        ?array $data = null,
        ?string $userId = null,
        NotificationLevelEnum $level = NotificationLevelEnum::Info,
    ): Notification {
        return $this->create('system.notification', NotificationCategoryEnum::System, $title, $message, $level, $data, 'bell', null, $userId);
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function sendBusinessNotification(
        string $type,
        NotificationCategoryEnum $category,
        string $title,
        string $message,
        NotificationLevelEnum $level = NotificationLevelEnum::Info,
        ?array $data = null,
        ?string $actionUrl = null,
        ?string $userId = null,
    ): Notification {
        return $this->create($type, $category, $title, $message, $level, $data, null, $actionUrl, $userId);
    }

    /**
     * @param  array<string, mixed>|null  $data
     */
    public function sendAuditNotification(string $event, string $description, ?array $data = null, ?string $userId = null): void
    {
        $this->createForAllAdmins(
            type: $event,
            category: NotificationCategoryEnum::Audit,
            title: 'Evento crítico de auditoría',
            message: $description,
            level: NotificationLevelEnum::Danger,
            data: $data,
            icon: 'shield',
            actionUrl: '/audit-logs',
        );

        if ($userId !== null) {
            $this->create($event, NotificationCategoryEnum::Audit, 'Evento crítico registrado', $description, NotificationLevelEnum::Warning, $data, 'shield', '/audit-logs', $userId);
        }
    }

    /**
     * @param  array<string, mixed>  $requestData
     * @return LengthAwarePaginator<int, Notification>
     */
    public function listNotifications(
        string $sortBy,
        string $sortDir,
        int $perPage,
        array $requestData,
        ?string $userId = null,
    ): LengthAwarePaginator {
        $query = Notification::query()
            ->where('user_id', $userId ?? Auth::id())
            ->with('user');

        $query = $this->applyFilters($query, new Request($requestData));

        $sortable = [
            'created_at' => 'created_at',
            'title' => 'title',
            'category' => 'category',
            'level' => 'level',
            'is_read' => 'is_read',
        ];

        return $query
            ->orderBy($sortable[$sortBy] ?? 'created_at', $sortDir === 'asc' ? 'asc' : 'desc')
            ->paginate($perPage);
    }

    /** @return array<string, mixed> */
    public function getStats(?string $userId = null): array
    {
        $userId = $userId ?? Auth::id();

        return [
            'total' => Notification::query()->where('user_id', $userId)->count(),
            'unread' => Notification::query()->where('user_id', $userId)->where('is_read', false)->count(),
            'read_today' => Notification::query()
                ->where('user_id', $userId)
                ->where('is_read', true)
                ->whereDate('read_at', today())
                ->count(),
            'created_today' => Notification::query()
                ->where('user_id', $userId)
                ->whereDate('created_at', today())
                ->count(),
            'by_category' => Notification::query()
                ->select('category', DB::raw('count(*) as total'))
                ->where('user_id', $userId)
                ->groupBy('category')
                ->orderByDesc('total')
                ->limit(5)
                ->get(),
            'by_level' => Notification::query()
                ->select('level', DB::raw('count(*) as total'))
                ->where('user_id', $userId)
                ->groupBy('level')
                ->get(),
        ];
    }

    public function sendLowStockAlert(WarehouseProduct $warehouseProduct): ?Notification
    {
        $product = $warehouseProduct->product;
        $warehouse = $warehouseProduct->warehouse;

        if (! $product || ! $warehouse) {
            return null;
        }

        $admins = User::query()->whereHas('roles', fn ($q) => $q->where('name', 'admin'))->get();
        $managers = User::query()->whereHas('roles', fn ($q) => $q->where('name', 'warehouse_manager'))->get();
        $users = $admins->merge($managers)->unique('id');

        foreach ($users as $user) {
            $this->createForUser(
                user: $user,
                type: 'inventory.low_stock',
                category: NotificationCategoryEnum::Inventory,
                title: 'Stock bajo: '.$product->name,
                message: "El producto {$product->name} (SKU: {$product->sku}) tiene stock de {$warehouseProduct->quantity} unidades en {$warehouse->name}, por debajo del mínimo de {$warehouseProduct->minimum_stock}.",
                level: NotificationLevelEnum::Warning,
                data: [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'warehouse_id' => $warehouse->id,
                    'warehouse_name' => $warehouse->name,
                    'current_stock' => $warehouseProduct->quantity,
                    'minimum_stock' => $warehouseProduct->minimum_stock,
                ],
                icon: 'alert-triangle',
                actionUrl: "/warehouse-products/{$warehouseProduct->id}",
            );
        }

        return null;
    }

    public function sendOutOfStockAlert(WarehouseProduct $warehouseProduct): ?Notification
    {
        $product = $warehouseProduct->product;
        $warehouse = $warehouseProduct->warehouse;

        if (! $product || ! $warehouse) {
            return null;
        }

        $admins = User::query()->whereHas('roles', fn ($q) => $q->where('name', 'admin'))->get();
        $users = $admins->merge(
            User::query()->whereHas('roles', fn ($q) => $q->whereIn('name', ['warehouse_manager', 'purchaser']))->get()
        )->unique('id');

        foreach ($users as $user) {
            $this->createForUser(
                user: $user,
                type: 'inventory.out_of_stock',
                category: NotificationCategoryEnum::Inventory,
                title: 'Sin stock: '.$product->name,
                message: "El producto {$product->name} (SKU: {$product->sku}) está agotado en {$warehouse->name}. Se requiere reposición urgente.",
                level: NotificationLevelEnum::Danger,
                data: [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'warehouse_id' => $warehouse->id,
                    'warehouse_name' => $warehouse->name,
                ],
                icon: 'alert-triangle',
                actionUrl: "/warehouse-products/{$warehouseProduct->id}",
            );
        }

        return null;
    }

    public function deleteNotification(string $id): bool
    {
        /** @var Notification|null $notification */
        $notification = Notification::query()
            ->where('user_id', Auth::id())
            ->find($id);

        if (! $notification) {
            return false;
        }

        return (bool) $notification->delete();
    }

    /** @param array<int, string> $ids */
    public function bulkDelete(array $ids, ?string $userId = null): int
    {
        $deleted = Notification::query()
            ->whereIn('id', $ids)
            ->where('user_id', $userId ?? Auth::id())
            ->delete();

        return is_numeric($deleted) ? (int) $deleted : 0;
    }

    public function deleteAllRead(?string $userId = null): int
    {
        $deleted = Notification::query()
            ->where('user_id', $userId ?? Auth::id())
            ->where('is_read', true)
            ->delete();

        return is_numeric($deleted) ? (int) $deleted : 0;
    }

    /** @param array<string, mixed> $requestData */
    public function export(array $requestData, string $format, ?string $userId = null): Response
    {
        $extension = $format === 'excel' ? 'xls' : 'csv';
        $contentType = $format === 'excel' ? 'application/vnd.ms-excel' : 'text/csv';
        $filename = 'notifications-'.now()->format('Ymd-His').'.'.$extension;

        $query = Notification::query()
            ->where('user_id', $userId ?? Auth::id())
            ->with('user');

        /** @var Collection<int, Notification> $rows */
        $rows = $this->applyFilters($query, new Request($requestData))
            ->orderByDesc('created_at')
            ->get();

        return response($this->exportContent($rows), 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * @param  Builder<Notification>  $query
     * @return Builder<Notification>
     */
    private function applyFilters(Builder $query, Request $request): Builder
    {
        if ($category = $request->string('category')->toString()) {
            $query->where('category', $category);
        }

        if ($level = $request->string('level')->toString()) {
            $query->where('level', $level);
        }

        if ($type = $request->string('type')->toString()) {
            $query->where('type', 'like', "%{$type}%");
        }

        if ($search = $request->string('search')->toString()) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $readFilter = $request->string('is_read')->toString();
        if ($readFilter !== '') {
            if ($readFilter === 'true' || $readFilter === '1') {
                $query->where('is_read', true);
            } elseif ($readFilter === 'false' || $readFilter === '0') {
                $query->where('is_read', false);
            }
        }

        if ($dateFrom = $request->string('date_from')->toString()) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->string('date_to')->toString()) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        return $query;
    }

    /** @param Collection<int, Notification> $notifications */
    private function exportContent(Collection $notifications): string
    {
        $lines = [[
            'ID',
            'Tipo',
            'Categoría',
            'Nivel',
            'Título',
            'Mensaje',
            'Leída',
            'Leída en',
            'Creada en',
        ]];

        foreach ($notifications as $notification) {
            $lines[] = [
                $notification->id,
                $notification->type,
                is_string($notification->category) ? $notification->category : $notification->category->value,
                is_string($notification->level) ? $notification->level : $notification->level->value,
                $notification->title,
                $notification->message ?? '',
                $notification->is_read ? 'Sí' : 'No',
                $notification->read_at instanceof CarbonInterface ? $notification->read_at->toDateTimeString() : '',
                $notification->created_at?->toDateTimeString() ?? '',
            ];
        }

        return implode("\n", array_map(
            fn (array $line): string => implode(',', array_map(fn (string $value): string => '"'.str_replace('"', '""', $value).'"', $line)),
            $lines,
        ));
    }
}
