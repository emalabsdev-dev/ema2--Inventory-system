import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchSupplier } from '@/lib/api/suppliers';
import {
    ArrowLeft,
    Pencil,
    Building2,
    User,
    Mail,
    Phone,
    MapPin,
    FileText,
    Hash,
    Globe,
    Calendar,
    DollarSign,
    Package,
} from 'lucide-react';

const statusConfig: Record<
    string,
    { variant: 'success' | 'warning' | 'destructive'; label: string }
> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
    blocked: { variant: 'destructive', label: 'Bloqueado' },
};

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

export default function SupplierShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle del Proveedor - InventoryPro';
    }, []);

    const { data: supplier, isLoading } = useQuery({
        queryKey: ['supplier', id],
        queryFn: () => fetchSupplier(id!),
        enabled: !!id,
    });

    const sc = supplier
        ? statusConfig[supplier.status] || { variant: 'success' as const, label: supplier.status }
        : null;

    if (isLoading) {
        return (
            <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
                <div className="flex items-center gap-4">
                    <Skeleton className="h-9 w-9 rounded-lg" />
                    <div>
                        <Skeleton className="h-6 w-48" />
                        <Skeleton className="h-4 w-32 mt-1" />
                    </div>
                </div>
                <Card>
                    <CardHeader>
                        <Skeleton className="h-5 w-32" />
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-2">
                            {Array.from({ length: 8 }).map((_, i) => (
                                <div key={i} className="flex items-center gap-3 p-3">
                                    <Skeleton variant="circular" className="h-9 w-9" />
                                    <div className="space-y-1">
                                        <Skeleton className="h-3 w-16" />
                                        <Skeleton className="h-4 w-32" />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </CardContent>
                </Card>
            </div>
        );
    }

    if (!supplier) {
        return (
            <div className="max-w-3xl mx-auto text-center py-20">
                <Package className="h-12 w-12 mx-auto text-muted-foreground/40 mb-4" />
                <h2 className="text-lg font-semibold">Proveedor no encontrado</h2>
                <p className="text-sm text-muted-foreground mt-1">
                    El proveedor que buscas no existe o fue eliminado.
                </p>
                <Button variant="outline" className="mt-4" onClick={() => navigate('/suppliers')}>
                    Volver a Proveedores
                </Button>
            </div>
        );
    }

    return (
        <div className="max-w-3xl mx-auto space-y-6 animate-fade-in">
            {/* Header */}
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/suppliers')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">
                                {supplier.company_name}
                            </h1>
                            {sc && (
                                <Badge variant={sc.variant} size="sm" dot>
                                    {sc.label}
                                </Badge>
                            )}
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">{supplier.email}</p>
                    </div>
                </div>
                <Button onClick={() => navigate(`/suppliers/${supplier.id}/edit`)}>
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>

            {/* Info Grid */}
            <Card>
                <CardHeader>
                    <CardTitle>Información del Proveedor</CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-1">
                        <InfoRow
                            icon={<Building2 className="h-4 w-4" />}
                            label="Nombre de Empresa"
                            value={supplier.company_name}
                        />
                        <InfoRow
                            icon={<User className="h-4 w-4" />}
                            label="Persona de Contacto"
                            value={supplier.contact_name}
                        />
                        <InfoRow
                            icon={<Mail className="h-4 w-4" />}
                            label="Email"
                            value={supplier.email}
                        />
                        <InfoRow
                            icon={<Phone className="h-4 w-4" />}
                            label="Teléfono"
                            value={supplier.phone}
                        />
                        {supplier.tax_id && (
                            <InfoRow
                                icon={<Hash className="h-4 w-4" />}
                                label="RUC / Tax ID"
                                value={supplier.tax_id}
                            />
                        )}
                        <InfoRow
                            icon={<DollarSign className="h-4 w-4" />}
                            label="Total Gastado"
                            value={
                                supplier.total_spent
                                    ? `$${supplier.total_spent.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`
                                    : '$0.00'
                            }
                        />
                        <InfoRow
                            icon={<Package className="h-4 w-4" />}
                            label="Órdenes Totales"
                            value={String(supplier.total_orders)}
                        />
                        {supplier.last_order_date && (
                            <InfoRow
                                icon={<Calendar className="h-4 w-4" />}
                                label="Última Compra"
                                value={new Date(supplier.last_order_date).toLocaleDateString(
                                    'es-ES',
                                    { year: 'numeric', month: 'long', day: 'numeric' },
                                )}
                            />
                        )}
                        {supplier.website && (
                            <InfoRow
                                icon={<Globe className="h-4 w-4" />}
                                label="Sitio Web"
                                value={supplier.website}
                            />
                        )}
                        <InfoRow
                            icon={<MapPin className="h-4 w-4" />}
                            label="Dirección"
                            value={[supplier.address, supplier.city, supplier.country]
                                .filter(Boolean)
                                .join(', ')}
                        />
                        <InfoRow
                            icon={<Calendar className="h-4 w-4" />}
                            label="Fecha de Registro"
                            value={
                                supplier.created_at
                                    ? new Date(supplier.created_at).toLocaleDateString('es-ES', {
                                          year: 'numeric',
                                          month: 'long',
                                          day: 'numeric',
                                          hour: '2-digit',
                                          minute: '2-digit',
                                      })
                                    : '—'
                            }
                        />
                    </div>
                </CardContent>
            </Card>

            {/* Notes */}
            {supplier.notes && (
                <Card>
                    <CardHeader>
                        <CardTitle>
                            <div className="flex items-center gap-2">
                                <FileText className="h-4 w-4 text-muted-foreground" />
                                Notas
                            </div>
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p className="text-sm whitespace-pre-wrap text-muted-foreground">
                            {supplier.notes}
                        </p>
                    </CardContent>
                </Card>
            )}
        </div>
    );
}
