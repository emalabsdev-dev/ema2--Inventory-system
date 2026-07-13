import { useMemo } from 'react';
import { Skeleton } from '@/components/ui/skeleton';
import { flexRender, getCoreRowModel, useReactTable, type ColumnDef } from '@tanstack/react-table';

export default function ReportTable({
    columns,
    rows,
    loading,
}: {
    columns: string[];
    rows: Record<string, unknown>[];
    loading: boolean;
}) {
    const keys = useMemo(
        () =>
            rows[0]
                ? Object.keys(rows[0])
                : columns.map((column) => column.toLowerCase().replaceAll(' ', '_')),
        [columns, rows],
    );
    const tableColumns = useMemo(
        () =>
            keys.map((key, index): ColumnDef<Record<string, unknown>> => ({
                accessorKey: key,
                header: columns[index] ?? key,
                cell: ({ getValue }) => String(getValue() ?? ''),
            })),
        [columns, keys],
    );
    const table = useReactTable({
        data: rows,
        columns: tableColumns,
        getCoreRowModel: getCoreRowModel(),
    });
    if (loading) return <Skeleton className="h-96" />;

    return (
        <div className="overflow-hidden rounded-xl border border-border/50">
            <div className="overflow-x-auto">
                <table className="w-full text-sm">
                    <thead className="bg-muted/50">
                        {table.getHeaderGroups().map((group) => (
                            <tr key={group.id}>
                                {group.headers.map((header) => (
                                    <th
                                        key={header.id}
                                        className="whitespace-nowrap px-4 py-3 text-left font-semibold"
                                    >
                                        {flexRender(
                                            header.column.columnDef.header,
                                            header.getContext(),
                                        )}
                                    </th>
                                ))}
                            </tr>
                        ))}
                    </thead>
                    <tbody>
                        {table.getRowModel().rows.map((row) => (
                            <tr
                                key={row.id}
                                className="border-t border-border/40 hover:bg-muted/30"
                            >
                                {row.getVisibleCells().map((cell) => (
                                    <td key={cell.id} className="whitespace-nowrap px-4 py-3">
                                        {flexRender(cell.column.columnDef.cell, cell.getContext())}
                                    </td>
                                ))}
                            </tr>
                        ))}
                    </tbody>
                </table>
                {rows.length === 0 ? (
                    <div className="p-8 text-center text-sm text-muted-foreground">
                        Sin resultados para los filtros seleccionados.
                    </div>
                ) : null}
            </div>
        </div>
    );
}
