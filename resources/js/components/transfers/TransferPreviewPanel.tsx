import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ArrowRight, Boxes, Eye, FileText, User, Warehouse } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchTransfer } from '@/lib/api/transfers';
import TransferStatusBadge from '@/components/transfers/TransferStatusBadge';

export default function TransferPreviewPanel({
    transferId,
    onClose,
}: {
    transferId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data: transfer, isLoading } = useQuery({
        queryKey: ['transfer', transferId],
        queryFn: () => fetchTransfer(transferId!),
        enabled: !!transferId,
    });
    if (!transferId)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona una transferencia
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en una fila para ver detalles
                    </p>
                </div>
            </div>
        );
    if (isLoading || !transfer)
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
                        <h3 className="text-lg font-semibold">{transfer.transfer_number}</h3>
                        <p className="text-sm text-muted-foreground">
                            {new Date(transfer.created_at).toLocaleString('es-ES')}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <TransferStatusBadge status={transfer.status} />
                {transfer.inventory_processed_at && (
                    <span className="inline-flex items-center rounded-full bg-success-subtle px-2 py-0.5 text-[10px] font-medium text-success">
                        Inventario actualizado
                    </span>
                )}
                <div className="space-y-2">
                    <Field
                        icon={<Warehouse className="h-4 w-4" />}
                        label="Origen"
                        value={transfer.origin_warehouse?.name || '—'}
                    />
                    <Field
                        icon={<ArrowRight className="h-4 w-4" />}
                        label="Destino"
                        value={transfer.destination_warehouse?.name || '—'}
                    />
                    <Field
                        icon={<User className="h-4 w-4" />}
                        label="Usuario"
                        value={transfer.requested_user?.name || '—'}
                    />
                    <Field
                        icon={<Boxes className="h-4 w-4" />}
                        label="Productos"
                        value={`${transfer.items?.length ?? 0} productos · ${transfer.total_quantity} unidades`}
                    />
                    <Field
                        icon={<FileText className="h-4 w-4" />}
                        label="Notas"
                        value={transfer.notes || '—'}
                    />
                </div>
                <ul className="space-y-2">
                    {transfer.items?.slice(0, 5).map((item) => (
                        <li
                            key={item.id}
                            className="flex justify-between rounded-lg p-2 hover:bg-muted/30"
                        >
                            <span className="text-sm font-medium">{item.product?.name}</span>
                            <span className="text-sm font-semibold text-primary">
                                {item.quantity}
                            </span>
                        </li>
                    ))}
                </ul>
                <div className="rounded-lg bg-muted/30 border border-border/30 p-3 text-xs text-muted-foreground">
                    Movimientos generados:{' '}
                    {transfer.inventory_processed_at
                        ? 'transfer_out + transfer_in'
                        : 'pendientes hasta completar'}
                </div>
            </div>
            <div className="p-4 border-t border-border/50">
                <Button
                    className="w-full"
                    variant="outline"
                    onClick={() => {
                        onClose();
                        navigate(`/transfers/${transfer.id}`);
                    }}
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
