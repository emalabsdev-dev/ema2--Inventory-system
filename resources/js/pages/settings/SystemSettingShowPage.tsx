import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import SettingGroupBadge from '@/components/settings/SettingGroupBadge';
import SettingTypeBadge from '@/components/settings/SettingTypeBadge';
import { fetchSetting } from '@/lib/api/settings';
import { ArrowLeft, Pencil, Settings } from 'lucide-react';

export default function SystemSettingShowPage() {
    useEffect(() => {
        document.title = 'Detalle de Configuracion - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const { id } = useParams();
    const { data: setting, isLoading } = useQuery({
        queryKey: ['setting', id],
        queryFn: () => fetchSetting(id!),
        enabled: !!id,
    });

    if (isLoading)
        return (
            <div className="space-y-4">
                <Skeleton className="h-8 w-64" />
                <Skeleton className="h-48 rounded-xl" />
            </div>
        );
    if (!setting) return null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex items-center justify-between gap-4">
                <div>
                    <Button
                        variant="ghost"
                        size="sm"
                        onClick={() => navigate('/settings')}
                        className="mb-2"
                    >
                        <ArrowLeft className="h-4 w-4" />
                        Volver
                    </Button>
                    <h1 className="text-2xl font-bold tracking-tight font-mono">{setting.key}</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Configuracion funcional del negocio
                    </p>
                </div>
                {!setting.deleted_at && (
                    <Button onClick={() => navigate(`/settings/${setting.id}/edit`)}>
                        <Pencil className="h-4 w-4" />
                        Editar
                    </Button>
                )}
            </div>
            <div className="grid grid-cols-1 lg:grid-cols-4 gap-4">
                <Info label="Grupo" value={<SettingGroupBadge group={setting.group} />} />
                <Info label="Tipo" value={<SettingTypeBadge type={setting.type} />} />
                <Info label="Visibilidad" value={setting.is_public ? 'Publica' : 'Privada'} />
                <Info label="Estado" value={setting.deleted_at ? 'Eliminada' : 'Activa'} />
            </div>
            <div className="rounded-xl border border-border/50 bg-card p-5">
                <h2 className="text-sm font-semibold mb-3 flex items-center gap-2">
                    <Settings className="h-4 w-4 text-muted-foreground" />
                    Valor
                </h2>
                <pre className="rounded-lg bg-muted/40 border border-border/40 p-4 text-sm whitespace-pre-wrap break-words">
                    {formatValue(setting.value)}
                </pre>
            </div>
            <div className="rounded-xl border border-border/50 bg-card p-5">
                <h2 className="text-sm font-semibold mb-3">Descripcion</h2>
                <p className="text-sm text-muted-foreground">
                    {setting.description || 'Sin descripcion.'}
                </p>
            </div>
        </div>
    );
}

function formatValue(value: unknown): string {
    if (typeof value === 'boolean') return value ? 'true' : 'false';
    if (typeof value === 'string' || typeof value === 'number') return String(value);
    return JSON.stringify(value, null, 2);
}

function Info({ label, value }: { label: string; value: React.ReactNode }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-4">
            <p className="text-xs text-muted-foreground mb-1 uppercase tracking-wider">{label}</p>
            <div className="text-sm font-semibold break-words">{value}</div>
        </div>
    );
}
