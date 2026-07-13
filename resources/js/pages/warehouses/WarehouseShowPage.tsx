import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import {
    ArrowLeft,
    Building2,
    Calendar,
    FileText,
    Hash,
    Mail,
    MapPin,
    Pencil,
    Phone,
    Star,
    User,
    Warehouse as WarehouseIcon,
} from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { Badge } from '@/components/ui/badge';
import WarehouseStatusBadge from '@/components/warehouses/WarehouseStatusBadge';
import { fetchWarehouse } from '@/lib/api/warehouses';

export default function WarehouseShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle de Almacén - InventoryPro';
    }, []);
    const { data: warehouse, isLoading } = useQuery({
        queryKey: ['warehouse', id],
        queryFn: () => fetchWarehouse(id!),
        enabled: !!id,
    });

    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
                <Skeleton className="h-10 w-64" />
                <Card>
                    <CardHeader>
                        <Skeleton className="h-5 w-32" />
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-2">
                            {Array.from({ length: 8 }).map((_, index) => (
                                <Skeleton key={index} className="h-14 rounded-lg" />
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        );

    if (!warehouse)
        return (
            <div className="max-w-4xl mx-auto text-center py-20">
                <WarehouseIcon className="h-12 w-12 mx-auto text-muted-foreground/40 mb-4" />
                <h2 className="text-lg font-semibold">Almacén no encontrado</h2>
                <p className="text-sm text-muted-foreground mt-1">
                    El almacén que buscas no existe o fue eliminado.
                </p>
                <Button variant="outline" className="mt-4" onClick={() => navigate('/warehouses')}>
                    Volver a Almacenes
                </Button>
            </div>
        );

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/warehouses')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">{warehouse.name}</h1>
                            <WarehouseStatusBadge status={warehouse.status} />
                            {warehouse.is_main && (
                                <Badge variant="info" size="sm">
                                    Principal
                                </Badge>
                            )}
                        </div>
                        <p className="text-muted-foreground text-sm mt-1 font-mono">
                            {warehouse.code}
                        </p>
                    </div>
                </div>
                <Button onClick={() => navigate(`/warehouses/${warehouse.id}/edit`)}>
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
            <div className="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Información General</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 gap-1">
                            <InfoRow
                                icon={<Building2 className="h-4 w-4" />}
                                label="Nombre"
                                value={warehouse.name}
                            />
                            <InfoRow
                                icon={<Hash className="h-4 w-4" />}
                                label="Código"
                                value={warehouse.code}
                            />
                            <InfoRow
                                icon={<User className="h-4 w-4" />}
                                label="Responsable"
                                value={warehouse.manager}
                            />
                            {warehouse.is_main && (
                                <InfoRow
                                    icon={<Star className="h-4 w-4" />}
                                    label="Almacén principal"
                                    value="Sí"
                                />
                            )}
                            <InfoRow
                                icon={<Calendar className="h-4 w-4" />}
                                label="Registrado"
                                value={new Date(warehouse.created_at).toLocaleDateString('es-ES', {
                                    year: 'numeric',
                                    month: 'long',
                                    day: 'numeric',
                                })}
                            />
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Contacto y Ubicación</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 gap-1">
                            <InfoRow
                                icon={<Mail className="h-4 w-4" />}
                                label="Email"
                                value={warehouse.email}
                            />
                            <InfoRow
                                icon={<Phone className="h-4 w-4" />}
                                label="Teléfono"
                                value={warehouse.phone}
                            />
                            <InfoRow
                                icon={<MapPin className="h-4 w-4" />}
                                label="Dirección"
                                value={warehouse.address}
                            />
                            <InfoRow
                                icon={<MapPin className="h-4 w-4" />}
                                label="Ciudad / Estado"
                                value={[warehouse.city, warehouse.state].filter(Boolean).join(', ')}
                            />
                            <InfoRow
                                icon={<MapPin className="h-4 w-4" />}
                                label="País"
                                value={warehouse.country}
                            />
                        </div>
                    </CardContent>
                </Card>
            </div>
            {warehouse.description && (
                <Card>
                    <CardHeader>
                        <CardTitle>
                            <div className="flex items-center gap-2">
                                <FileText className="h-4 w-4 text-muted-foreground" />
                                Descripción
                            </div>
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p className="text-sm whitespace-pre-wrap text-muted-foreground">
                            {warehouse.description}
                        </p>
                    </CardContent>
                </Card>
            )}
        </div>
    );
}

function InfoRow({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | null;
}) {
    return (
        <div className="flex items-start gap-3 p-3 rounded-lg hover:bg-muted/30 transition-colors">
            <div className="flex items-center justify-center w-9 h-9 rounded-lg bg-muted text-muted-foreground shrink-0">
                {icon}
            </div>
            <div>
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium mt-0.5">{value || '—'}</p>
            </div>
        </div>
    );
}
