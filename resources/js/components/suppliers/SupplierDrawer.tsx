import { useEffect } from 'react';
import { useQuery } from '@tanstack/react-query';
import { fetchSupplier } from '@/lib/api/suppliers';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { X, Mail, Phone, MapPin, FileText, Hash, Globe, Calendar, User } from 'lucide-react';

interface SupplierDrawerProps {
    supplierId: string | null;
    onClose: () => void;
    onEdit: (id: string) => void;
}

const statusConfig: Record<
    string,
    { variant: 'success' | 'warning' | 'destructive'; label: string }
> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
    blocked: { variant: 'destructive', label: 'Bloqueado' },
};

function Field({
    icon,
    label,
    value,
}: {
    icon: React.ReactNode;
    label: string;
    value: string | null;
}) {
    return (
        <div className="flex items-start gap-3">
            <div className="flex items-center justify-center w-8 h-8 rounded-lg bg-muted text-muted-foreground shrink-0 mt-0.5">
                {icon}
            </div>
            <div className="min-w-0">
                <p className="text-xs text-muted-foreground">{label}</p>
                <p className="text-sm font-medium break-words">{value || '—'}</p>
            </div>
        </div>
    );
}

export default function SupplierDrawer({ supplierId, onClose, onEdit }: SupplierDrawerProps) {
    useEffect(() => {
        const handler = (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
        };
        if (supplierId) document.addEventListener('keydown', handler);
        return () => document.removeEventListener('keydown', handler);
    }, [supplierId, onClose]);

    const { data: supplier, isLoading } = useQuery({
        queryKey: ['supplier', supplierId],
        queryFn: () => fetchSupplier(supplierId!),
        enabled: !!supplierId,
    });

    const sc = supplier
        ? statusConfig[supplier.status] || { variant: 'success' as const, label: supplier.status }
        : null;

    return (
        <>
            {supplierId && (
                <div className="fixed inset-0 z-50 animate-fade-in">
                    <div className="fixed inset-0 bg-black/20 backdrop-blur-sm" onClick={onClose} />
                    <div className="fixed right-0 top-0 bottom-0 w-full max-w-md bg-card border-l border-border/50 shadow-2xl animate-slide-up lg:animate-slide-up overflow-y-auto">
                        <div className="sticky top-0 z-10 bg-card border-b border-border/50 px-5 py-4 flex items-center justify-between">
                            <h2 className="font-semibold text-sm">Vista rápida</h2>
                            <button
                                onClick={onClose}
                                className="p-1.5 rounded-lg hover:bg-accent text-muted-foreground transition-colors"
                            >
                                <X className="h-4 w-4" />
                            </button>
                        </div>

                        {isLoading && (
                            <div className="p-5 space-y-5">
                                <div className="flex items-center gap-3">
                                    <Skeleton variant="circular" className="h-12 w-12" />
                                    <div className="space-y-2">
                                        <Skeleton className="h-5 w-40" />
                                        <Skeleton className="h-3 w-24" />
                                    </div>
                                </div>
                                {Array.from({ length: 6 }).map((_, i) => (
                                    <div key={i} className="flex items-center gap-3">
                                        <Skeleton variant="circular" className="h-8 w-8" />
                                        <div className="flex-1 space-y-1">
                                            <Skeleton className="h-3 w-16" />
                                            <Skeleton className="h-4 w-32" />
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}

                        {!isLoading && supplier && (
                            <div className="p-5 space-y-6">
                                <div className="flex items-center gap-3 pb-2">
                                    <div className="flex items-center justify-center w-12 h-12 rounded-lg bg-primary/10 text-primary text-lg font-semibold">
                                        {supplier.company_name.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <h3 className="font-semibold">{supplier.company_name}</h3>
                                        {sc && (
                                            <Badge variant={sc.variant} size="sm" dot>
                                                {sc.label}
                                            </Badge>
                                        )}
                                    </div>
                                </div>

                                <div className="space-y-4">
                                    <Field
                                        icon={<User className="h-4 w-4" />}
                                        label="Persona de Contacto"
                                        value={supplier.contact_name}
                                    />
                                    <Field
                                        icon={<Mail className="h-4 w-4" />}
                                        label="Email"
                                        value={supplier.email}
                                    />
                                    <Field
                                        icon={<Phone className="h-4 w-4" />}
                                        label="Teléfono"
                                        value={supplier.phone}
                                    />
                                    {supplier.tax_id && (
                                        <Field
                                            icon={<Hash className="h-4 w-4" />}
                                            label="RUC / Tax ID"
                                            value={supplier.tax_id}
                                        />
                                    )}
                                    <Field
                                        icon={<Globe className="h-4 w-4" />}
                                        label="Sitio Web"
                                        value={supplier.website}
                                    />
                                    <Field
                                        icon={<MapPin className="h-4 w-4" />}
                                        label="Dirección"
                                        value={[supplier.address, supplier.city, supplier.country]
                                            .filter(Boolean)
                                            .join(', ')}
                                    />
                                    <Field
                                        icon={<Calendar className="h-4 w-4" />}
                                        label="Registrado"
                                        value={
                                            supplier.created_at
                                                ? new Date(supplier.created_at).toLocaleDateString(
                                                      'es-ES',
                                                      {
                                                          year: 'numeric',
                                                          month: 'long',
                                                          day: 'numeric',
                                                      },
                                                  )
                                                : '—'
                                        }
                                    />
                                    {supplier.notes && (
                                        <Field
                                            icon={<FileText className="h-4 w-4" />}
                                            label="Notas"
                                            value={supplier.notes}
                                        />
                                    )}
                                </div>

                                <div className="pt-2">
                                    <Button
                                        className="w-full"
                                        variant="outline"
                                        onClick={() => {
                                            onClose();
                                            onEdit(supplier.id);
                                        }}
                                    >
                                        Editar Proveedor
                                    </Button>
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            )}
        </>
    );
}
