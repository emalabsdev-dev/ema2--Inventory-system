import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import type { ReportPayload } from '@/types';

export default function ReportPreview({ report }: { report?: ReportPayload }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Vista previa</CardTitle>
            </CardHeader>
            <CardContent className="space-y-3 text-sm">
                <div className="flex items-center justify-between">
                    <span>Reporte</span>
                    <Badge>{report?.meta.title ?? 'Cargando'}</Badge>
                </div>
                <div className="flex items-center justify-between">
                    <span>Filas</span>
                    <strong>{report?.rows.length ?? 0}</strong>
                </div>
                <div className="flex items-center justify-between">
                    <span>Generado</span>
                    <span>
                        {report
                            ? new Date(report.meta.generated_at).toLocaleString('es-ES')
                            : '...'}
                    </span>
                </div>
            </CardContent>
        </Card>
    );
}
