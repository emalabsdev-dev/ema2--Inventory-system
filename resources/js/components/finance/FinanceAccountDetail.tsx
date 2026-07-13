import { useState } from 'react';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { FileText, Paperclip, Trash2 } from 'lucide-react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import ConfirmDialog from '@/components/shared/ConfirmDialog';
import FinanceStatusBadge from '@/components/finance/FinanceStatusBadge';
import {
    deleteDocumentAttachment,
    fetchDocumentAttachments,
    fetchDocumentTimeline,
    uploadDocumentAttachment,
    type DocumentType,
} from '@/lib/api/documents';
import { toast } from '@/components/ui/toast';
import type { AccountsPayable, AccountsReceivable } from '@/types';

type Account = AccountsReceivable | AccountsPayable;

export default function FinanceAccountDetail({
    account,
    title,
}: {
    account: Account;
    title: string;
}) {
    const queryClient = useQueryClient();
    const documentType: DocumentType =
        'purchase_order_id' in account ? 'accounts-payable' : 'accounts-receivable';
    const isCollection = documentType === 'accounts-receivable';
    const [file, setFile] = useState<File | null>(null);
    const [notes, setNotes] = useState('');
    const [attachmentToDelete, setAttachmentToDelete] = useState<string | null>(null);
    const progress =
        account.total_amount > 0
            ? Math.min(100, Math.round((account.paid_amount / account.total_amount) * 100))
            : 0;

    const attachmentKey = ['document-attachments', documentType, account.id];
    const timelineKey = ['document-timeline', documentType, account.id];
    const { data: attachments = [] } = useQuery({
        queryKey: attachmentKey,
        queryFn: () => fetchDocumentAttachments(documentType, account.id),
    });
    const { data: timeline = [] } = useQuery({
        queryKey: timelineKey,
        queryFn: () => fetchDocumentTimeline(documentType, account.id),
    });

    const uploadMutation = useMutation({
        mutationFn: () =>
            uploadDocumentAttachment(documentType, account.id, file!, notes || undefined),
        onSuccess: () => {
            queryClient.invalidateQueries({ queryKey: attachmentKey });
            queryClient.invalidateQueries({ queryKey: timelineKey });
            setFile(null);
            setNotes('');
            toast({ variant: 'success', title: 'Adjunto cargado' });
        },
    });
    const deleteMutation = useMutation({
        mutationFn: deleteDocumentAttachment,
        onSuccess: () => {
            setAttachmentToDelete(null);
            queryClient.invalidateQueries({ queryKey: attachmentKey });
            queryClient.invalidateQueries({ queryKey: timelineKey });
            toast({ variant: 'success', title: 'Adjunto eliminado' });
        },
    });

    return (
        <div className="grid gap-6 lg:grid-cols-[1fr_380px]">
            <div className="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>{title}</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-3 sm:grid-cols-3">
                            <Metric label="Total" value={money(account.total_amount)} />
                            <Metric
                                label={isCollection ? 'Cobrado' : 'Pagado'}
                                value={money(account.paid_amount)}
                            />
                            <Metric
                                label="Pendiente"
                                value={money(account.pending_amount)}
                                strong
                            />
                        </div>
                        <div className="space-y-2">
                            <div className="flex items-center justify-between text-xs text-muted-foreground">
                                <span>{isCollection ? 'Avance de cobro' : 'Avance de pago'}</span>
                                <span>{progress}%</span>
                            </div>
                            <div className="h-2 rounded-full bg-muted overflow-hidden">
                                <div
                                    className="h-full rounded-full bg-primary transition-all"
                                    style={{ width: `${progress}%` }}
                                />
                            </div>
                        </div>
                        <div className="grid gap-3 sm:grid-cols-2">
                            <Row label="Emisión" value={date(account.issued_at)} />
                            <Row
                                label="Vencimiento"
                                value={account.due_at ? date(account.due_at) : '-'}
                            />
                        </div>
                        <FinanceStatusBadge status={account.status} />
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Adjuntos documentales</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <div className="grid gap-3 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                            <div className="space-y-1.5">
                                <Label>Archivo</Label>
                                <Input
                                    type="file"
                                    accept=".pdf,.jpg,.jpeg,.png,.xlsx,.csv,.docx"
                                    onChange={(event) => setFile(event.target.files?.[0] ?? null)}
                                />
                            </div>
                            <div className="space-y-1.5">
                                <Label>Notas</Label>
                                <Input
                                    value={notes}
                                    onChange={(event) => setNotes(event.target.value)}
                                    placeholder="Descripción opcional"
                                />
                            </div>
                            <Button
                                loading={uploadMutation.isPending}
                                disabled={!file}
                                onClick={() => uploadMutation.mutate()}
                            >
                                <Paperclip className="h-4 w-4" />
                                Subir
                            </Button>
                        </div>
                        {attachments.length ? (
                            <div className="space-y-2">
                                {attachments.map((attachment) => (
                                    <div
                                        key={attachment.id}
                                        className="flex items-center justify-between gap-3 rounded-lg border border-border/40 bg-muted/20 p-3"
                                    >
                                        <div className="min-w-0">
                                            <a
                                                className="truncate text-sm font-semibold text-primary hover:underline"
                                                href={attachment.preview_url}
                                                target="_blank"
                                                rel="noreferrer"
                                            >
                                                <FileText className="mr-2 inline h-4 w-4" />
                                                {attachment.original_name}
                                            </a>
                                            <p className="text-xs text-muted-foreground">
                                                {formatBytes(attachment.size)} ·{' '}
                                                {date(attachment.created_at)}
                                            </p>
                                            {attachment.notes && (
                                                <p className="mt-1 text-xs">{attachment.notes}</p>
                                            )}
                                        </div>
                                        <div className="flex shrink-0 gap-1">
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                onClick={() =>
                                                    window.open(attachment.download_url, '_blank')
                                                }
                                            >
                                                Descargar
                                            </Button>
                                            <Button
                                                variant="ghost"
                                                size="icon-sm"
                                                loading={
                                                    deleteMutation.isPending &&
                                                    attachmentToDelete === attachment.id
                                                }
                                                onClick={() => setAttachmentToDelete(attachment.id)}
                                            >
                                                <Trash2 className="h-4 w-4" />
                                            </Button>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <p className="text-sm text-muted-foreground">
                                Sin adjuntos registrados.
                            </p>
                        )}
                    </CardContent>
                </Card>
            </div>

            <div className="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>{isCollection ? 'Cobros' : 'Pagos'}</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-2">
                        {account.payments?.length ? (
                            account.payments.map((payment) => (
                                <div
                                    key={payment.id}
                                    className="rounded-lg border border-border/40 bg-muted/20 p-3"
                                >
                                    <div className="flex items-center justify-between">
                                        <span className="font-semibold">
                                            {money(payment.amount)}
                                        </span>
                                        <span className="text-xs text-muted-foreground">
                                            {date(payment.paid_at)}
                                        </span>
                                    </div>
                                    <p className="mt-1 text-xs text-muted-foreground">
                                        {payment.payment_method}{' '}
                                        {payment.reference ? `· ${payment.reference}` : ''}
                                    </p>
                                    {payment.notes && (
                                        <p className="mt-1 text-xs">{payment.notes}</p>
                                    )}
                                </div>
                            ))
                        ) : (
                            <p className="text-sm text-muted-foreground">
                                Sin {isCollection ? 'cobros' : 'pagos'} registrados.
                            </p>
                        )}
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Timeline</CardTitle>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        {timeline.length ? (
                            timeline.map((item, index) => (
                                <div
                                    key={`${item.type}-${item.occurred_at}-${index}`}
                                    className="border-l-2 border-primary/30 pl-3"
                                >
                                    <div className="flex items-center justify-between gap-2">
                                        <p className="text-sm font-semibold">{item.title}</p>
                                        <span className="text-[11px] text-muted-foreground">
                                            {item.occurred_at ? date(item.occurred_at) : '-'}
                                        </span>
                                    </div>
                                    {item.description && (
                                        <p className="text-xs text-muted-foreground">
                                            {item.description}
                                        </p>
                                    )}
                                    {item.user && (
                                        <p className="text-[11px] text-muted-foreground">
                                            Usuario: {item.user}
                                        </p>
                                    )}
                                </div>
                            ))
                        ) : (
                            <p className="text-sm text-muted-foreground">
                                Sin eventos cronológicos.
                            </p>
                        )}
                    </CardContent>
                </Card>
            </div>
            <ConfirmDialog
                open={attachmentToDelete !== null}
                title="Eliminar adjunto"
                message="Esta acción eliminará el adjunto documental y no se puede deshacer."
                confirmLabel="Eliminar"
                loading={deleteMutation.isPending}
                onCancel={() => setAttachmentToDelete(null)}
                onConfirm={() => {
                    if (attachmentToDelete) deleteMutation.mutate(attachmentToDelete);
                }}
            />
        </div>
    );
}

function Metric({ label, value, strong }: { label: string; value: string; strong?: boolean }) {
    return (
        <div className="rounded-xl border border-border/50 bg-card/60 p-3">
            <p className="text-xs text-muted-foreground">{label}</p>
            <p
                className={
                    strong ? 'mt-1 text-lg font-bold text-primary' : 'mt-1 text-lg font-semibold'
                }
            >
                {value}
            </p>
        </div>
    );
}
function Row({ label, value }: { label: string; value: string }) {
    return (
        <div className="flex items-center justify-between text-sm">
            <span className="text-muted-foreground">{label}</span>
            <span className="font-medium">{value}</span>
        </div>
    );
}
function money(value: number) {
    return (
        '$' + value.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
    );
}
function date(value: string) {
    return new Date(value).toLocaleDateString('es-ES');
}
function formatBytes(value: number) {
    if (value < 1024) return `${value} B`;
    if (value < 1024 * 1024) return `${(value / 1024).toFixed(1)} KB`;
    return `${(value / 1024 / 1024).toFixed(1)} MB`;
}
