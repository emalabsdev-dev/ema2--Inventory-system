<?php

declare(strict_types=1);

namespace App\Actions\SystemSetting;

use App\Models\SystemSetting;
use App\Services\SystemSetting\SystemSettingService;

class RestoreSystemSettingAction
{
    public function __construct(private readonly SystemSettingService $systemSettingService) {}

    public function execute(string $id): SystemSetting
    {
        return $this->systemSettingService->restoreSetting($id);
    }
}
