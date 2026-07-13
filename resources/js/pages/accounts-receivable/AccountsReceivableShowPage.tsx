import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { Skeleton } from '@/components/ui/skeleton';
import FinanceAccountDetail from '@/components/finance/FinanceAccountDetail';
import PaymentDialog from '@/components/finance/PaymentDialog';
import {
    fetchAccountsReceivableItem,
    markAccountsReceivablePaid,
    payAccountsReceivable,
} from '@/lib/api/accountsReceivable';
import { toast } from '@/components/ui/toast';
import { ArrowLeft, CreditCard } from 'lucide-react';

export default function AccountsReceivableShowPage() {
    const { id } = useParams<{ id: string }>();
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [payOpen, setPayOpen] = useState(false);
    useEffect(() => {
        document.title = 'Detalle CxC - InventoryPro';
    }, []);
    const { data: account, isLoading } = useQuery({
        queryKey: ['accounts-receivable-item', id],
        queryFn: () => fetchAccountsReceivableItem(id!),
        enabled: !!id,
    });
    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['accounts-receivable-item', id] });
        queryClient.invalidateQueries({ queryKey: ['accounts-receivable'] });
        queryClient.invalidateQueries({ queryKey: ['accounts-receivable-stats'] });
    };
    const payMutation = useMutation({
        mutationFn: (payload: Parameters<typeof payAccountsReceivable>[1]) =>
            payAccountsReceivable(id!, payload),
        onSuccess: () => {
            invalidate();
            setPayOpen(false);
            toast({ variant: 'success', title: 'Cobro registrado' });
        },
    });
    const markPaidMutation = useMutation({
        mutationFn: () => markAccountsReceivablePaid(id!),
        onSuccess: () => {
            invalidate();
            toast({ variant: 'success', title: 'Cuenta saldada' });
        },
    });
    if (isLoading)
        return (
            <div className="max-w-5xl mx-auto space-y-6">
                <Skeleton className="h-10 w-64" />
                <Skeleton className="h-80 w-full" />
            </div>
        );
    if (!account) return <div className="text-center py-20">Cuenta no encontrada</div>;
    return (
        <div className="max-w-5xl mx-auto space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div className="flex items-center gap-4">
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={() => navigate('/accounts-receivable')}
                    >
                        <ArrowLeft className="h-5 w-5" />
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">
                            {account.sale?.invoice_number ?? 'Cuenta por cobrar'}
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            {account.client?.full_name || account.client?.name || 'Cliente general'}
                        </p>
                    </div>
                </div>
                {account.pending_amount > 0 && account.status !== 'cancelled' && (
                    <div className="flex gap-2">
                        <Button
                            variant="outline"
                            loading={markPaidMutation.isPending}
                            onClick={() => markPaidMutation.mutate()}
                        >
                            Marcar cobrada
                        </Button>
                        <Button onClick={() => setPayOpen(true)}>
                            <CreditCard className="h-4 w-4" />
                            Registrar cobro
                        </Button>
                    </div>
                )}
            </div>
            <FinanceAccountDetail account={account} title="Resumen de cobro" />
            <PaymentDialog
                kind="collection"
                open={payOpen}
                pendingAmount={account.pending_amount}
                loading={payMutation.isPending}
                onCancel={() => setPayOpen(false)}
                onConfirm={(payload) => payMutation.mutate(payload)}
            />
        </div>
    );
}
