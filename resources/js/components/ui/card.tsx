import * as React from 'react';
import { cn } from '@/lib/utils';

const Card = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    ({ className, ...props }, ref) => (
        <div
            ref={ref}
            className={cn(
                'rounded-xl border border-border/50 bg-card text-card-foreground shadow-sm',
                'transition-all duration-150',
                className,
            )}
            {...props}
        />
    ),
);
Card.displayName = 'Card';

const CardHeader = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    ({ className, ...props }, ref) => (
        <div ref={ref} className={cn('flex flex-col gap-1 p-5 pb-0', className)} {...props} />
    ),
);
CardHeader.displayName = 'CardHeader';

const CardTitle = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    ({ className, ...props }, ref) => (
        <h3
            ref={ref}
            className={cn('text-base font-semibold leading-tight tracking-tight', className)}
            {...props}
        />
    ),
);
CardTitle.displayName = 'CardTitle';

const CardDescription = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    ({ className, ...props }, ref) => (
        <p ref={ref} className={cn('text-sm text-muted-foreground', className)} {...props} />
    ),
);
CardDescription.displayName = 'CardDescription';

const CardContent = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    ({ className, ...props }, ref) => <div ref={ref} className={cn('p-5', className)} {...props} />,
);
CardContent.displayName = 'CardContent';

const CardFooter = React.forwardRef<HTMLDivElement, React.HTMLAttributes<HTMLDivElement>>(
    ({ className, ...props }, ref) => (
        <div ref={ref} className={cn('flex items-center p-5 pt-0', className)} {...props} />
    ),
);
CardFooter.displayName = 'CardFooter';

interface CardMetricProps {
    label: string;
    value: string | number;
    trend?: { value: string; positive: boolean };
    children?: React.ReactNode;
}

function CardMetric({ label, value, trend, children }: CardMetricProps) {
    return (
        <Card>
            <CardContent className="p-5">
                <div className="flex items-start justify-between">
                    <div className="space-y-1.5">
                        <p className="text-sm text-muted-foreground">{label}</p>
                        <p className="text-2xl font-semibold tracking-tight">{value}</p>
                        {trend && (
                            <p
                                className={cn(
                                    'text-xs font-medium',
                                    trend.positive ? 'text-success' : 'text-destructive',
                                )}
                            >
                                {trend.positive ? '↑' : '↓'} {trend.value}
                            </p>
                        )}
                    </div>
                    {children && <div className="shrink-0 text-muted-foreground">{children}</div>}
                </div>
            </CardContent>
        </Card>
    );
}

export { Card, CardHeader, CardFooter, CardTitle, CardDescription, CardContent, CardMetric };
