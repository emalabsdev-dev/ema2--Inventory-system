import type { SystemSettingGroup, SystemSettingType } from '@/types';
import { settingGroupLabels } from '@/components/settings/SettingGroupBadge';

export const settingGroups: SystemSettingGroup[] = [
    'company',
    'inventory',
    'purchases',
    'sales',
    'transfers',
    'notifications',
    'dashboard',
    'reports',
    'audit',
    'system',
];
export const settingTypes: SystemSettingType[] = [
    'string',
    'integer',
    'decimal',
    'boolean',
    'json',
    'date',
    'time',
    'email',
    'url',
];

interface Props {
    group: string;
    type: string;
    isPublic: string;
    trashed: boolean;
    onGroupChange: (value: string) => void;
    onTypeChange: (value: string) => void;
    onIsPublicChange: (value: string) => void;
    onTrashedChange: (value: boolean) => void;
}

export default function SystemSettingFilters({
    group,
    type,
    isPublic,
    trashed,
    onGroupChange,
    onTypeChange,
    onIsPublicChange,
    onTrashedChange,
}: Props) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <div className="grid grid-cols-1 md:grid-cols-4 gap-3">
                <select
                    value={group}
                    onChange={(event) => onGroupChange(event.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todos los grupos</option>
                    {settingGroups.map((item) => (
                        <option key={item} value={item}>
                            {settingGroupLabels[item]}
                        </option>
                    ))}
                </select>
                <select
                    value={type}
                    onChange={(event) => onTypeChange(event.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todos los tipos</option>
                    {settingTypes.map((item) => (
                        <option key={item} value={item}>
                            {item}
                        </option>
                    ))}
                </select>
                <select
                    value={isPublic}
                    onChange={(event) => onIsPublicChange(event.target.value)}
                    className="h-10 rounded-lg border border-input bg-background px-3 text-sm"
                >
                    <option value="">Todas las visibilidades</option>
                    <option value="true">Publicas</option>
                    <option value="false">Privadas</option>
                </select>
                <label className="flex h-10 items-center gap-2 rounded-lg border border-input bg-background px-3 text-sm">
                    <input
                        type="checkbox"
                        checked={trashed}
                        onChange={(event) => onTrashedChange(event.target.checked)}
                        className="h-4 w-4 rounded border-border text-primary focus:ring-primary/20"
                    />
                    Ver eliminadas
                </label>
            </div>
        </div>
    );
}
