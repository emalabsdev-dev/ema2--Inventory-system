import { useEffect } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import ProductStatusBadge from '@/components/products/ProductStatusBadge';
import { fetchProduct } from '@/lib/api/products';
import {
    ArrowLeft,
    Barcode,
    Boxes,
    Calendar,
    DollarSign,
    Package,
    Pencil,
    Tag,
} from 'lucide-react';

export default function ProductShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    useEffect(() => {
        document.title = 'Detalle de Producto - InventoryPro';
    }, []);
    const { data: product, isLoading } = useQuery({
        queryKey: ['product', id],
        queryFn: () => fetchProduct(id!),
        enabled: !!id,
    });
    const money = (value: number) =>
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    if (isLoading)
        return (
            <div className="max-w-4xl mx-auto space-y-6">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-80 w-full" />
            </div>
        );
    if (!product)
        return (
            <div className="text-center py-20">
                <Package className="h-12 w-12 mx-auto text-muted-foreground/40" />
                <h2 className="mt-4 font-semibold">Producto no encontrado</h2>
            </div>
        );

    return (
        <div className="max-w-4xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate('/products')}>
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <div className="flex items-center gap-3">
                            <h1 className="text-2xl font-bold tracking-tight">{product.name}</h1>
                            <ProductStatusBadge status={product.status} />
                        </div>
                        <p className="text-muted-foreground text-sm mt-1">SKU: {product.sku}</p>
                    </div>
                </div>
                <Button onClick={() => navigate(`/products/${product.id}/edit`)}>
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
            <div className="grid gap-6 lg:grid-cols-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Información General</CardTitle>
                    </CardHeader>
                    <CardContent className="grid gap-2">
                        <Info
                            icon={<Package className="h-4 w-4" />}
                            label="Producto"
                            value={product.name}
                        />
                        <Info icon={<Tag className="h-4 w-4" />} label="SKU" value={product.sku} />
                        <Info
                            icon={<Barcode className="h-4 w-4" />}
                            label="Código de barras"
                            value={product.barcode}
                        />
                        <Info
                            icon={<Boxes className="h-4 w-4" />}
                            label="Marca"
                            value={product.brand}
                        />
                        <Info
                            icon={<Tag className="h-4 w-4" />}
                            label="Categoría"
                            value={product.category?.name}
                        />
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Stock y Precios</CardTitle>
                    </CardHeader>
                    <CardContent className="grid gap-2">
                        <Info
                            icon={<DollarSign className="h-4 w-4" />}
                            label="Costo"
                            value={money(product.cost)}
                        />
                        <Info
                            icon={<DollarSign className="h-4 w-4" />}
                            label="Precio"
                            value={money(product.price)}
                        />
                        <Info
                            icon={<DollarSign className="h-4 w-4" />}
                            label="IVA"
                            value={`${product.tax_rate}%`}
                        />
                        <Info
                            icon={<Boxes className="h-4 w-4" />}
                            label="Stock"
                            value={`${product.current_stock} ${product.unit}`}
                        />
                        <Info
                            icon={<Boxes className="h-4 w-4" />}
                            label="Mín/Máx"
                            value={`${product.stock_min} / ${product.stock_max}`}
                        />
                    </CardContent>
                </Card>
            </div>
            {product.description && (
                <Card>
                    <CardHeader>
                        <CardTitle>Descripción</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p className="text-sm text-muted-foreground whitespace-pre-wrap">
                            {product.description}
                        </p>
                    </CardContent>
                </Card>
            )}
            <Card>
                <CardHeader>
                    <CardTitle>Historial</CardTitle>
                </CardHeader>
                <CardContent>
                    <div className="space-y-3">
                        {product.history.length === 0 ? (
                            <p className="text-sm text-muted-foreground">
                                Sin historial registrado.
                            </p>
                        ) : (
                            product.history.map((event, index) => (
                                <div key={`${event.event}-${index}`} className="flex gap-3">
                                    <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                        <Calendar className="h-4 w-4" />
                                    </div>
                                    <div>
                                        <p className="text-sm font-medium">{event.label}</p>
                                        <p className="text-xs text-muted-foreground">
                                            {new Date(event.at).toLocaleString('es-ES')}
                                        </p>
                                    </div>
                                </div>
                            ))
                        )}
                    </div>
                </CardContent>
            </Card>
        </div>
    );
}

function Info({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value?: string | null;
}) {
    return (
        <div className="flex items-start gap-3 p-3 rounded-lg hover:bg-muted/30 transition-colors">
            <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-muted text-muted-foreground">
                {icon}
            </div>
            <div>
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium mt-0.5">{value || '—'}</p>
            </div>
        </div>
    );
}
