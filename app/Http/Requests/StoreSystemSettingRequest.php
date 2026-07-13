<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\SystemSetting;

class StoreSystemSettingRequest extends BaseSystemSettingRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', SystemSetting::class) ?? false;
    }

    protected function isStore(): bool
    {
        return true;
    }
}
