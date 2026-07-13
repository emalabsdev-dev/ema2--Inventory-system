import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Boxes, Calendar, Eye, FileText, Sigma, User, Warehouse } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchStockCount } from '@/lib/api/stockCounts';
import StockCountStatusBadge from '@/components/stock-counts/StockCountStatusBadge';

export default function StockCountPreviewPanel({
    stockCountId,
    onClose,
}: {
    stockCountId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data: stockCount, isLoading } = useQuery({
        queryKey: ['stock-count', stockCountId],
        queryFn: () => fetchStockCount(stockCountId!),
        enabled: !!stockCountId,
    });
    if (!stockCountId)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona un conteo
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en una fila para ver detalles
                    </p>
                </div>
            </div>
        );
    if (isLoading || !stockCount)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-5">
                <Skeleton className="h-6 w-40" />
                <Skeleton className="h-20 rounded-lg" />
            </div>
        );
    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">{stockCount.number}</h3>
                        <p className="text-sm text-muted-foreground">
                            {new Date(stockCount.created_at).toLocaleString('es-ES')}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <StockCountStatusBadge status={stockCount.status} />
                <div className="space-y-2">
                    <Field
                        icon={<Warehouse className="h-4 w-4" />}
                        label="Almacén"
                        value={stockCount.warehouse?.name || '—'}
                    />
                    <Field
                        icon={<Boxes className="h-4 w-4" />}
                        label="Productos"
                        value={`${stockCount.items?.length ?? stockCount.items_count ?? 0} productos`}
                    />
                    <Field
                        icon={<Sigma className="h-4 w-4" />}
                        label="Diferencia total"
                        value={String(stockCount.total_difference)}
                    />
                    <Field
                        icon={<Calendar className="h-4 w-4" />}
                        label="Ajustado"
                        value={
                            stockCount.adjusted_at
                                ? new Date(stockCount.adjusted_at).toLocaleString('es-ES')
                                : 'Pendiente'
                        }
                    />
                    <Field
                        icon={<User className="h-4 w-4" />}
                        label="Usuario"
                        value={stockCount.created_user?.name || '—'}
                    />
                    <Field
                        icon={<FileText className="h-4 w-4" />}
                        label="Notas"
                        value={stockCount.notes || '—'}
                    />
                </div>
                <ul className="space-y-2">
                    {stockCount.items?.slice(0, 5).map((item) => (
                        <li
                            key={item.id}
                            className="flex justify-between rounded-lg p-2 hover:bg-muted/30"
                        >
                            <span className="text-sm font-medium">{item.product?.name}</span>
                            <span
                                className={
                                    item.difference === 0
                                        ? 'text-sm font-semibold'
                                        : item.difference > 0
                                          ? 'text-sm font-semibold text-success'
                                          : 'text-sm font-semibold text-destructive'
                                }
                            >
                                {item.difference > 0 ? `+${item.difference}` : item.difference}
                            </span>
                        </li>
                    ))}
                </ul>
            </div>
            <div className="p-4 border-t border-border/50">
                <Button
                    className="w-full"
                    onClick={() => navigate(`/stock-counts/${stockCount.id}`)}
                >
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
            </div>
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
                <p className="text-sm font-medium break-words">{value}</p>
            </div>
        </div>
    );
}
