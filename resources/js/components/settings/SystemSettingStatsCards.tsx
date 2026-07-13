import type { SystemSettingStats } from '@/types';
import { Eye, EyeOff, Settings, Trash2 } from 'lucide-react';

export default function SystemSettingStatsCards({ stats }: { stats?: SystemSettingStats }) {
    const cards = [
        { label: 'Total', value: stats?.total, icon: Settings, tone: 'bg-primary/10 text-primary' },
        {
            label: 'Publicas',
            value: stats?.public,
            icon: Eye,
            tone: 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
        },
        {
            label: 'Privadas',
            value: stats?.private,
            icon: EyeOff,
            tone: 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400',
        },
        {
            label: 'Eliminadas',
            value: stats?.trashed,
            icon: Trash2,
            tone: 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400',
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
