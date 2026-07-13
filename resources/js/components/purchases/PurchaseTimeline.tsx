import { CheckCircle2, Clock, Send, XCircle } from 'lucide-react';
import type { PurchaseOrder } from '@/types';

export default function PurchaseTimeline({ order }: { order: PurchaseOrder }) {
    const events = [
        { label: 'Orden creada', active: true, icon: Clock },
        {
            label: 'Enviada al proveedor',
            active: ['ordered', 'sent', 'partial_received', 'received'].includes(order.status),
            icon: Send,
        },
        {
            label: 'Recepción parcial',
            active: ['partial_received', 'received'].includes(order.status),
            icon: Clock,
        },
        {
            label: order.status === 'cancelled' ? 'Cancelada' : 'Recibida',
            active: ['received', 'cancelled'].includes(order.status),
            icon: order.status === 'cancelled' ? XCircle : CheckCircle2,
        },
    ];

    return (
        <div className="space-y-3">
            {events.map((event, index) => {
                const Icon = event.icon;
                return (
                    <div key={event.label} className="flex gap-3">
                        <div className="flex flex-col items-center">
                            <div
                                className={`flex h-8 w-8 items-center justify-center rounded-lg ${event.active ? 'bg-primary/10 text-primary' : 'bg-muted text-muted-foreground'}`}
                            >
                                <Icon className="h-4 w-4" />
                            </div>
                            {index < events.length - 1 && <div className="h-6 w-px bg-border" />}
                        </div>
                        <div className="pt-1">
                            <p className="text-sm font-medium">{event.label}</p>
                            <p className="text-xs text-muted-foreground">
                                {event.active ? 'Completado' : 'Pendiente'}
                            </p>
                        </div>
                    </div>
                );
            })}
        </div>
    );
}
