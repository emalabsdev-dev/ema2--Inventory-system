import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Boxes, Building2, Eye, Package, Pencil } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchWarehouseProduct } from '@/lib/api/warehouseProducts';
import WarehouseStockBadge from '@/components/warehouse-products/WarehouseStockBadge';
import WarehouseAvailabilityBadge from '@/components/warehouse-products/WarehouseAvailabilityBadge';

interface WarehouseProductPreviewPanelProps {
    stockId: string | null;
    onClose: () => void;
}

export default function WarehouseProductPreviewPanel({
    stockId,
    onClose,
}: WarehouseProductPreviewPanelProps) {
    const navigate = useNavigate();
    const { data: stock, isLoading } = useQuery({
        queryKey: ['warehouse-product', stockId],
        queryFn: () => fetchWarehouseProduct(stockId!),
        enabled: !!stockId,
    });

    if (!stockId)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona un registro
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en una fila para ver el stock por almacén
                    </p>
                </div>
            </div>
        );
    if (isLoading)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-5">
                <Skeleton className="h-6 w-40" />
                <Skeleton className="h-4 w-32" />
                <div className="grid grid-cols-2 gap-3">
                    <Skeleton className="h-16 rounded-lg" />
                    <Skeleton className="h-16 rounded-lg" />
                </div>
                {Array.from({ length: 4 }).map((_, index) => (
                    <Skeleton key={index} className="h-10 rounded-lg" />
                ))}
            </div>
        );
    if (!stock) return null;

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">{stock.product?.name}</h3>
                        <p className="text-sm text-muted-foreground font-mono">
                            {stock.product?.sku}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <div className="flex gap-2">
                    <WarehouseStockBadge
                        available={stock.available_quantity}
                        minimum={stock.minimum_stock}
                    />
                    <WarehouseAvailabilityBadge
                        available={stock.available_quantity}
                        reserved={stock.reserved_quantity}
                    />
                </div>
                <div className="grid grid-cols-2 gap-3">
                    <MiniCard label="Cantidad" value={stock.quantity} />
                    <MiniCard label="Disponible" value={stock.available_quantity} />
                    <MiniCard label="Reservado" value={stock.reserved_quantity} />
                    <MiniCard label="Mínimo" value={stock.minimum_stock} />
                </div>
                <div className="space-y-2">
                    <Field
                        icon={<Building2 className="h-4 w-4" />}
                        label="Almacén"
                        value={stock.warehouse?.name || '—'}
                    />
                    <Field
                        icon={<Boxes className="h-4 w-4" />}
                        label="Código almacén"
                        value={stock.warehouse?.code || '—'}
                    />
                    <Field
                        icon={<Package className="h-4 w-4" />}
                        label="Producto"
                        value={stock.product?.name || '—'}
                    />
                    <Field
                        icon={<Boxes className="h-4 w-4" />}
                        label="Stock máximo"
                        value={String(stock.maximum_stock)}
                    />
                </div>
            </div>
            <div className="p-4 border-t border-border/50 flex gap-2">
                <Button
                    className="flex-1"
                    variant="outline"
                    onClick={() => {
                        onClose();
                        navigate(`/warehouse-products/${stock.id}`);
                    }}
                >
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
                <Button
                    className="flex-1"
                    onClick={() => {
                        onClose();
                        navigate(`/warehouse-products/${stock.id}/edit`);
                    }}
                >
                    <Pencil className="h-4 w-4" />
                    Editar
                </Button>
            </div>
        </div>
    );
}

function MiniCard({ label, value }: { label: string; value: number }) {
    return (
        <div className="bg-muted/30 p-3 rounded-lg border border-border/30">
            <p className="text-xs text-muted-foreground mb-1">{label}</p>
            <p className="text-lg font-bold">{value}</p>
        </div>
    );
}

function Field({ icon, label, value }: { icon: React.ReactNode; label: string; value: string }) {
    return (
        <div className="flex items-start gap-3 p-2 rounded-lg hover:bg-muted/30 transition-colors">
            <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-muted text-muted-foreground shrink-0">
                {icon}
            </div>
            <div>
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium">{value}</p>
            </div>
        </div>
    );
}
