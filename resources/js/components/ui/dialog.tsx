import * as React from 'react';
import { cn } from '@/lib/utils';
import { X } from 'lucide-react';

interface DialogProps {
    open: boolean;
    onClose: () => void;
    title?: string;
    description?: string;
    children: React.ReactNode;
    className?: string;
}

function Dialog({ open, onClose, title, description, children, className }: DialogProps) {
    React.useEffect(() => {
        if (!open) return;
        const handler = (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
        };
        document.addEventListener('keydown', handler);
        return () => document.removeEventListener('keydown', handler);
    }, [open, onClose]);

    if (!open) return null;

    return (
        <div className="fixed inset-0 z-50 animate-fade-in">
            <div className="fixed inset-0 bg-black/40 backdrop-blur-sm" onClick={onClose} />
            <div className="fixed inset-0 flex items-center justify-center p-4">
                <div
                    role="dialog"
                    aria-modal="true"
                    className={cn(
                        'relative w-full max-w-lg rounded-2xl border border-border/50 bg-card p-6 shadow-2xl animate-scale-in',
                        className,
                    )}
                >
                    <div className="flex items-start justify-between mb-4">
                        <div>
                            {title && <h2 className="text-lg font-semibold">{title}</h2>}
                            {description && (
                                <p className="text-sm text-muted-foreground mt-1">{description}</p>
                            )}
                        </div>
                        <button
                            onClick={onClose}
                            className="p-1 rounded-lg text-muted-foreground hover:text-foreground hover:bg-accent transition-colors"
                        >
                            <X className="h-4 w-4" />
                        </button>
                    </div>
                    {children}
                </div>
            </div>
        </div>
    );
}

export { Dialog };
