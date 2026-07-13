import ReportExportDialog from '@/components/reports/ReportExportDialog';
import ReportFilters from '@/components/reports/ReportFilters';
import ReportSummaryCards from '@/components/reports/ReportSummaryCards';
import ReportToolbar from '@/components/reports/ReportToolbar';
import ReportViewer from '@/components/reports/ReportViewer';
import { Card, CardContent } from '@/components/ui/card';
import { toast } from '@/components/ui/toast';
import { exportReport, fetchReport, fetchReportsOverview } from '@/lib/api/reports';
import { useAuthStore } from '@/stores/authStore';
import type { ReportCenterFilters, ReportFormat, ReportType } from '@/types';
import { useQuery } from '@tanstack/react-query';
import { useEffect, useState } from 'react';

const fallbackReports: { type: ReportType; label: string }[] = [
    { type: 'inventory', label: 'Inventario' },
    { type: 'purchases', label: 'Compras' },
    { type: 'sales', label: 'Ventas' },
    { type: 'transfers', label: 'Transferencias' },
    { type: 'stock-counts', label: 'Conteos físicos' },
    { type: 'customer-returns', label: 'Dev. clientes' },
    { type: 'supplier-returns', label: 'Dev. proveedores' },
    { type: 'kardex', label: 'Kardex' },
    { type: 'accounts-payable', label: 'CxP' },
    { type: 'accounts-receivable', label: 'CxC' },
    { type: 'activity', label: 'Actividad' },
    { type: 'profit-loss', label: 'Resumen' },
];

export default function ReportsCenterPage() {
    useEffect(() => {
        document.title = 'Centro de Reportes - InventoryPro';
    }, []);
    const user = useAuthStore((state) => state.user);
    const canExport =
        user?.permissions?.includes('reports.export') ||
        user?.permissions?.includes('report.export');
    const [active, setActive] = useState<ReportType>('inventory');
    const [filters, setFilters] = useState<ReportCenterFilters>({});
    const [exporting, setExporting] = useState(false);

    const overview = useQuery({
        queryKey: ['reports-overview', filters],
        queryFn: () => fetchReportsOverview(filters),
    });
    const report = useQuery({
        queryKey: ['report-center', active, filters],
        queryFn: () => fetchReport(active, filters),
    });
    const reports = overview.data?.reports?.length ? overview.data.reports : fallbackReports;

    const handleExport = async (format: ReportFormat) => {
        try {
            setExporting(true);
            const blob = await exportReport(active, format, filters);
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `reporte-${active}.${format}`;
            link.click();
            URL.revokeObjectURL(url);
            toast({ variant: 'success', title: 'Reporte exportado' });
        } catch {
            toast({ variant: 'error', title: 'No se pudo exportar el reporte' });
        } finally {
            setExporting(false);
        }
    };

    return (
        <div className="space-y-6 animate-fade-in">
            <Card className="overflow-hidden bg-gradient-to-br from-primary/10 via-card to-card">
                <CardContent className="p-6">
                    <p className="text-sm font-medium text-primary">InventoryPro</p>
                    <h1 className="mt-1 text-3xl font-bold tracking-tight">
                        Centro de Reportes Empresariales
                    </h1>
                    <p className="mt-2 max-w-3xl text-sm text-muted-foreground">
                        Reportes ejecutivos de inventario, compras, ventas, transferencias, conteos,
                        devoluciones, kardex, finanzas, usuarios, auditoría y notificaciones.
                    </p>
                </CardContent>
            </Card>

            <ReportToolbar
                reports={reports}
                active={active}
                onSelect={setActive}
                onRefresh={() => {
                    overview.refetch();
                    report.refetch();
                }}
            />
            <ReportFilters filters={filters} onChange={setFilters} />
            <ReportSummaryCards
                summary={report.data?.summary ?? overview.data?.summary}
                loading={report.isLoading || overview.isLoading}
            />

            <div className="grid gap-6 xl:grid-cols-[1fr_320px]">
                <ReportViewer
                    report={report.data}
                    loading={report.isLoading || report.isFetching}
                />
                {canExport ? (
                    <ReportExportDialog exporting={exporting} onExport={handleExport} />
                ) : null}
            </div>
        </div>
    );
}
