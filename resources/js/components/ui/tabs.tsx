import * as React from 'react';
import { cn } from '@/lib/utils';

interface TabsProps {
    value: string;
    onValueChange: (value: string) => void;
    children: React.ReactNode;
    className?: string;
}

function Tabs({ value, onValueChange, children, className }: TabsProps) {
    return (
        <div className={cn('flex gap-1', className)} role="tablist">
            {React.Children.map(children, (child) => {
                if (React.isValidElement<TabProps>(child)) {
                    return React.cloneElement(child, {
                        active: child.props.value === value,
                        onClick: () => onValueChange(child.props.value),
                    });
                }
                return child;
            })}
        </div>
    );
}

interface TabProps {
    value: string;
    label: string;
    active?: boolean;
    onClick?: () => void;
    className?: string;
}

function Tab({ label, active, onClick, className }: TabProps) {
    return (
        <button
            role="tab"
            aria-selected={active}
            onClick={onClick}
            className={cn(
                'px-4 py-2 text-sm font-medium rounded-lg transition-all duration-150',
                active
                    ? 'bg-primary/10 text-primary shadow-sm'
                    : 'text-muted-foreground hover:text-foreground hover:bg-accent',
                className,
            )}
        >
            {label}
        </button>
    );
}

export { Tabs, Tab };
