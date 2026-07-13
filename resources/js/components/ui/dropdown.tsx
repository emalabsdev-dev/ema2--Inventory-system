import * as React from 'react';
import { cn } from '@/lib/utils';

interface DropdownItem {
    label: string;
    icon?: React.ReactNode;
    onClick: () => void;
    variant?: 'default' | 'destructive';
    disabled?: boolean;
}

interface DropdownProps {
    items: DropdownItem[];
    children: React.ReactNode;
    align?: 'start' | 'end';
    className?: string;
}

function Dropdown({ items, children, align = 'start', className }: DropdownProps) {
    const [open, setOpen] = React.useState(false);
    const ref = React.useRef<HTMLDivElement>(null);

    React.useEffect(() => {
        if (!open) return;
        const handler = (e: MouseEvent | TouchEvent) => {
            if (ref.current && !ref.current.contains(e.target as Node)) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', handler);
        return () => document.removeEventListener('mousedown', handler);
    }, [open]);

    return (
        <div ref={ref} className={cn('relative inline-block', className)}>
            <div onClick={() => setOpen(!open)}>{children}</div>
            {open && (
                <div
                    className={cn(
                        'absolute z-50 mt-1 min-w-[180px] rounded-xl border border-border/50 bg-card p-1.5 shadow-lg animate-scale-in',
                        align === 'end' ? 'right-0' : 'left-0',
                    )}
                >
                    {items.map((item, i) => (
                        <button
                            key={i}
                            disabled={item.disabled}
                            onClick={() => {
                                item.onClick();
                                setOpen(false);
                            }}
                            className={cn(
                                'flex items-center gap-2 w-full px-3 py-2 text-sm rounded-lg transition-colors',
                                item.variant === 'destructive'
                                    ? 'text-destructive hover:bg-destructive-subtle'
                                    : 'text-foreground hover:bg-accent',
                                item.disabled && 'opacity-50 cursor-not-allowed',
                            )}
                        >
                            {item.icon && <span className="h-4 w-4">{item.icon}</span>}
                            {item.label}
                        </button>
                    ))}
                </div>
            )}
        </div>
    );
}

export { Dropdown };
