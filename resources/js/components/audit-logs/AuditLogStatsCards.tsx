import type { AuditLogStats } from '@/types';
import { Activity, CalendarDays, Users, Clock } from 'lucide-react';

export default function AuditLogStatsCards({ stats }: { stats?: AuditLogStats }) {
    const cards = [
        {
            label: 'Total eventos',
            value: stats?.total_events,
            icon: Activity,
            tone: 'bg-primary/10 text-primary',
        },
        {
            label: 'Eventos hoy',
            value: stats?.events_today,
            icon: CalendarDays,
            tone: 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
        },
        {
            label: 'Usuarios activos',
            value: stats?.active_users,
            icon: Users,
            tone: 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400',
        },
        {
            label: 'Último evento',
            value: stats?.last_event
                ? new Date(stats.last_event.created_at).toLocaleTimeString('es-ES', {
                      hour: '2-digit',
                      minute: '2-digit',
                  })
                : '-',
            icon: Clock,
            tone: 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400',
        },
    ];

    return (
        <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
            {cards.map((card) => {
                const Icon = card.icon;
                return (
                    <div
                        key={card.label}
                        className="rounded-xl border border-border/50 bg-card p-5"
                    >
                        <div className={`inline-flex p-2 rounded-lg mb-3 ${card.tone}`}>
                            <Icon className="h-4 w-4" />
                        </div>
                        <p className="text-sm text-muted-foreground">{card.label}</p>
                        <p className="text-2xl font-bold mt-0.5">{card.value ?? '-'}</p>
                    </div>
                );
            })}
        </div>
    );
}
