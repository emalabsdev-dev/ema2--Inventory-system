import { useNavigate } from 'react-router-dom';
import type { LucideIcon } from 'lucide-react';
import { cn } from '@/lib/utils';

interface QuickActionItem {
    label: string;
    description?: string;
    icon: LucideIcon;
    path: string;
    color?: string;
}

interface QuickActionsProps {
    actions: QuickActionItem[];
    className?: string;
}

const defaultColors = {
    primary: 'bg-primary/10 text-primary hover:bg-primary/15',
    success:
        'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-500/20',
    warning:
        'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 hover:bg-amber-100 dark:hover:bg-amber-500/20',
    info: 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 hover:bg-sky-100 dark:hover:bg-sky-500/20',
};

function QuickActions({ actions, className }: QuickActionsProps) {
    const navigate = useNavigate();

    return (
        <div className={cn('grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3', className)}>
            {actions.map((action) => {
                const Icon = action.icon;
                const colorClass =
                    defaultColors[action.color as keyof typeof defaultColors] ||
                    defaultColors.primary;
                return (
                    <button
                        key={action.path}
                        onClick={() => navigate(action.path)}
                        className="flex flex-col items-center gap-2 p-4 rounded-xl border border-border/50 bg-card hover:border-border/80 hover:shadow-sm transition-all duration-200 group text-center"
                    >
                        <div
                            className={cn(
                                'flex items-center justify-center w-10 h-10 rounded-xl transition-colors',
                                colorClass,
                            )}
                        >
                            <Icon className="h-5 w-5" />
                        </div>
                        <span className="text-sm font-medium text-foreground group-hover:text-primary transition-colors">
                            {action.label}
                        </span>
                        {action.description && (
                            <span className="text-[11px] text-muted-foreground">
                                {action.description}
                            </span>
                        )}
                    </button>
                );
            })}
        </div>
    );
}

export { QuickActions };
