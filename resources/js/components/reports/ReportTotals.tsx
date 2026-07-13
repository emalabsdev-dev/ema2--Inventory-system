import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

export default function ReportTotals({ totals }: { totals?: Record<string, unknown> }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Totales</CardTitle>
            </CardHeader>
            <CardContent className="grid gap-3 sm:grid-cols-2">
                {Object.entries(totals ?? {}).map(([key, value]) => (
                    <div key={key} className="rounded-lg bg-muted/30 p-3">
                        <p className="text-xs uppercase text-muted-foreground">
                            {key.replaceAll('_', ' ')}
                        </p>
                        <p className="text-xl font-semibold">{String(value)}</p>
                    </div>
                ))}
            </CardContent>
        </Card>
    );
}
