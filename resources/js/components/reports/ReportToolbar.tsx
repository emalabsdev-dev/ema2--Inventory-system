import { Button } from '@/components/ui/button';
import type { ReportType } from '@/types';
import { RefreshCw } from 'lucide-react';

export default function ReportToolbar({
    reports,
    active,
    onSelect,
    onRefresh,
}: {
    reports: { type: ReportType; label: string }[];
    active: ReportType;
    onSelect: (type: ReportType) => void;
    onRefresh: () => void;
}) {
    return (
        <div className="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div className="flex gap-2 overflow-x-auto pb-1">
                {reports.map((report) => (
                    <button
                        key={report.type}
                        onClick={() => onSelect(report.type)}
                        className={`shrink-0 rounded-full border px-4 py-2 text-sm font-medium ${active === report.type ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-card hover:bg-accent'}`}
                    >
                        {report.label}
                    </button>
                ))}
            </div>
            <Button variant="outline" onClick={onRefresh}>
                <RefreshCw className="h-4 w-4" />
                Actualizar
            </Button>
        </div>
    );
}
