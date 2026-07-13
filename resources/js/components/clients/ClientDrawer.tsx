import { useEffect } from 'react';
import { useQuery } from '@tanstack/react-query';
import { fetchClient } from '@/lib/api/clients';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import { X, Mail, Phone, Building2, MapPin, FileText, CreditCard, Calendar } from 'lucide-react';

interface ClientDrawerProps {
    clientId: string | null;
    onClose: () => void;
    onEdit: (id: string) => void;
}

const statusConfig: Record<
    string,
    { variant: 'success' | 'secondary' | 'warning' | 'default'; label: string }
> = {
    active: { variant: 'success', label: 'Activo' },
    inactive: { variant: 'warning', label: 'Inactivo' },
    vip: { variant: 'secondary', label: 'VIP' },
    pending: { variant: 'default', label: 'Pendiente' },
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

export default function ClientDrawer({ clientId, onClose, onEdit }: ClientDrawerProps) {
    useEffect(() => {
        const handler = (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
        };
        if (clientId) document.addEventListener('keydown', handler);
        return () => document.removeEventListener('keydown', handler);
    }, [clientId, onClose]);

    const { data: client, isLoading } = useQuery({
        queryKey: ['client', clientId],
        queryFn: () => fetchClient(clientId!),
        enabled: !!clientId,
    });

    const sc = client
        ? statusConfig[client.status] || { variant: 'default' as const, label: client.status }
        : null;

    return (
        <>
            {clientId && (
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

                        {!isLoading && client && (
                            <div className="p-5 space-y-6">
                                <div className="flex items-center gap-3 pb-2">
                                    <div className="flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary text-lg font-semibold">
                                        {client.full_name.charAt(0).toUpperCase()}
                                    </div>
                                    <div>
                                        <h3 className="font-semibold">{client.full_name}</h3>
                                        {sc && (
                                            <Badge variant={sc.variant} size="sm" dot>
                                                {sc.label}
                                            </Badge>
                                        )}
                                    </div>
                                </div>

                                <div className="space-y-4">
                                    <Field
                                        icon={<Mail className="h-4 w-4" />}
                                        label="Email"
                                        value={client.email}
                                    />
                                    <Field
                                        icon={<Phone className="h-4 w-4" />}
                                        label="Teléfono"
                                        value={client.phone}
                                    />
                                    <Field
                                        icon={<Building2 className="h-4 w-4" />}
                                        label="Empresa"
                                        value={client.company}
                                    />
                                    {client.document_number && (
                                        <Field
                                            icon={<CreditCard className="h-4 w-4" />}
                                            label={`${client.document_type || 'Documento'}`}
                                            value={client.document_number}
                                        />
                                    )}
                                    <Field
                                        icon={<MapPin className="h-4 w-4" />}
                                        label="Dirección"
                                        value={[
                                            client.address,
                                            client.city,
                                            client.state,
                                            client.postal_code,
                                            client.country,
                                        ]
                                            .filter(Boolean)
                                            .join(', ')}
                                    />
                                    <Field
                                        icon={<Calendar className="h-4 w-4" />}
                                        label="Registrado"
                                        value={
                                            client.created_at
                                                ? new Date(client.created_at).toLocaleDateString(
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
                                    {client.notes && (
                                        <Field
                                            icon={<FileText className="h-4 w-4" />}
                                            label="Notas"
                                            value={client.notes}
                                        />
                                    )}
                                </div>

                                <div className="pt-2">
                                    <Button
                                        className="w-full"
                                        variant="outline"
                                        onClick={() => {
                                            onClose();
                                            onEdit(client.id);
                                        }}
                                    >
                                        Editar Cliente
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
