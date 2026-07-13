import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Building2, Calendar, Eye, Mail, MapPin, Pencil, Phone, Star, User } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchWarehouse } from '@/lib/api/warehouses';
import WarehouseStatusBadge from '@/components/warehouses/WarehouseStatusBadge';

interface WarehousePreviewPanelProps {
    warehouseId: string | null;
    onClose: () => void;
}

function Field({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | null;
}) {
    return (
        <div className="flex items-start gap-3 p-2 rounded-lg hover:bg-muted/30 transition-colors">
            <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-muted text-muted-foreground shrink-0">
                {icon}
            </div>
            <div className="min-w-0">
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium break-words">{value || '—'}</p>
            </div>
        </div>
    );
}

export default function WarehousePreviewPanel({
    warehouseId,
    onClose,
}: WarehousePreviewPanelProps) {
    const navigate = useNavigate();
    const { data: warehouse, isLoading } = useQuery({
        queryKey: ['warehouse', warehouseId],
        queryFn: () => fetchWarehouse(warehouseId!),
        enabled: !!warehouseId,
    });

    if (!warehouseId) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona un almacén
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en un almacén para ver sus detalles
                    </p>
                </div>
            </div>
        );
    }

    if (isLoading) {
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-5">
                <Skeleton className="h-6 w-40" />
                <Skeleton className="h-4 w-24" />
                <div className="grid grid-cols-2 gap-3">
                    <Skeleton className="h-16 rounded-lg" />
                    <Skeleton className="h-16 rounded-lg" />
                </div>
                {Array.from({ length: 5 }).map((_, index) => (
                    <Skeleton key={index} className="h-10 rounded-lg" />
                ))}
            </div>
        );
    }

    if (!warehouse) return null;

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <div className="flex items-center gap-2">
                            <h3 className="text-lg font-semibold">{warehouse.name}</h3>
                            {warehouse.is_main && (
                                <Badge variant="info" size="sm">
                                    Principal
                                </Badge>
                            )}
                        </div>
                        <p className="text-sm text-muted-foreground font-mono">{warehouse.code}</p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>

                <div className="grid grid-cols-2 gap-3">
                    <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
                        <p className="text-xs text-muted-foreground mb-1">Estado</p>
                        <WarehouseStatusBadge status={warehouse.status} />
                    </div>
                    <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
                        <p className="text-xs text-muted-foreground mb-1">Registrado</p>
                        <p className="text-sm font-semibold">
                            {new Date(warehouse.created_at).toLocaleDateString('es-ES')}
                        </p>
                    </div>
                </div>

                <div className="space-y-2">
                    <Field
                        icon={<User className="h-4 w-4" />}
                        label="Responsable"
                        value={warehouse.manager}
                    />
                    <Field
                        icon={<Mail className="h-4 w-4" />}
                        label="Email"
                        value={warehouse.email}
                    />
                    <Field
                        icon={<Phone className="h-4 w-4" />}
                        label="Teléfono"
                        value={warehouse.phone}
                    />
                    <Field
                        icon={<MapPin className="h-4 w-4" />}
                        label="Ubicación"
                        value={[
                            warehouse.address,
                            warehouse.city,
                            warehouse.state,
                            warehouse.country,
                        ]
                            .filter(Boolean)
                            .join(', ')}
                    />
                    <Field
                        icon={<Building2 className="h-4 w-4" />}
                        label="Descripción"
                        value={warehouse.description}
                    />
                    <Field
                        icon={<Calendar className="h-4 w-4" />}
                        label="Última actualización"
                        value={new Date(warehouse.updated_at).toLocaleDateString('es-ES', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                        })}
                    />
                    {warehouse.is_main && (
                        <Field
                            icon={<Star className="h-4 w-4" />}
                            label="Almacén principal"
                            value="Sí"
                        />
                    )}
                </div>
            </div>

            <div className="p-4 border-t border-border/50 flex gap-2">
                <Button
                    className="flex-1"
                    variant="outline"
                    onClick={() => {
                        onClose();
                        navigate(`/warehouses/${warehouse.id}`);
                    }}
                >
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
                <Button
                    className="flex-1"
                    onClick={() => {
                        onClose();
                        navigate(`/warehouses/${warehouse.id}/edit`);
                    }}
                >
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
        </div>
    );
}
