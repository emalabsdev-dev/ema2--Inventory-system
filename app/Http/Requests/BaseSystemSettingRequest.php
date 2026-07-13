<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SystemSettingGroupEnum;
use App\Enums\SystemSettingTypeEnum;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class BaseSystemSettingRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $required = $this->isStore() ? 'required' : 'sometimes';

        return [
            'group' => [$required, Rule::enum(SystemSettingGroupEnum::class)],
            'key' => [$required, 'string', 'max:120', 'regex:/^[a-z0-9_\-\.]+$/', Rule::unique('system_settings')->where(function (Builder $query): void {
                $query->where('group', $this->string('group')->toString());
            })->ignore($this->route('systemSetting'))],
            'value' => [$required, 'nullable'],
            'type' => [$required, Rule::enum(SystemSettingTypeEnum::class)],
            'description' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'is_public' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->filled('type') || ! $this->exists('value')) {
                return;
            }

            $type = $this->string('type')->toString();
            $value = $this->input('value');

            if ($type === SystemSettingTypeEnum::INTEGER->value && filter_var($value, FILTER_VALIDATE_INT) === false) {
                $validator->errors()->add('value', 'El valor debe ser un entero.');
            }

            if ($type === SystemSettingTypeEnum::DECIMAL->value && ! is_numeric($value)) {
                $validator->errors()->add('value', 'El valor debe ser decimal.');
            }

            if ($type === SystemSettingTypeEnum::BOOLEAN->value && ! is_bool($value) && filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === null) {
                $validator->errors()->add('value', 'El valor debe ser booleano.');
            }

            if ($type === SystemSettingTypeEnum::JSON->value && ! is_array($value) && ! is_object($value)) {
                $validator->errors()->add('value', 'El valor debe ser JSON valido.');
            }

            if ($type === SystemSettingTypeEnum::EMAIL->value && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $validator->errors()->add('value', 'El valor debe ser un email valido.');
            }

            if ($type === SystemSettingTypeEnum::URL->value && ! filter_var($value, FILTER_VALIDATE_URL)) {
                $validator->errors()->add('value', 'El valor debe ser una URL valida.');
            }
        });
    }

    abstract protected function isStore(): bool;
}
