import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import { Bar, BarChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';

export default function ReportCharts({
    data,
    loading,
}: {
    data?: { label: string; value: number }[];
    loading: boolean;
}) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Visualización</CardTitle>
            </CardHeader>
            <CardContent className="h-80">
                {loading ? (
                    <Skeleton className="h-full" />
                ) : (
                    <ResponsiveContainer width="100%" height="100%">
                        <BarChart data={data ?? []}>
                            <CartesianGrid strokeDasharray="3 3" />
                            <XAxis dataKey="label" />
                            <YAxis />
                            <Tooltip />
                            <Bar dataKey="value" fill="#2563eb" />
                        </BarChart>
                    </ResponsiveContainer>
                )}
            </CardContent>
        </Card>
    );
}
