<?php

declare(strict_types=1);

namespace App\Http\Requests;

class UpdateTransferOrderRequest extends BaseTransferOrderRequest
{
    public function authorize(): bool
    {
        return ($this->user()?->can('transfers.edit') ?? false) || (($this->input('status') === 'approved') && ($this->user()?->can('transfers.approve') ?? false));
    }

    protected function isStore(): bool
    {
        return false;
    }
}
