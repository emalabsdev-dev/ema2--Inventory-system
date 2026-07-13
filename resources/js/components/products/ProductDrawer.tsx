import { useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import ProductStatusBadge from './ProductStatusBadge';
import { fetchProduct } from '@/lib/api/products';
import { Package, Pencil, X } from 'lucide-react';

interface ProductDrawerProps {
    productId: string | null;
    onClose: () => void;
    canEdit?: boolean;
}

export default function ProductDrawer({ productId, onClose, canEdit }: ProductDrawerProps) {
    const navigate = useNavigate();
    const { data: product, isLoading } = useQuery({
        queryKey: ['product', productId],
        queryFn: () => fetchProduct(productId!),
        enabled: !!productId,
    });

    useEffect(() => {
        const onKey = (event: KeyboardEvent) => {
            if (event.key === 'Escape') onClose();
        };
        document.addEventListener('keydown', onKey);
        return () => document.removeEventListener('keydown', onKey);
    }, [onClose]);

    if (!productId) return null;

    return (
        <div className="fixed inset-0 z-50 animate-fade-in">
            <div className="absolute inset-0 bg-black/20 backdrop-blur-sm" onClick={onClose} />
            <aside className="absolute right-0 top-0 h-full w-full max-w-md bg-card border-l border-border shadow-2xl animate-slide-up p-6 overflow-y-auto">
                <div className="flex items-center justify-between mb-6">
                    <h2 className="text-lg font-semibold">Vista rápida</h2>
                    <Button variant="ghost" size="icon-sm" onClick={onClose}>
                        <X className="h-4 w-4" />
                    </Button>
                </div>
                {isLoading || !product ? (
                    <div className="space-y-4">
                        <Skeleton className="h-16 w-16 rounded-xl" />
                        <Skeleton className="h-6 w-48" />
                        <Skeleton className="h-32 w-full" />
                    </div>
                ) : (
                    <div className="space-y-6">
                        <div className="flex items-start gap-4">
                            <div className="flex h-14 w-14 items-center justify-center rounded-xl bg-primary/10 text-primary">
                                <Package className="h-7 w-7" />
                            </div>
                            <div className="min-w-0">
                                <h3 className="text-xl font-bold truncate">{product.name}</h3>
                                <p className="text-sm text-muted-foreground">SKU: {product.sku}</p>
                                <div className="mt-2">
                                    <ProductStatusBadge status={product.status} />
                                </div>
                            </div>
                        </div>
                        <div className="grid grid-cols-2 gap-3">
                            <Info label="Marca" value={product.brand} />
                            <Info label="Categoría" value={product.category?.name} />
                            <Info
                                label="Stock"
                                value={`${product.current_stock} ${product.unit}`}
                            />
                            <Info label="Precio" value={`$${product.price.toFixed(2)}`} />
                        </div>
                        {product.description && (
                            <p className="text-sm text-muted-foreground whitespace-pre-wrap">
                                {product.description}
                            </p>
                        )}
                        {canEdit && (
                            <Button
                                className="w-full"
                                onClick={() => {
                                    onClose();
                                    navigate(`/products/${product.id}/edit`);
                                }}
                            >
                                <Pencil className="h-4 w-4" />
                                Editar Producto
                            </Button>
                        )}
                    </div>
                )}
            </aside>
        </div>
    );
}

function Info({ label, value }: { label: string; value?: string | number | null }) {
    return (
        <div className="rounded-lg border border-border/50 bg-muted/20 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className="text-sm font-semibold mt-0.5">{value || '—'}</p>
        </div>
    );
}
