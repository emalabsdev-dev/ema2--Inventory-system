import * as React from 'react';
import { cn } from '@/lib/utils';
import { X, CheckCircle, AlertCircle, AlertTriangle, Info } from 'lucide-react';

interface ToastData {
    id: string;
    title: string;
    description?: string;
    variant?: 'success' | 'error' | 'warning' | 'info';
}

interface ToastProps {
    open: boolean;
    onClose: () => void;
    title: string;
    description?: string;
    variant?: 'success' | 'error' | 'warning' | 'info';
    duration?: number;
}

const icons = {
    success: CheckCircle,
    error: AlertCircle,
    warning: AlertTriangle,
    info: Info,
};

const styles: Record<string, string> = {
    success: 'border-success/20 bg-success-subtle text-success',
    error: 'border-destructive/20 bg-destructive-subtle text-destructive',
    warning: 'border-warning/20 bg-warning-subtle text-warning',
    info: 'border-info/20 bg-info-subtle text-info',
};

function Toast({
    open,
    onClose,
    title,
    description,
    variant = 'info',
    duration = 4000,
}: ToastProps) {
    const Icon = icons[variant];

    React.useEffect(() => {
        if (!open) return;
        const timer = setTimeout(onClose, duration);
        return () => clearTimeout(timer);
    }, [open, onClose, duration]);

    if (!open) return null;

    return (
        <div
            className={cn(
                'flex items-start gap-3 rounded-xl border p-4 shadow-lg',
                styles[variant],
            )}
        >
            <Icon className="h-5 w-5 shrink-0 mt-0.5" />
            <div className="flex-1 min-w-0">
                <p className="text-sm font-semibold">{title}</p>
                {description && <p className="text-sm opacity-80 mt-0.5">{description}</p>}
            </div>
            <button
                onClick={onClose}
                className="shrink-0 p-0.5 rounded hover:opacity-70 transition-opacity"
            >
                <X className="h-4 w-4" />
            </button>
        </div>
    );
}

// ─── Global Toast System ──────────────────────────────────────────

type ToastListener = (toasts: ToastData[]) => void;

let globalToasts: ToastData[] = [];
const listeners = new Set<ToastListener>();

function emit() {
    listeners.forEach((l) => l([...globalToasts]));
}

function toast(data: Omit<ToastData, 'id'>) {
    const id = Math.random().toString(36).slice(2, 10);
    globalToasts = [...globalToasts, { ...data, id }];
    emit();
    setTimeout(
        () => {
            globalToasts = globalToasts.filter((t) => t.id !== id);
            emit();
        },
        data.variant === 'error' ? 6000 : 4000,
    );
}

function removeToast(id: string) {
    globalToasts = globalToasts.filter((t) => t.id !== id);
    emit();
}

function ToastContainer() {
    const [items, setItems] = React.useState<ToastData[]>([]);

    React.useEffect(() => {
        const handler: ToastListener = (updated) => setItems(updated);
        listeners.add(handler);
        return () => {
            listeners.delete(handler);
        };
    }, []);

    if (items.length === 0) return null;

    return (
        <div className="fixed bottom-4 right-4 z-50 flex flex-col gap-2 max-w-[420px]">
            {items.map((item) => (
                <div key={item.id} className="animate-slide-up">
                    <Toast
                        open
                        onClose={() => removeToast(item.id)}
                        title={item.title}
                        description={item.description}
                        variant={item.variant}
                    />
                </div>
            ))}
        </div>
    );
}

export { Toast, toast, ToastContainer };
