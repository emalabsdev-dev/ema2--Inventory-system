import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ArrowLeft, Boxes, Calendar, FileText, Package, User, Warehouse } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchInventoryMovement } from '@/lib/api/inventoryMovements';
import MovementTypeBadge from '@/components/inventory-movements/MovementTypeBadge';

export default function InventoryMovementShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle de Movimiento - InventoryPro';
    }, []);
    const { data: movement, isLoading } = useQuery({
        queryKey: ['inventory-movement', id],
        queryFn: () => fetchInventoryMovement(id!),
        enabled: !!id,
    });
    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-52 rounded-xl" />
            </div>
        );
    if (!movement)
        return (
            <div className="max-w-4xl mx-auto text-center py-20">
                <Boxes className="h-12 w-12 mx-auto text-muted-foreground/40 mb-4" />
                <h2 className="text-lg font-semibold">Movimiento no encontrado</h2>
                <Button
                    variant="outline"
                    className="mt-4"
                    onClick={() => navigate('/inventory-movements')}
                >
                    Volver
                </Button>
            </div>
        );
    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex items-center gap-4">
                <Button
                    variant="ghost"
                    size="icon"
                    onClick={() => navigate('/inventory-movements')}
                >
                    <ArrowLeft className="h-5 w-5" />
                </Button>
                <div>
                    <div className="flex items-center gap-3">
                        <h1 className="text-2xl font-bold tracking-tight">
                            Movimiento de Inventario
                        </h1>
                        <MovementTypeBadge type={movement.movement_type} />
                    </div>
                    <p className="text-muted-foreground text-sm mt-1">
                        Registro inmutable de auditoría
                    </p>
                </div>
            </div>
            <div className="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Auditoría</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-1">
                            <InfoRow
                                icon={<Calendar className="h-4 w-4" />}
                                label="Fecha y hora"
                                value={new Date(movement.created_at).toLocaleString('es-ES')}
                            />
                            <InfoRow
                                icon={<User className="h-4 w-4" />}
                                label="Usuario"
                                value={movement.user?.name || '—'}
                            />
                            <InfoRow
                                icon={<Package className="h-4 w-4" />}
                                label="Producto"
                                value={movement.product?.name || '—'}
                            />
                            <InfoRow
                                icon={<Warehouse className="h-4 w-4" />}
                                label="Almacén"
                                value={movement.warehouse?.name || '—'}
                            />
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Stock</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-3 gap-3">
                            <Mini label="Antes" value={movement.stock_before} />
                            <Mini label="Cantidad" value={movement.quantity} />
                            <Mini label="Después" value={movement.stock_after} />
                        </div>
                        <div className="mt-4 space-y-1">
                            <InfoRow
                                icon={<Boxes className="h-4 w-4" />}
                                label="Referencia"
                                value={movement.reference_type || '—'}
                            />
                            <InfoRow
                                icon={<FileText className="h-4 w-4" />}
                                label="Observaciones"
                                value={movement.notes || '—'}
                            />
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    );
}

function InfoRow({ icon, label, value }: { icon: React.ReactNode; label: string; value: string }) {
    return (
        <div className="flex items-start gap-3 p-3 rounded-lg hover:bg-muted/30 transition-colors">
            <div className="flex items-center justify-center w-9 h-9 rounded-lg bg-muted text-muted-foreground shrink-0">
                {icon}
            </div>
            <div>
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium mt-0.5">{value}</p>
            </div>
        </div>
    );
}
function Mini({ label, value }: { label: string; value: number }) {
    return (
        <div className="rounded-lg border border-border/50 bg-muted/20 p-4 text-center">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-1">{value}</p>
        </div>
    );
}
