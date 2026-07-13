<?php

declare(strict_types=1);

namespace App\Actions\SystemSetting;

use App\Models\SystemSetting;
use App\Services\SystemSetting\SystemSettingService;

class DeleteSystemSettingAction
{
    public function __construct(private readonly SystemSettingService $systemSettingService) {}

    public function execute(SystemSetting $systemSetting): void
    {
        $this->systemSettingService->deleteSetting($systemSetting);
    }
}
