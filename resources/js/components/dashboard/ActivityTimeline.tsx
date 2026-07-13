import { cn } from '@/lib/utils';
import { Skeleton } from '@/components/ui/skeleton';
import EmptyState from '@/components/shared/EmptyState';
import { Clock } from 'lucide-react';

interface TimelineItem {
    id: string;
    icon: React.ReactNode;
    iconBg?: string;
    title: string;
    description: string;
    time: string;
}

interface ActivityTimelineProps {
    items: TimelineItem[];
    loading?: boolean;
    emptyTitle?: string;
    emptyDescription?: string;
    className?: string;
}

function ActivityTimeline({
    items,
    loading,
    emptyTitle = 'Sin actividad',
    emptyDescription = 'No hay actividad reciente para mostrar.',
    className,
}: ActivityTimelineProps) {
    if (loading) {
        return (
            <div className={cn('space-y-4', className)}>
                {Array.from({ length: 4 }).map((_, i) => (
                    <div key={i} className="flex gap-3">
                        <Skeleton variant="circular" className="h-8 w-8 shrink-0 mt-0.5" />
                        <div className="flex-1 space-y-1.5">
                            <Skeleton className="h-4 w-3/4" />
                            <Skeleton className="h-3 w-1/3" />
                        </div>
                    </div>
                ))}
            </div>
        );
    }

    if (items.length === 0) {
        return (
            <div className={cn('py-6', className)}>
                <EmptyState title={emptyTitle} description={emptyDescription} icon={Clock} />
            </div>
        );
    }

    return (
        <div className={cn('space-y-0', className)}>
            {items.map((item, index) => (
                <div key={item.id} className="relative flex gap-3 pb-5 last:pb-0">
                    {index < items.length - 1 && (
                        <div className="absolute left-4 top-8 bottom-0 w-px bg-border" />
                    )}
                    <div
                        className={cn(
                            'flex items-center justify-center w-8 h-8 rounded-full shrink-0',
                            item.iconBg || 'bg-primary/10 text-primary',
                        )}
                    >
                        {item.icon}
                    </div>
                    <div className="flex-1 min-w-0 pt-1">
                        <p className="text-sm font-medium text-foreground">{item.title}</p>
                        <p className="text-xs text-muted-foreground mt-0.5">{item.description}</p>
                        <p className="text-[11px] text-muted-foreground/60 mt-0.5">{item.time}</p>
                    </div>
                </div>
            ))}
        </div>
    );
}

export { ActivityTimeline };
