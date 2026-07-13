import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { ArrowRight, Boxes, Eye, Package, User, Warehouse } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { fetchInventoryMovement } from '@/lib/api/inventoryMovements';
import MovementTypeBadge from '@/components/inventory-movements/MovementTypeBadge';

export default function InventoryMovementPreviewPanel({
    movementId,
    onClose,
}: {
    movementId: string | null;
    onClose: () => void;
}) {
    const navigate = useNavigate();
    const { data: movement, isLoading } = useQuery({
        queryKey: ['inventory-movement', movementId],
        queryFn: () => fetchInventoryMovement(movementId!),
        enabled: !!movementId,
    });
    if (!movementId)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona un movimiento
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en una fila para ver auditoría
                    </p>
                </div>
            </div>
        );
    if (isLoading)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl p-6 space-y-5">
                <Skeleton className="h-6 w-40" />
                <Skeleton className="h-4 w-32" />
                <Skeleton className="h-20 rounded-lg" />
                {Array.from({ length: 4 }).map((_, index) => (
                    <Skeleton key={index} className="h-10 rounded-lg" />
                ))}
            </div>
        );
    if (!movement) return null;
    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">Movimiento</h3>
                        <p className="text-sm text-muted-foreground">
                            {new Date(movement.created_at).toLocaleString('es-ES')}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <MovementTypeBadge type={movement.movement_type} />
                <div className="grid grid-cols-3 gap-2">
                    <Mini label="Antes" value={movement.stock_before} />
                    <Mini label="Cant." value={movement.quantity} />
                    <Mini label="Después" value={movement.stock_after} />
                </div>
                <div className="space-y-2">
                    <Field
                        icon={<Package className="h-4 w-4" />}
                        label="Producto"
                        value={movement.product?.name || '—'}
                    />
                    <Field
                        icon={<Warehouse className="h-4 w-4" />}
                        label="Almacén"
                        value={movement.warehouse?.name || '—'}
                    />
                    <Field
                        icon={<User className="h-4 w-4" />}
                        label="Usuario"
                        value={movement.user?.name || '—'}
                    />
                    <Field
                        icon={<Boxes className="h-4 w-4" />}
                        label="Referencia"
                        value={movement.reference_type || '—'}
                    />
                    <Field
                        icon={<ArrowRight className="h-4 w-4" />}
                        label="Notas"
                        value={movement.notes || '—'}
                    />
                </div>
            </div>
            <div className="p-4 border-t border-border/50">
                <Button
                    className="w-full"
                    variant="outline"
                    onClick={() => {
                        onClose();
                        navigate(`/inventory-movements/${movement.id}`);
                    }}
                >
                    <Eye className="h-4 w-4" />
                    Ver detalle
                </Button>
            </div>
        </div>
    );
}

function Mini({ label, value }: { label: string; value: number }) {
    return (
        <div className="bg-muted/30 p-3 rounded-lg border border-border/30 text-center">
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
                <p className="text-sm font-medium break-words">{value}</p>
            </div>
        </div>
    );
}
