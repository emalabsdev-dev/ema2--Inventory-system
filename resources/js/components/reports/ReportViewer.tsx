import ReportCharts from '@/components/reports/ReportCharts';
import ReportPreview from '@/components/reports/ReportPreview';
import ReportTable from '@/components/reports/ReportTable';
import ReportTotals from '@/components/reports/ReportTotals';
import type { ReportPayload } from '@/types';

export default function ReportViewer({
    report,
    loading,
}: {
    report?: ReportPayload;
    loading: boolean;
}) {
    return (
        <div className="grid gap-6 xl:grid-cols-3">
            <div className="space-y-6 xl:col-span-2">
                <ReportCharts data={report?.charts} loading={loading} />
                <ReportTable
                    columns={report?.columns ?? []}
                    rows={report?.rows ?? []}
                    loading={loading}
                />
            </div>
            <div className="space-y-6">
                <ReportPreview report={report} />
                <ReportTotals totals={report?.totals} />
            </div>
        </div>
    );
}
