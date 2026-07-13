import { useEffect, useState, useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import { DataTable, type Column } from '@/components/shared/DataTable';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import AuditActionBadge from '@/components/audit-logs/AuditActionBadge';
import AuditLogFilters from '@/components/audit-logs/AuditLogFilters';
import AuditLogPreviewPanel from '@/components/audit-logs/AuditLogPreviewPanel';
import AuditLogStatsCards from '@/components/audit-logs/AuditLogStatsCards';
import AuditLogTimeline from '@/components/audit-logs/AuditLogTimeline';
import { auditLogExportUrl, fetchAuditLogs, fetchAuditLogStats } from '@/lib/api/auditLogs';
import { useAuthStore } from '@/stores/authStore';
import type { AuditLog } from '@/types';
import { Download, FileSpreadsheet, ShieldCheck } from 'lucide-react';

export default function AuditLogsListPage() {
    useEffect(() => {
        document.title = 'Auditoría - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const user = useAuthStore((s) => s.user);
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [moduleFilter, setModuleFilter] = useState('');
    const [actionFilter, setActionFilter] = useState('');
    const [dateFrom, setDateFrom] = useState('');
    const [dateTo, setDateTo] = useState('');
    const [ip, setIp] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [previewId, setPreviewId] = useState<string | null>(null);
    const canExport = user?.permissions?.includes('audit.export');

    const filters = {
        page,
        per_page: 15,
        search,
        module: moduleFilter,
        action: actionFilter,
        date_from: dateFrom,
        date_to: dateTo,
        ip,
        sort_by: sortBy,
        sort_dir: sortDir,
    };

    const { data: stats } = useQuery({
        queryKey: ['audit-log-stats'],
        queryFn: fetchAuditLogStats,
    });
    const { data, isLoading } = useQuery({
        queryKey: ['audit-logs', filters],
        queryFn: () => fetchAuditLogs(filters),
        placeholderData: (prev) => prev,
    });

    const handleSort = useCallback(
        (key: string) => {
            if (sortBy === key) {
                setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
            } else {
                setSortBy(key);
                setSortDir('asc');
            }
            setPage(1);
        },
        [sortBy],
    );

    const resetPage = (callback: () => void) => {
        callback();
        setPage(1);
    };

    const logs = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    const columns: Column<AuditLog>[] = [
        {
            key: 'created_at',
            header: 'Fecha',
            sortable: true,
            render: (log) => (
                <span className="text-sm text-muted-foreground">
                    {new Date(log.created_at).toLocaleString('es-ES')}
                </span>
            ),
        },
        {
            key: 'user',
            header: 'Usuario',
            render: (log) => (
                <div>
                    <p className="text-sm font-medium">{log.user?.name ?? 'Sistema'}</p>
                    <p className="text-xs text-muted-foreground">
                        {log.user?.email ?? 'Automático'}
                    </p>
                </div>
            ),
        },
        {
            key: 'module',
            header: 'Módulo',
            sortable: true,
            render: (log) => (
                <span className="text-sm font-semibold capitalize">
                    {log.module.replaceAll('_', ' ')}
                </span>
            ),
        },
        {
            key: 'action',
            header: 'Acción',
            sortable: true,
            render: (log) => <AuditActionBadge action={log.action} />,
        },
        {
            key: 'model_type',
            header: 'Registro',
            hideOnMobile: true,
            render: (log) => (
                <div>
                    <p className="text-sm">{log.model_type?.split('\\').pop() ?? '-'}</p>
                    <p className="text-xs text-muted-foreground truncate max-w-[160px]">
                        {log.model_id ?? '-'}
                    </p>
                </div>
            ),
        },
        {
            key: 'ip_address',
            header: 'IP',
            sortable: true,
            hideOnMobile: true,
            render: (log) => (
                <span className="text-sm text-muted-foreground">{log.ip_address ?? '-'}</span>
            ),
        },
    ];

    const exportFilters = {
        search,
        module: moduleFilter,
        action: actionFilter,
        date_from: dateFrom,
        date_to: dateTo,
        ip,
        sort_by: sortBy,
        sort_dir: sortDir,
    };

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Auditoría</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Trazabilidad empresarial de acciones críticas, usuarios, modelos y cambios
                    </p>
                </div>
                {canExport && (
                    <div className="flex items-center gap-2">
                        <Button
                            variant="outline"
                            onClick={() =>
                                window.location.assign(auditLogExportUrl(exportFilters, 'csv'))
                            }
                        >
                            <Download className="h-4 w-4" />
                            CSV
                        </Button>
                        <Button
                            variant="outline"
                            onClick={() =>
                                window.location.assign(auditLogExportUrl(exportFilters, 'excel'))
                            }
                        >
                            <FileSpreadsheet className="h-4 w-4" />
                            Excel
                        </Button>
                    </div>
                )}
            </div>

            <AuditLogStatsCards stats={stats} />

            <div className="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-6">
                <div className="space-y-6 min-w-0">
                    <AuditLogFilters
                        module={moduleFilter}
                        action={actionFilter}
                        dateFrom={dateFrom}
                        dateTo={dateTo}
                        ip={ip}
                        onModuleChange={(value) => resetPage(() => setModuleFilter(value))}
                        onActionChange={(value) => resetPage(() => setActionFilter(value))}
                        onDateFromChange={(value) => resetPage(() => setDateFrom(value))}
                        onDateToChange={(value) => resetPage(() => setDateTo(value))}
                        onIpChange={(value) => resetPage(() => setIp(value))}
                    />

                    <div className="flex items-center gap-3">
                        <div className="flex-1 max-w-sm">
                            <SearchInput
                                value={search}
                                onChange={(value) => resetPage(() => setSearch(value))}
                                placeholder="Buscar evento, usuario, IP o modelo..."
                            />
                        </div>
                        <div className="hidden md:flex items-center gap-2 text-sm text-muted-foreground">
                            <ShieldCheck className="h-4 w-4 text-primary" />
                            Solo lectura e inmutable
                        </div>
                    </div>

                    <div className="flex gap-6">
                        <div className="flex-1 min-w-0">
                            <DataTable
                                columns={columns}
                                data={logs}
                                loading={isLoading}
                                emptyTitle="Sin eventos de auditoría"
                                emptyDescription="Los eventos aparecerán cuando existan acciones críticas."
                                getRowId={(log) => log.id}
                                sortBy={sortBy}
                                sortDir={sortDir}
                                onSort={handleSort}
                                onRowClick={(log) => setPreviewId(log.id)}
                                rows={8}
                                actions={(log) => (
                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        onClick={(e) => {
                                            e.stopPropagation();
                                            navigate(`/audit-logs/${log.id}`);
                                        }}
                                    >
                                        Detalle
                                    </Button>
                                )}
                            />
                            {pagination && (
                                <Pagination
                                    currentPage={pagination.currentPage}
                                    lastPage={pagination.lastPage}
                                    total={pagination.total}
                                    onPageChange={setPage}
                                />
                            )}
                        </div>
                        <div className="hidden xl:block shrink-0">
                            <AuditLogPreviewPanel
                                auditLogId={previewId}
                                onClose={() => setPreviewId(null)}
                            />
                        </div>
                    </div>
                </div>
                <AuditLogTimeline logs={logs} />
            </div>
        </div>
    );
}
