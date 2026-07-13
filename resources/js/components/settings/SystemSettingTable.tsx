import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SettingGroupBadge from '@/components/settings/SettingGroupBadge';
import SettingTypeBadge from '@/components/settings/SettingTypeBadge';
import type { SystemSetting } from '@/types';
import { Pencil, RotateCcw, Trash2 } from 'lucide-react';

interface Props {
    settings: SystemSetting[];
    loading: boolean;
    sortBy: string;
    sortDir: 'asc' | 'desc';
    onSort: (key: string) => void;
    onPreview: (id: string) => void;
    onDetail: (id: string) => void;
    onEdit: (id: string) => void;
    onDelete: (id: string) => void;
    onRestore: (id: string) => void;
}

export default function SystemSettingTable({
    settings,
    loading,
    sortBy,
    sortDir,
    onSort,
    onPreview,
    onDetail,
    onEdit,
    onDelete,
    onRestore,
}: Props) {
    const columns: Column<SystemSetting>[] = [
        {
            key: 'key',
            header: 'Clave',
            sortable: true,
            render: (setting) => (
                <div>
                    <p className="text-sm font-semibold font-mono">{setting.key}</p>
                    {setting.description && (
                        <p className="text-xs text-muted-foreground truncate max-w-[320px]">
                            {setting.description}
                        </p>
                    )}
                </div>
            ),
        },
        {
            key: 'group',
            header: 'Grupo',
            sortable: true,
            render: (setting) => <SettingGroupBadge group={setting.group} />,
        },
        {
            key: 'type',
            header: 'Tipo',
            sortable: true,
            render: (setting) => <SettingTypeBadge type={setting.type} />,
        },
        {
            key: 'is_public',
            header: 'Visibilidad',
            sortable: true,
            render: (setting) => (
                <span className="text-sm">{setting.is_public ? 'Publica' : 'Privada'}</span>
            ),
        },
        {
            key: 'updated_at',
            header: 'Actualizada',
            sortable: true,
            hideOnMobile: true,
            render: (setting) => (
                <span className="text-sm text-muted-foreground">
                    {new Date(setting.updated_at).toLocaleDateString('es-ES')}
                </span>
            ),
        },
    ];

    return (
        <DataTable
            columns={columns}
            data={settings}
            loading={loading}
            emptyTitle="Sin configuraciones"
            emptyDescription="Las configuraciones funcionales del negocio apareceran aqui."
            getRowId={(setting) => setting.id}
            sortBy={sortBy}
            sortDir={sortDir}
            onSort={onSort}
            onRowClick={(setting) => onPreview(setting.id)}
            rows={8}
            actions={(setting) => (
                <div className="flex items-center justify-end gap-1">
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={(event) => {
                            event.stopPropagation();
                            onDetail(setting.id);
                        }}
                    >
                        Detalle
                    </Button>
                    {!setting.deleted_at && (
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={(event) => {
                                event.stopPropagation();
                                onEdit(setting.id);
                            }}
                        >
                            <Pencil className="h-4 w-4" />
                        </Button>
                    )}
                    {setting.deleted_at ? (
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={(event) => {
                                event.stopPropagation();
                                onRestore(setting.id);
                            }}
                        >
                            <RotateCcw className="h-4 w-4" />
                        </Button>
                    ) : (
                        <Button
                            variant="ghost"
                            size="sm"
                            onClick={(event) => {
                                event.stopPropagation();
                                onDelete(setting.id);
                            }}
                        >
                            <Trash2 className="h-4 w-4" />
                        </Button>
                    )}
                </div>
            )}
        />
    );
}
