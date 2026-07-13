<?php

declare(strict_types=1);

namespace App\Services\SystemSetting;

use App\Enums\SystemSettingTypeEnum;
use App\Models\SystemSetting;
use App\Services\Performance\CacheService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SystemSettingService
{
    private const CACHE_DOMAIN = 'settings';

    public function __construct(private readonly CacheService $cacheService) {}

    /** @return LengthAwarePaginator<int, SystemSetting> */
    public function listSettings(Request $request): LengthAwarePaginator
    {
        $parts = [
            'page' => $request->integer('page', 1),
            'per_page' => $request->integer('per_page', 15),
            'search' => $request->string('search')->toString(),
            'group' => $request->string('group')->toString(),
            'type' => $request->string('type')->toString(),
            'is_public' => $request->string('is_public')->toString(),
            'trashed' => $request->boolean('trashed'),
            'sort_by' => $request->string('sort_by', 'group')->toString(),
            'sort_dir' => $request->string('sort_dir', 'asc')->toString(),
        ];

        return $this->cacheService->remember(self::CACHE_DOMAIN, ['list' => $parts], 300, function () use ($request): LengthAwarePaginator {
            $sortBy = $request->string('sort_by', 'group')->toString();
            $sortDir = $request->string('sort_dir', 'asc')->toString() === 'desc' ? 'desc' : 'asc';
            $sortable = ['group', 'key', 'type', 'is_public', 'created_at', 'updated_at'];

            return SystemSetting::query()
                ->with(['creator', 'updater'])
                ->when($request->boolean('trashed'), fn ($query) => $query->onlyTrashed())
                ->when($request->filled('search'), function ($query) use ($request): void {
                    $search = $request->string('search')->toString();
                    $query->where(function ($sub) use ($search): void {
                        $sub->where('key', 'ilike', "%{$search}%")
                            ->orWhere('group', 'ilike', "%{$search}%")
                            ->orWhere('description', 'ilike', "%{$search}%");
                    });
                })
                ->when($request->filled('group'), fn ($query) => $query->where('group', $request->string('group')))
                ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
                ->when($request->filled('is_public'), fn ($query) => $query->where('is_public', $request->boolean('is_public')))
                ->orderBy(in_array($sortBy, $sortable, true) ? $sortBy : 'group', $sortDir)
                ->orderBy('key')
                ->paginate($request->integer('per_page', 15));
        });
    }

    /** @param array<string, mixed> $data */
    public function saveSetting(SystemSetting $setting, array $data): SystemSetting
    {
        return DB::transaction(function () use ($setting, $data): SystemSetting {
            $userId = Auth::id();
            $settingType = $setting->type;
            $type = $this->typeValue($data['type'] ?? (is_string($settingType) ? $settingType : $settingType->value));
            $settingGroup = $setting->group;

            $setting->fill([
                'group' => $data['group'] ?? (is_string($settingGroup) ? $settingGroup : $settingGroup->value),
                'key' => $data['key'] ?? $setting->key,
                'type' => $type,
                'value' => ['value' => $this->normalizeValue($data['value'] ?? $setting->typedValue(), $type)],
                'description' => $data['description'] ?? $setting->description,
                'is_public' => $data['is_public'] ?? $setting->is_public ?? false,
                'updated_by' => is_string($userId) ? $userId : null,
            ]);

            if (! $setting->exists && is_string($userId)) {
                $setting->created_by = $userId;
            }

            $setting->save();
            $this->invalidateCache();

            return $setting->fresh(['creator', 'updater']) ?? $setting;
        });
    }

    public function deleteSetting(SystemSetting $setting): void
    {
        $setting->delete();
        $this->invalidateCache();
    }

    public function restoreSetting(string $id): SystemSetting
    {
        $setting = SystemSetting::onlyTrashed()->findOrFail($id);
        $setting->restore();
        $this->invalidateCache();

        return $setting->fresh(['creator', 'updater']) ?? $setting;
    }

    /** @return array<string, mixed> */
    public function getStats(): array
    {
        return $this->cacheService->remember(self::CACHE_DOMAIN, ['stats' => true], 300, function (): array {
            return [
                'total' => SystemSetting::count(),
                'public' => SystemSetting::where('is_public', true)->count(),
                'private' => SystemSetting::where('is_public', false)->count(),
                'trashed' => SystemSetting::onlyTrashed()->count(),
                'by_group' => SystemSetting::query()->selectRaw('"group", COUNT(*) as total')->groupBy('group')->orderBy('group')->get(),
                'by_type' => SystemSetting::query()->selectRaw('type, COUNT(*) as total')->groupBy('type')->orderBy('type')->get(),
            ];
        });
    }

    /** @return array<string, array<string, mixed>> */
    public function cachedSettings(bool $publicOnly = false): array
    {
        return $this->cacheService->remember(self::CACHE_DOMAIN, ['public' => $publicOnly], 300, function () use ($publicOnly): array {
            $settings = SystemSetting::query()
                ->when($publicOnly, fn ($query) => $query->where('is_public', true))
                ->orderBy('group')
                ->orderBy('key')
                ->get();

            /** @var array<string, array<string, mixed>> $grouped */
            $grouped = [];
            foreach ($settings as $setting) {
                $settingGroup = $setting->group;
                $group = is_string($settingGroup) ? $settingGroup : $settingGroup->value;
                $grouped[$group][$setting->key] = $setting->typedValue();
            }

            return $grouped;
        });
    }

    public function invalidateCache(): void
    {
        $this->cacheService->invalidate(self::CACHE_DOMAIN);
    }

    private function typeValue(mixed $type): string
    {
        if ($type instanceof SystemSettingTypeEnum) {
            return $type->value;
        }

        return is_string($type) ? $type : SystemSettingTypeEnum::STRING->value;
    }

    private function normalizeValue(mixed $value, string $type): mixed
    {
        return match ($type) {
            SystemSettingTypeEnum::INTEGER->value => is_numeric($value) ? (int) $value : 0,
            SystemSettingTypeEnum::DECIMAL->value => is_numeric($value) ? (float) $value : 0.0,
            SystemSettingTypeEnum::BOOLEAN->value => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            SystemSettingTypeEnum::JSON->value => $value,
            default => is_scalar($value) ? (string) $value : null,
        };
    }
}
