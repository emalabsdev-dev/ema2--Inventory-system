import type { LucideIcon } from 'lucide-react';
import { TrendingUp, TrendingDown, Minus } from 'lucide-react';
import { cn } from '@/lib/utils';
import { Skeleton } from '@/components/ui/skeleton';

interface KpiCardProps {
    label: string;
    value: string;
    icon: LucideIcon;
    trend?: string;
    positive?: boolean;
    sparklineData?: number[];
    color?: 'primary' | 'success' | 'warning' | 'info';
}

const colorMap = {
    primary: {
        icon: 'text-primary bg-primary/10',
        trend: 'text-primary',
        badge: 'bg-primary/5 text-primary border-primary/10',
    },
    success: {
        icon: 'text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 dark:text-emerald-400',
        trend: 'text-emerald-600 dark:text-emerald-400',
        badge: 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20',
    },
    warning: {
        icon: 'text-amber-600 bg-amber-50 dark:bg-amber-500/10 dark:text-amber-400',
        trend: 'text-amber-600 dark:text-amber-400',
        badge: 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-500/20',
    },
    info: {
        icon: 'text-sky-600 bg-sky-50 dark:bg-sky-500/10 dark:text-sky-400',
        trend: 'text-sky-600 dark:text-sky-400',
        badge: 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 border-sky-200 dark:border-sky-500/20',
    },
};

function KpiCard({
    label,
    value,
    icon: Icon,
    trend,
    positive,
    sparklineData,
    color = 'primary',
}: KpiCardProps) {
    const colors = colorMap[color];

    return (
        <div className="relative rounded-xl border border-border/50 bg-card p-5 hover:shadow-md hover:border-border/80 transition-all duration-200 group">
            <div className="flex items-start justify-between mb-3">
                <div
                    className={cn(
                        'flex items-center justify-center w-10 h-10 rounded-xl',
                        colors.icon,
                    )}
                >
                    <Icon className="h-5 w-5" />
                </div>
                {trend && (
                    <div
                        className={cn(
                            'flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border',
                            colors.badge,
                        )}
                    >
                        {positive ? (
                            <TrendingUp className="h-3 w-3" />
                        ) : trend === '—' ? (
                            <Minus className="h-3 w-3" />
                        ) : (
                            <TrendingDown className="h-3 w-3" />
                        )}
                        {trend}
                    </div>
                )}
            </div>
            <p className="text-sm text-muted-foreground mb-0.5">{label}</p>
            <p className="text-2xl font-bold tracking-tight">{value}</p>
            {sparklineData && (
                <div className="mt-3 opacity-60 group-hover:opacity-100 transition-opacity">
                    <svg viewBox="0 0 120 32" className="w-full h-8" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id={`kpi-fill-${label}`} x1="0" x2="0" y1="0" y2="1">
                                <stop
                                    offset="0%"
                                    stopColor={positive ? '#10b981' : '#ef4444'}
                                    stopOpacity="0.15"
                                />
                                <stop
                                    offset="100%"
                                    stopColor={positive ? '#10b981' : '#ef4444'}
                                    stopOpacity="0"
                                />
                            </linearGradient>
                        </defs>
                        <polygon
                            points={`0,32 ${sparklineData.map((v, i) => `${(i / (sparklineData.length - 1)) * 120},${32 - (v / Math.max(...sparklineData)) * 28}`).join(' ')} 120,32`}
                            fill={`url(#kpi-fill-${label})`}
                        />
                        <polyline
                            points={sparklineData
                                .map(
                                    (v, i) =>
                                        `${(i / (sparklineData.length - 1)) * 120},${32 - (v / Math.max(...sparklineData)) * 28}`,
                                )
                                .join(' ')}
                            fill="none"
                            stroke={positive ? '#10b981' : '#ef4444'}
                            strokeWidth="1.5"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                        />
                    </svg>
                </div>
            )}
        </div>
    );
}

function KpiCardSkeleton() {
    return (
        <div className="rounded-xl border border-border/50 bg-card p-5">
            <div className="flex items-start justify-between mb-3">
                <Skeleton variant="circular" className="h-10 w-10" />
                <Skeleton className="h-5 w-16 rounded-full" />
            </div>
            <Skeleton className="h-4 w-24 mb-1" />
            <Skeleton className="h-8 w-20" />
            <Skeleton className="h-8 w-full mt-3" />
        </div>
    );
}

export { KpiCard, KpiCardSkeleton };
