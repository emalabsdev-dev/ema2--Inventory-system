<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Actions\SystemSetting\CreateSystemSettingAction;
use App\Actions\SystemSetting\DeleteSystemSettingAction;
use App\Actions\SystemSetting\RestoreSystemSettingAction;
use App\Actions\SystemSetting\UpdateSystemSettingAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSystemSettingRequest;
use App\Http\Requests\UpdateSystemSettingRequest;
use App\Http\Resources\SystemSettingResource;
use App\Models\SystemSetting;
use App\Services\SystemSetting\SystemSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SystemSettingsController extends Controller
{
    public function __construct(
        private readonly SystemSettingService $systemSettingService,
        private readonly CreateSystemSettingAction $createSystemSettingAction,
        private readonly UpdateSystemSettingAction $updateSystemSettingAction,
        private readonly DeleteSystemSettingAction $deleteSystemSettingAction,
        private readonly RestoreSystemSettingAction $restoreSystemSettingAction,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', SystemSetting::class);

        return SystemSettingResource::collection($this->systemSettingService->listSettings($request));
    }

    public function store(StoreSystemSettingRequest $request): JsonResponse
    {
        $setting = $this->createSystemSettingAction->execute($request->validated());

        return response()->json([
            'message' => 'Configuracion creada correctamente.',
            'setting' => new SystemSettingResource($setting),
        ], 201);
    }

    public function show(SystemSetting $systemSetting): JsonResponse
    {
        $this->authorize('view', $systemSetting);

        return response()->json(['setting' => new SystemSettingResource($systemSetting->load(['creator', 'updater']))]);
    }

    public function update(UpdateSystemSettingRequest $request, SystemSetting $systemSetting): JsonResponse
    {
        $setting = $this->updateSystemSettingAction->execute($systemSetting, $request->validated());

        return response()->json([
            'message' => 'Configuracion actualizada correctamente.',
            'setting' => new SystemSettingResource($setting),
        ]);
    }

    public function destroy(SystemSetting $systemSetting): JsonResponse
    {
        $this->authorize('delete', $systemSetting);
        $this->deleteSystemSettingAction->execute($systemSetting);

        return response()->json(['message' => 'Configuracion eliminada correctamente.']);
    }

    public function restore(string $id): JsonResponse
    {
        $this->authorize('restore', new SystemSetting);
        $setting = $this->restoreSystemSettingAction->execute($id);

        return response()->json([
            'message' => 'Configuracion restaurada correctamente.',
            'setting' => new SystemSettingResource($setting),
        ]);
    }

    public function stats(): JsonResponse
    {
        $this->authorize('viewAny', SystemSetting::class);

        return response()->json($this->systemSettingService->getStats());
    }
}
