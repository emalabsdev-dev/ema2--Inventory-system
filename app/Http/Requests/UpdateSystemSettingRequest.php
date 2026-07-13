<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\SystemSetting;

class UpdateSystemSettingRequest extends BaseSystemSettingRequest
{
    public function authorize(): bool
    {
        $setting = $this->route('systemSetting');

        return $setting instanceof SystemSetting && ($this->user()?->can('update', $setting) ?? false);
    }

    protected function isStore(): bool
    {
        return false;
    }
}
