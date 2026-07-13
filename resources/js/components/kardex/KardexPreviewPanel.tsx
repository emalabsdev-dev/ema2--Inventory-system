import { ArrowRight, Boxes, FileText, Package, User, Warehouse } from 'lucide-react';
import MovementTypeBadge from '@/components/kardex/MovementTypeBadge';
import type { KardexEntry } from '@/types';

export default function KardexPreviewPanel({
    entry,
    onClose,
}: {
    entry: KardexEntry | null;
    onClose: () => void;
}) {
    if (!entry)
        return (
            <div className="w-[400px] bg-card border border-border/50 rounded-xl flex items-center justify-center p-8 text-center">
                <div>
                    <p className="text-sm font-medium text-muted-foreground">
                        Selecciona un registro
                    </p>
                    <p className="text-xs text-muted-foreground/60 mt-1">
                        Haz clic en una fila para ver el detalle del Kardex
                    </p>
                </div>
            </div>
        );

    return (
        <div className="w-[400px] bg-card border border-border/50 rounded-xl flex flex-col overflow-hidden">
            <div className="p-6 space-y-5 flex-1 overflow-y-auto">
                <div className="flex items-start justify-between">
                    <div>
                        <h3 className="text-lg font-semibold">Detalle Kardex</h3>
                        <p className="text-sm text-muted-foreground">
                            {new Date(entry.created_at).toLocaleString('es-ES')}
                        </p>
                    </div>
                    <button
                        onClick={onClose}
                        className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                    >
                        <span className="text-sm">x</span>
                    </button>
                </div>
                <MovementTypeBadge type={entry.movement_type} />
                <div className="grid grid-cols-3 gap-2">
                    <Mini label="Antes" value={entry.stock_before} />
                    <Mini label="Cant." value={entry.quantity} />
                    <Mini label="Después" value={entry.stock_after} />
                </div>
                <div className="space-y-2">
                    <Field
                        icon={<Package className="h-4 w-4" />}
                        label="Producto"
                        value={`${entry.product?.name || '—'} · ${entry.product?.sku || entry.sku || '—'}`}
                    />
                    <Field
                        icon={<Warehouse className="h-4 w-4" />}
                        label="Almacén"
                        value={entry.warehouse?.name || '—'}
                    />
                    <Field
                        icon={<User className="h-4 w-4" />}
                        label="Usuario"
                        value={entry.user?.name || '—'}
                    />
                    <Field
                        icon={<FileText className="h-4 w-4" />}
                        label="Documento"
                        value={entry.document || '—'}
                    />
                    <Field
                        icon={<Boxes className="h-4 w-4" />}
                        label="Referencia"
                        value={entry.reference || '—'}
                    />
                    <Field
                        icon={<ArrowRight className="h-4 w-4" />}
                        label="Notas"
                        value={entry.notes || '—'}
                    />
                </div>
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
