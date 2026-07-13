<?php

declare(strict_types=1);

namespace App\Actions\SystemSetting;

use App\Models\SystemSetting;
use App\Services\SystemSetting\SystemSettingService;

class CreateSystemSettingAction
{
    public function __construct(private readonly SystemSettingService $systemSettingService) {}

    /** @param array<string, mixed> $data */
    public function execute(array $data): SystemSetting
    {
        return $this->systemSettingService->saveSetting(new SystemSetting, $data);
    }
}
