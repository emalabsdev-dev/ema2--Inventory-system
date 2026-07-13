import * as React from 'react';
import { cva, type VariantProps } from 'class-variance-authority';
import { cn } from '@/lib/utils';

const badgeVariants = cva(
    'inline-flex items-center rounded-full text-xs font-medium transition-colors duration-150',
    {
        variants: {
            variant: {
                default: 'bg-primary/10 text-primary',
                secondary: 'bg-muted text-muted-foreground',
                success: 'bg-success-subtle text-success',
                warning: 'bg-warning-subtle text-warning',
                destructive: 'bg-destructive-subtle text-destructive',
                info: 'bg-info-subtle text-info',
                outline: 'border border-border text-foreground',
            },
            size: {
                default: 'px-2.5 py-0.5',
                sm: 'px-2 py-0.5 text-[10px]',
                lg: 'px-3 py-1 text-sm',
            },
            dot: {
                true: 'gap-1.5 before:inline-block before:w-1.5 before:h-1.5 before:rounded-full before:bg-current',
                false: '',
            },
        },
        defaultVariants: {
            variant: 'default',
            size: 'default',
            dot: false,
        },
    },
);

export interface BadgeProps
    extends React.HTMLAttributes<HTMLSpanElement>, VariantProps<typeof badgeVariants> {}

function Badge({ className, variant, size, dot, ...props }: BadgeProps) {
    return <span className={cn(badgeVariants({ variant, size, dot }), className)} {...props} />;
}

export { Badge, badgeVariants };
