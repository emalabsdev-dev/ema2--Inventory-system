import { Card, CardContent } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';

export default function ReportSummaryCards({
    summary,
    loading,
}: {
    summary?: Record<string, unknown>;
    loading: boolean;
}) {
    if (loading)
        return (
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {Array.from({ length: 4 }).map((_, index) => (
                    <Skeleton key={index} className="h-24" />
                ))}
            </div>
        );
    const entries = Object.entries(summary ?? {}).slice(0, 8);
    return (
        <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            {entries.map(([key, value]) => (
                <Card key={key}>
                    <CardContent className="p-4">
                        <p className="text-xs uppercase tracking-wide text-muted-foreground">
                            {key.replaceAll('_', ' ')}
                        </p>
                        <p className="mt-2 text-2xl font-semibold">{String(value ?? '0')}</p>
                    </CardContent>
                </Card>
            ))}
        </div>
    );
}
