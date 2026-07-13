import * as React from 'react';
import { cva, type VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';
import { X, CheckCircle, AlertCircle, AlertTriangle, Info } from 'lucide-react';

const alertVariants = cva(
    'relative w-full rounded-xl border p-4 text-sm [&>svg]:absolute [&>svg]:left-4 [&>svg]:top-4 [&>svg]:h-5 [&>svg]:w-5',
    {
        variants: {
            variant: {
                default: 'bg-muted text-foreground border-border/50',
                success: 'bg-success-subtle text-success border-success/20 [&>svg]:text-success',
                error: 'bg-destructive-subtle text-destructive border-destructive/20 [&>svg]:text-destructive',
                warning: 'bg-warning-subtle text-warning border-warning/20 [&>svg]:text-warning',
                info: 'bg-info-subtle text-info border-info/20 [&>svg]:text-info',
            },
        },
        defaultVariants: {
            variant: 'default',
        },
    },
);

const icons = {
    default: Info,
    success: CheckCircle,
    error: AlertCircle,
    warning: AlertTriangle,
    info: Info,
};

interface AlertProps
    extends React.HTMLAttributes<HTMLDivElement>, VariantProps<typeof alertVariants> {
    onClose?: () => void;
}

function Alert({ className, variant = 'default', onClose, children, ...props }: AlertProps) {
    const Icon = icons[variant || 'default'];
    return (
        <div className={cn(alertVariants({ variant }), className)} {...props}>
            <Icon />
            <div className="pl-7 pr-8">{children}</div>
            {onClose && (
                <button
                    onClick={onClose}
                    className="absolute right-3 top-3 p-1 rounded-md hover:opacity-70 transition-opacity"
                >
                    <X className="h-4 w-4" />
                </button>
            )}
        </div>
    );
}

function AlertTitle({ className, ...props }: React.HTMLAttributes<HTMLHeadingElement>) {
    return <h5 className={cn('mb-1 font-medium leading-tight', className)} {...props} />;
}

function AlertDescription({ className, ...props }: React.HTMLAttributes<HTMLParagraphElement>) {
    return <div className={cn('text-sm opacity-80', className)} {...props} />;
}

export { Alert, AlertTitle, AlertDescription };
