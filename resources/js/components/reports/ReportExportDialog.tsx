import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { ReportFormat } from '@/types';

export default function ReportExportDialog({
    exporting,
    onExport,
}: {
    exporting: boolean;
    onExport: (format: ReportFormat) => void;
}) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Exportaciones</CardTitle>
            </CardHeader>
            <CardContent className="flex flex-wrap gap-2">
                <Button disabled={exporting} onClick={() => onExport('csv')}>
                    CSV
                </Button>
                <Button disabled={exporting} variant="outline" onClick={() => onExport('xlsx')}>
                    Excel .xlsx
                </Button>
                <Button disabled={exporting} variant="outline" onClick={() => onExport('pdf')}>
                    PDF
                </Button>
            </CardContent>
        </Card>
    );
}
