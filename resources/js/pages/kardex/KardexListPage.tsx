import { useCallback, useEffect, useMemo, useState } from 'react';
import { useQuery } from '@tanstack/react-query';
import { Download } from 'lucide-react';
import { Button } from '@/components/ui/button';
import Pagination from '@/components/shared/Pagination';
import KardexFilters from '@/components/kardex/KardexFilters';
import KardexPreviewPanel from '@/components/kardex/KardexPreviewPanel';
import KardexStatsCards from '@/components/kardex/KardexStatsCards';
import KardexTable from '@/components/kardex/KardexTable';
import {
    exportKardex,
    fetchKardex,
    fetchKardexStats,
    type KardexFilters as KardexFilterParams,
} from '@/lib/api/kardex';
import { fetchProducts } from '@/lib/api/products';
import { fetchWarehouses } from '@/lib/api/warehouses';
import { fetchUsers } from '@/lib/api/users';
import { useAuthStore } from '@/stores/authStore';
import { toast } from '@/components/ui/toast';

export default function KardexListPage() {
    useEffect(() => {
        document.title = 'Kardex - InventoryPro';
    }, []);
    const user = useAuthStore((state) => state.user);
    const canExport = user?.permissions?.includes('kardex.export');
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [movementType, setMovementType] = useState('');
    const [productId, setProductId] = useState('');
    const [warehouseId, setWarehouseId] = useState('');
    const [createdBy, setCreatedBy] = useState('');
    const [dateFrom, setDateFrom] = useState('');
    const [dateTo, setDateTo] = useState('');
    const [reference, setReference] = useState('');
    const [sortBy, setSortBy] = useState('created_at');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('desc');
    const [previewId, setPreviewId] = useState<string | null>(null);
    const [exporting, setExporting] = useState(false);

    const filters = useMemo<KardexFilterParams>(
        () => ({
            page,
            per_page: 15,
            search,
            movement_type: movementType,
            product_id: productId,
            warehouse_id: warehouseId,
            created_by: createdBy,
            date_from: dateFrom,
            date_to: dateTo,
            reference,
            sort_by: sortBy,
            sort_dir: sortDir,
        }),
        [
            createdBy,
            dateFrom,
            dateTo,
            movementType,
            page,
            productId,
            reference,
            search,
            sortBy,
            sortDir,
            warehouseId,
        ],
    );

    const statsFilters = useMemo<KardexFilterParams>(
        () => ({ ...filters, page: undefined, per_page: undefined }),
        [filters],
    );
    const { data: stats } = useQuery({
        queryKey: ['kardex-stats', statsFilters],
        queryFn: () => fetchKardexStats(statsFilters),
    });
    const { data: products } = useQuery({
        queryKey: ['products-select'],
        queryFn: () => fetchProducts({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: warehouses } = useQuery({
        queryKey: ['warehouses-select'],
        queryFn: () => fetchWarehouses({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data: users } = useQuery({
        queryKey: ['users-select'],
        queryFn: () => fetchUsers({ per_page: 100, sort_by: 'name', sort_dir: 'asc' }),
    });
    const { data, isLoading } = useQuery({
        queryKey: ['kardex', filters],
        queryFn: () => fetchKardex(filters),
        placeholderData: (previous) => previous,
    });

    const rows = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;
    const selectedEntry = rows.find((row) => row.id === previewId) ?? null;

    const resetPage = () => {
        setPage(1);
        setPreviewId(null);
    };
    const handleFilterChange = (field: string, value: string) => {
        const setters: Record<string, (value: string) => void> = {
            search: setSearch,
            movementType: setMovementType,
            productId: setProductId,
            warehouseId: setWarehouseId,
            createdBy: setCreatedBy,
            dateFrom: setDateFrom,
            dateTo: setDateTo,
            reference: setReference,
        };
        setters[field]?.(value);
        resetPage();
    };

    const handleSort = useCallback(
        (key: string) => {
            if (sortBy === key) setSortDir((previous) => (previous === 'asc' ? 'desc' : 'asc'));
            else {
                setSortBy(key);
                setSortDir('asc');
            }
            resetPage();
        },
        [sortBy],
    );

    const handleExport = async (format: 'csv' | 'xlsx') => {
        setExporting(true);
        try {
            const response = await exportKardex(statsFilters, format);
            const blob = new Blob([response.content], { type: response.mime });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = response.filename;
            link.click();
            URL.revokeObjectURL(url);
            toast({ variant: 'success', title: 'Kardex exportado' });
        } catch {
            toast({ variant: 'error', title: 'No se pudo exportar el Kardex' });
        } finally {
            setExporting(false);
        }
    };

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Kardex</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Consulta histórica de inventory_movements sin recalcular inventario
                    </p>
                </div>
                {canExport && (
                    <div className="flex gap-2">
                        <Button
                            variant="outline"
                            onClick={() => handleExport('csv')}
                            disabled={exporting}
                        >
                            <Download className="h-4 w-4" />
                            CSV
                        </Button>
                        <Button
                            variant="outline"
                            onClick={() => handleExport('xlsx')}
                            disabled={exporting}
                        >
                            <Download className="h-4 w-4" />
                            Excel
                        </Button>
                    </div>
                )}
            </div>
            <KardexStatsCards stats={stats} />
            <KardexFilters
                search={search}
                movementType={movementType}
                productId={productId}
                warehouseId={warehouseId}
                createdBy={createdBy}
                dateFrom={dateFrom}
                dateTo={dateTo}
                reference={reference}
                products={products?.data ?? []}
                warehouses={warehouses?.data ?? []}
                users={users?.data ?? []}
                onChange={handleFilterChange}
            />
            <div className="grid gap-4 xl:grid-cols-[1fr_400px]">
                <div className="space-y-4">
                    <KardexTable
                        rows={rows}
                        loading={isLoading}
                        sortBy={sortBy}
                        sortDir={sortDir}
                        onSort={handleSort}
                        onPreview={setPreviewId}
                    />
                    {pagination && (
                        <Pagination
                            currentPage={pagination.currentPage}
                            lastPage={pagination.lastPage}
                            total={pagination.total}
                            onPageChange={setPage}
                        />
                    )}
                </div>
                <div className="hidden xl:block">
                    <KardexPreviewPanel entry={selectedEntry} onClose={() => setPreviewId(null)} />
                </div>
            </div>
        </div>
    );
}
