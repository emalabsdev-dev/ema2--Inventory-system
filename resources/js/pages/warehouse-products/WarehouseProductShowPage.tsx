import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ArrowLeft, Boxes, Building2, Package, Pencil, Warehouse } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchWarehouseProduct } from '@/lib/api/warehouseProducts';
import WarehouseStockBadge from '@/components/warehouse-products/WarehouseStockBadge';
import WarehouseAvailabilityBadge from '@/components/warehouse-products/WarehouseAvailabilityBadge';

export default function WarehouseProductShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle Stock por Almacén - InventoryPro';
    }, []);
    const { data: stock, isLoading } = useQuery({
        queryKey: ['warehouse-product', id],
        queryFn: () => fetchWarehouseProduct(id!),
        enabled: !!id,
    });
    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-52 rounded-xl" />
            </div>
        );
    if (!stock)
        return (
            <div className="max-w-4xl mx-auto text-center py-20">
                <Warehouse className="h-12 w-12 mx-auto text-muted-foreground/40 mb-4" />
                <h2 className="text-lg font-semibold">Registro no encontrado</h2>
                <Button
                    variant="outline"
                    className="mt-4"
                    onClick={() => navigate('/warehouse-products')}
                >
                    Volver
                </Button>
            </div>
        );
    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={() => navigate('/warehouse-products')}
                    >
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">
                                {stock.product?.name}
                            </h1>
                            <WarehouseStockBadge
                                available={stock.available_quantity}
                                minimum={stock.minimum_stock}
                            />
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">
                            {stock.warehouse?.name}
                        </p>
                    </div>
                </div>
                <Button onClick={() => navigate(`/warehouse-products/${stock.id}/edit`)}>
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
            <div className="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Producto y Almacén</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="space-y-1">
                            <InfoRow
                                icon={<Package className="h-4 w-4" />}
                                label="Producto"
                                value={stock.product?.name || '—'}
                            />
                            <InfoRow
                                icon={<Boxes className="h-4 w-4" />}
                                label="SKU"
                                value={stock.product?.sku || '—'}
                            />
                            <InfoRow
                                icon={<Building2 className="h-4 w-4" />}
                                label="Almacén"
                                value={stock.warehouse?.name || '—'}
                            />
                            <InfoRow
                                icon={<Warehouse className="h-4 w-4" />}
                                label="Código almacén"
                                value={stock.warehouse?.code || '—'}
                            />
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Cantidades</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div className="grid grid-cols-2 gap-3">
                            <Mini label="Cantidad" value={stock.quantity} />
                            <Mini label="Disponible" value={stock.available_quantity} />
                            <Mini label="Reservado" value={stock.reserved_quantity} />
                            <Mini label="Mínimo" value={stock.minimum_stock} />
                            <Mini label="Máximo" value={stock.maximum_stock} />
                        </div>
                        <div className="mt-4">
                            <WarehouseAvailabilityBadge
                                available={stock.available_quantity}
                                reserved={stock.reserved_quantity}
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
        <div className="rounded-lg border border-border/50 bg-muted/20 p-4">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className="text-2xl font-bold mt-1">{value}</p>
        </div>
    );
}
