import { Inbox, type LucideIcon } from 'lucide-react';
import { Button } from '@/components/ui/button';

interface EmptyStateProps {
    title?: string;
    description?: string;
    actionLabel?: string;
    onAction?: () => void;
    icon?: LucideIcon;
}

export default function EmptyState({
    title = 'Sin datos',
    description = 'No se encontraron registros.',
    actionLabel,
    onAction,
    icon: Icon = Inbox,
}: EmptyStateProps) {
    return (
        <div className="flex flex-col items-center justify-center py-16 px-4 animate-fade-in">
            <div className="flex items-center justify-center w-16 h-16 rounded-2xl bg-muted text-muted-foreground mb-4">
                <Icon className="h-8 w-8" />
            </div>
            <h3 className="text-base font-semibold text-foreground">{title}</h3>
            <p className="mt-1 text-sm text-muted-foreground text-center max-w-sm">{description}</p>
            {actionLabel && onAction && (
                <Button className="mt-4" onClick={onAction}>
                    {actionLabel}
                </Button>
            )}
        </div>
    );
}
