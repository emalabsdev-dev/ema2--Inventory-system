import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { fetchSetting } from '@/lib/api/settings';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import SettingGroupBadge from '@/components/settings/SettingGroupBadge';
import SettingTypeBadge from '@/components/settings/SettingTypeBadge';
import { Settings } from 'lucide-react';

export default function SystemSettingPreviewPanel({
    settingId,
    onClose,
}: {
    settingId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data: setting, isLoading } = useQuery({
        queryKey: ['setting', settingId],
        queryFn: () => fetchSetting(settingId!),
        enabled: !!settingId,
    });

    if (!settingId) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <Settings className="h-8 w-8 text-muted-foreground/40 mx-auto mb-3" />
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona una configuracion
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en un registro para ver el detalle
                    </p>
                </div>
            </div>
        );
    }

    if (isLoading) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-4">
                <Skeleton className="h-6 w-48" />
                <Skeleton className="h-4 w-64" />
                <Skeleton className="h-32 rounded-lg" />
            </div>
        );
    }

    if (!setting) return null;

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold font-mono">{setting.key}</h3>
                        <p className="text-sm text-muted-foreground">
                            {setting.is_public ? 'Publica' : 'Privada'}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <div className="flex items-center gap-2">
                    <SettingGroupBadge group={setting.group} />
                    <SettingTypeBadge type={setting.type} />
                </div>
                <Info label="Valor" value={formatValue(setting.value)} />
                <Info label="Descripcion" value={setting.description || 'Sin descripcion'} />
                <div className="grid grid-cols-2 gap-3">
                    <Info
                        label="Creada"
                        value={new Date(setting.created_at).toLocaleDateString('es-ES')}
                    />
                    <Info
                        label="Actualizada"
                        value={new Date(setting.updated_at).toLocaleDateString('es-ES')}
                    />
                </div>
            </div>
            <div className="p-4 border-t border-border/50 space-y-2">
                <Button
                    className="w-full"
                    onClick={() => {
                        onClose();
                        navigate(`/settings/${setting.id}`);
                    }}
                >
                    Ver detalle completo
                </Button>
                {!setting.deleted_at && (
                    <Button
                        className="w-full"
                        variant="outline"
                        onClick={() => {
                            onClose();
                            navigate(`/settings/${setting.id}/edit`);
                        }}
                    >
                        Editar configuracion
                    </Button>
                )}
            </div>
        </div>
    );
}

function formatValue(value: unknown): string {
    if (typeof value === 'boolean') return value ? 'true' : 'false';
    if (typeof value === 'string' || typeof value === 'number') return String(value);
    return JSON.stringify(value, null, 2);
}

function Info({ label, value }: { label: string; value: string }) {
    return (
        <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
            <p className="text-xs text-muted-foreground mb-1">{label}</p>
            <pre className="text-sm font-semibold whitespace-pre-wrap break-words font-sans">
                {value}
            </pre>
        </div>
    );
}
