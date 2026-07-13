import * as React from 'react';
import { cn } from '@/lib/utils';

interface PopoverProps {
    content: React.ReactNode;
    children: React.ReactNode;
    align?: 'start' | 'end' | 'center';
    className?: string;
}

function Popover({ content, children, align = 'center', className }: PopoverProps) {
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
                        'absolute z-50 mt-1.5 rounded-xl border border-border/50 bg-card p-4 shadow-lg animate-scale-in min-w-[200px]',
                        align === 'end'
                            ? 'right-0'
                            : align === 'start'
                              ? 'left-0'
                              : 'left-1/2 -translate-x-1/2',
                    )}
                >
                    {content}
                </div>
            )}
        </div>
    );
}

export { Popover };
