import { useEffect, useRef, useCallback } from 'react';
import { Button } from '@/components/ui/button';
import { Loader2, AlertTriangle } from 'lucide-react';

interface ConfirmDialogProps {
    open: boolean;
    title: string;
    message: string;
    confirmLabel?: string;
    cancelLabel?: string;
    variant?: 'default' | 'destructive';
    loading?: boolean;
    onConfirm: () => void;
    onCancel: () => void;
}

const TITLE_ID = 'confirm-dialog-title';

export default function ConfirmDialog({
    open,
    title,
    message,
    confirmLabel = 'Confirmar',
    cancelLabel = 'Cancelar',
    variant = 'destructive',
    loading = false,
    onConfirm,
    onCancel,
}: ConfirmDialogProps) {
    const cancelRef = useRef<HTMLButtonElement>(null);

    const handleKeyDown = useCallback(
        (e: KeyboardEvent) => {
            if (e.key === 'Escape') onCancel();
            if (e.key === 'Enter' && !loading) onConfirm();
        },
        [onCancel, onConfirm, loading],
    );

    useEffect(() => {
        if (!open) return;
        document.addEventListener('keydown', handleKeyDown);
        cancelRef.current?.focus();
        return () => document.removeEventListener('keydown', handleKeyDown);
    }, [open, handleKeyDown]);

    if (!open) return null;

    return (
        <div className="fixed inset-0 z-50 animate-fade-in">
            <div className="fixed inset-0 bg-black/40 backdrop-blur-sm" onClick={onCancel} />
            <div className="fixed inset-0 flex items-center justify-center p-4">
                <div
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby={TITLE_ID}
                    className="relative w-full max-w-sm rounded-2xl border border-border/50 bg-card p-6 shadow-2xl animate-scale-in"
                >
                    <div className="flex items-center gap-3 mb-4">
                        <div
                            className={
                                variant === 'destructive'
                                    ? 'flex items-center justify-center w-10 h-10 rounded-xl bg-destructive-subtle text-destructive'
                                    : 'flex items-center justify-center w-10 h-10 rounded-xl bg-primary-subtle text-primary'
                            }
                        >
                            <AlertTriangle className="h-5 w-5" />
                        </div>
                        <h2 id={TITLE_ID} className="text-lg font-semibold">
                            {title}
                        </h2>
                    </div>
                    <p className="text-sm text-muted-foreground">{message}</p>
                    <div className="mt-6 flex justify-end gap-3">
                        <Button
                            ref={cancelRef}
                            variant="outline"
                            onClick={onCancel}
                            disabled={loading}
                        >
                            {cancelLabel}
                        </Button>
                        <Button variant={variant} onClick={onConfirm} disabled={loading}>
                            {loading && <Loader2 className="h-4 w-4 animate-spin" />}
                            {confirmLabel}
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}
