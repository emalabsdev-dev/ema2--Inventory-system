import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Skeleton } from '@/components/ui/skeleton';
import type { DashboardCharts as Charts } from '@/types';
import {
    Area,
    AreaChart,
    Bar,
    BarChart,
    CartesianGrid,
    Cell,
    Pie,
    PieChart,
    ResponsiveContainer,
    Tooltip,
    XAxis,
    YAxis,
} from 'recharts';

const colors = ['#2563eb', '#16a34a', '#f59e0b', '#dc2626', '#7c3aed', '#0891b2', '#ea580c'];

function ChartCard({ title, children }: { title: string; children: React.ReactNode }) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>{title}</CardTitle>
            </CardHeader>
            <CardContent className="h-72">{children}</CardContent>
        </Card>
    );
}

export default function DashboardCharts({
    charts,
    loading,
}: {
    charts?: Charts;
    loading: boolean;
}) {
    if (loading || !charts) {
        return (
            <div className="grid gap-6 xl:grid-cols-2">
                {Array.from({ length: 6 }).map((_, index) => (
                    <Skeleton key={index} className="h-80" />
                ))}
            </div>
        );
    }

    return (
        <div className="grid gap-6 xl:grid-cols-2">
            <ChartCard title="Ventas últimos 12 meses">
                <ResponsiveContainer width="100%" height="100%">
                    <AreaChart data={charts.sales_last_12_months}>
                        <CartesianGrid strokeDasharray="3 3" />
                        <XAxis dataKey="label" />
                        <YAxis />
                        <Tooltip />
                        <Area
                            type="monotone"
                            dataKey="value"
                            stroke="#2563eb"
                            fill="#2563eb"
                            fillOpacity={0.15}
                        />
                    </AreaChart>
                </ResponsiveContainer>
            </ChartCard>
            <ChartCard title="Compras últimos 12 meses">
                <ResponsiveContainer width="100%" height="100%">
                    <AreaChart data={charts.purchases_last_12_months}>
                        <CartesianGrid strokeDasharray="3 3" />
                        <XAxis dataKey="label" />
                        <YAxis />
                        <Tooltip />
                        <Area
                            type="monotone"
                            dataKey="value"
                            stroke="#16a34a"
                            fill="#16a34a"
                            fillOpacity={0.15}
                        />
                    </AreaChart>
                </ResponsiveContainer>
            </ChartCard>
            <ChartCard title="Movimientos de inventario">
                <ResponsiveContainer width="100%" height="100%">
                    <BarChart data={charts.inventory_movements}>
                        <CartesianGrid strokeDasharray="3 3" />
                        <XAxis dataKey="label" />
                        <YAxis />
                        <Tooltip />
                        <Bar dataKey="value" fill="#7c3aed" />
                    </BarChart>
                </ResponsiveContainer>
            </ChartCard>
            <ChartCard title="Estados comerciales">
                <ResponsiveContainer width="100%" height="100%">
                    <BarChart data={[...charts.sales_by_status, ...charts.purchases_by_status]}>
                        <CartesianGrid strokeDasharray="3 3" />
                        <XAxis dataKey="label" />
                        <YAxis />
                        <Tooltip />
                        <Bar dataKey="value" fill="#0891b2" />
                    </BarChart>
                </ResponsiveContainer>
            </ChartCard>
            <ChartCard title="Stock por almacén">
                <ResponsiveContainer width="100%" height="100%">
                    <BarChart data={charts.stock_by_warehouse}>
                        <CartesianGrid strokeDasharray="3 3" />
                        <XAxis dataKey="name" />
                        <YAxis />
                        <Tooltip />
                        <Bar dataKey="quantity" fill="#f59e0b" />
                    </BarChart>
                </ResponsiveContainer>
            </ChartCard>
            <ChartCard title="Notificaciones por nivel">
                <ResponsiveContainer width="100%" height="100%">
                    <PieChart>
                        <Pie
                            data={charts.notifications_by_level}
                            dataKey="value"
                            nameKey="label"
                            outerRadius={95}
                        >
                            {charts.notifications_by_level.map((_, index) => (
                                <Cell key={index} fill={colors[index % colors.length]} />
                            ))}
                        </Pie>
                        <Tooltip />
                    </PieChart>
                </ResponsiveContainer>
            </ChartCard>
        </div>
    );
}
