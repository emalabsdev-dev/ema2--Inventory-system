<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\Notification\BulkDeleteNotificationsAction;
use App\Actions\Notification\CreateNotificationAction;
use App\Actions\Notification\DeleteNotificationAction;
use App\Actions\Notification\MarkAllNotificationsReadAction;
use App\Actions\Notification\MarkNotificationReadAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkDeleteNotificationsRequest;
use App\Http\Requests\StoreNotificationRequest;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationService $notificationService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Notification::class);

        $sortBy = $request->string('sort_by', 'created_at')->toString();
        $sortDir = $request->string('sort_dir', 'desc')->toString() === 'asc' ? 'asc' : 'desc';
        $perPage = $request->integer('per_page', 15);

        /** @var array<string, mixed> $requestData */
        $requestData = $request->all();
        $notifications = $this->notificationService->listNotifications($sortBy, $sortDir, $perPage, $requestData);

        return NotificationResource::collection($notifications);
    }

    /** @return array<string, NotificationResource> */
    public function store(StoreNotificationRequest $request, CreateNotificationAction $action): array
    {
        /** @var array<string, mixed> $validated */
        $validated = $request->validated();
        $notification = $action->execute($validated);

        return [
            'notification' => new NotificationResource($notification->load('user')),
        ];
    }

    /** @return array<string, NotificationResource> */
    public function show(Notification $notification): array
    {
        $this->authorize('view', $notification);

        return [
            'notification' => new NotificationResource($notification->load('user')),
        ];
    }

    /** @return array<string, mixed> */
    public function stats(Request $request): array
    {
        $this->authorize('viewAny', Notification::class);

        return $this->notificationService->getStats();
    }

    public function export(Request $request): Response
    {
        $this->authorize('viewAny', Notification::class);

        /** @var array<string, mixed> $requestData */
        $requestData = $request->all();
        $format = $request->string('format', 'csv')->toString() === 'excel' ? 'excel' : 'csv';

        return $this->notificationService->export($requestData, $format);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Notification::class);

        return response()->json([
            'count' => $this->notificationService->unreadCount(),
        ]);
    }

    public function markAsRead(Request $request, string $id, MarkNotificationReadAction $action): JsonResponse
    {
        $this->authorize('markRead', Notification::class);

        $notification = $action->execute($id);

        if (! $notification) {
            return response()->json(['message' => 'Notificación no encontrada.'], 404);
        }

        return response()->json([
            'notification' => new NotificationResource($notification),
        ]);
    }

    public function markAllAsRead(Request $request, MarkAllNotificationsReadAction $action): JsonResponse
    {
        $this->authorize('markAllRead', Notification::class);

        $count = $action->execute();

        return response()->json([
            'message' => "{$count} notificaciones marcadas como leídas.",
            'count' => $count,
        ]);
    }

    public function destroy(Notification $notification, DeleteNotificationAction $action): JsonResponse
    {
        $this->authorize('delete', $notification);

        $action->execute($notification);

        return response()->json(['message' => 'Notificación eliminada.']);
    }

    public function bulkDelete(BulkDeleteNotificationsRequest $request, BulkDeleteNotificationsAction $action): JsonResponse
    {
        $ids = $request->array('ids');
        /** @var array<int, string> $ids */
        $count = $action->execute($ids);

        return response()->json([
            'message' => "{$count} notificaciones eliminadas.",
            'count' => $count,
        ]);
    }

    public function deleteAllRead(Request $request): JsonResponse
    {
        $this->authorize('delete', Notification::class);

        $count = $this->notificationService->deleteAllRead();

        return response()->json([
            'message' => "{$count} notificaciones eliminadas.",
            'count' => $count,
        ]);
    }
}
