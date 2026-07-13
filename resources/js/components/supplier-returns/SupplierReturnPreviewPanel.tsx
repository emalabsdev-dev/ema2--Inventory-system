import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import ReturnStatusBadge from '@/components/returns/ReturnStatusBadge';
import { fetchSupplierReturn } from '@/lib/api/supplierReturns';
import { Eye } from 'lucide-react';

export default function SupplierReturnPreviewPanel({
    returnId,
    onClose,
}: {
    returnId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data, isLoading } = useQuery({
        queryKey: ['supplier-return', returnId],
        queryFn: () => fetchSupplierReturn(returnId!),
        enabled: !!returnId,
    });
    if (!returnId)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <p className="text-sm text-muted-foreground">Selecciona una devolución</p>
            </div>
        );
    if (isLoading || !data)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6">
                <Skeleton className="h-20 w-full" />
            </div>
        );
    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-4 flex-1">
                <div className="flex justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">{data.number}</h3>
                        <p className="text-sm text-muted-foreground">
                            {data.purchase_order?.order_number}
                        </p>
                    </div>
                    <button onClick={onClose} className="text-muted-foreground">
                        x
                    </button>
                </div>
                <ReturnStatusBadge status={data.status} />
                <Field label="Almacén" value={data.warehouse?.name ?? '—'} />
                <Field
                    label="Productos"
                    value={String(data.items?.length ?? data.items_count ?? 0)}
                />
                <Field label="Cantidad" value={String(data.total_quantity)} />
                <Field label="Motivo" value={data.reason ?? '—'} />
            </div>
            <div className="p-4 border-t border-border/50">
                <Button className="w-full" onClick={() => navigate(`/supplier-returns/${data.id}`)}>
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
            </div>
        </div>
    );
}
function Field({ label, value }: { label: string; value: string }) {
    return (
        <div className="rounded-lg bg-muted/30 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p className="text-sm font-semibold">{value}</p>
        </div>
    );
}
