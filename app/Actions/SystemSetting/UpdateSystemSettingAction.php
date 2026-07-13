<?php

declare(strict_types=1);

namespace App\Actions\SystemSetting;

use App\Models\SystemSetting;
use App\Services\SystemSetting\SystemSettingService;

class UpdateSystemSettingAction
{
    public function __construct(private readonly SystemSettingService $systemSettingService) {}

    /** @param array<string, mixed> $data */
    public function execute(SystemSetting $systemSetting, array $data): SystemSetting
    {
        return $this->systemSettingService->saveSetting($systemSetting, $data);
    }
}
