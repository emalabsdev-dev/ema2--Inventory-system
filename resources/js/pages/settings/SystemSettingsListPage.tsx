import { useCallback, useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Button } from '@/components/ui/button';
import SearchInput from '@/components/shared/SearchInput';
import Pagination from '@/components/shared/Pagination';
import SystemSettingFilters from '@/components/settings/SystemSettingFilters';
import SystemSettingStatsCards from '@/components/settings/SystemSettingStatsCards';
import SystemSettingPreviewPanel from '@/components/settings/SystemSettingPreviewPanel';
import SystemSettingTable from '@/components/settings/SystemSettingTable';
import {
    deleteSetting,
    fetchSettings,
    fetchSettingStats,
    restoreSetting,
} from '@/lib/api/settings';
import { Plus } from 'lucide-react';

export default function SystemSettingsListPage() {
    useEffect(() => {
        document.title = 'Configuracion - InventoryPro';
    }, []);
    const navigate = useNavigate();
    const queryClient = useQueryClient();
    const [page, setPage] = useState(1);
    const [search, setSearch] = useState('');
    const [group, setGroup] = useState('');
    const [type, setType] = useState('');
    const [isPublic, setIsPublic] = useState('');
    const [trashed, setTrashed] = useState(false);
    const [sortBy, setSortBy] = useState('group');
    const [sortDir, setSortDir] = useState<'asc' | 'desc'>('asc');
    const [previewId, setPreviewId] = useState<string | null>(null);

    const filters = {
        page,
        per_page: 15,
        search,
        group,
        type,
        is_public: isPublic,
        trashed,
        sort_by: sortBy,
        sort_dir: sortDir,
    };
    const { data: stats } = useQuery({ queryKey: ['setting-stats'], queryFn: fetchSettingStats });
    const { data, isLoading } = useQuery({
        queryKey: ['settings', filters],
        queryFn: () => fetchSettings(filters),
        placeholderData: (prev) => prev,
    });

    const invalidate = () => {
        queryClient.invalidateQueries({ queryKey: ['settings'] });
        queryClient.invalidateQueries({ queryKey: ['setting-stats'] });
    };

    const deleteMutation = useMutation({ mutationFn: deleteSetting, onSuccess: invalidate });
    const restoreMutation = useMutation({ mutationFn: restoreSetting, onSuccess: invalidate });

    const handleSort = useCallback(
        (key: string) => {
            if (sortBy === key) setSortDir((prev) => (prev === 'asc' ? 'desc' : 'asc'));
            else {
                setSortBy(key);
                setSortDir('asc');
            }
            setPage(1);
        },
        [sortBy],
    );

    const resetPage = (callback: () => void) => {
        callback();
        setPage(1);
    };
    const settings = data?.data ?? [];
    const pagination = data
        ? { currentPage: data.current_page, lastPage: data.last_page, total: data.total }
        : null;

    return (
        <div className="space-y-6 animate-fade-in">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">Configuracion</h1>
                    <p className="text-muted-foreground text-sm mt-1">
                        Centro empresarial de configuraciones funcionales del negocio
                    </p>
                </div>
                <Button onClick={() => navigate('/settings/create')}>
                    <Plus className="h-4 w-4" />
                    Nueva configuracion
                </Button>
            </div>

            <SystemSettingStatsCards stats={stats} />

            <div className="grid grid-cols-1 xl:grid-cols-[1fr_400px] gap-6">
                <div className="space-y-6 min-w-0">
                    <SystemSettingFilters
                        group={group}
                        type={type}
                        isPublic={isPublic}
                        trashed={trashed}
                        onGroupChange={(value) => resetPage(() => setGroup(value))}
                        onTypeChange={(value) => resetPage(() => setType(value))}
                        onIsPublicChange={(value) => resetPage(() => setIsPublic(value))}
                        onTrashedChange={(value) => resetPage(() => setTrashed(value))}
                    />
                    <div className="flex items-center gap-3">
                        <div className="flex-1 max-w-sm">
                            <SearchInput
                                value={search}
                                onChange={(value) => resetPage(() => setSearch(value))}
                                placeholder="Buscar por clave, grupo o descripcion..."
                            />
                        </div>
                    </div>
                    <div className="flex-1 min-w-0">
                        <SystemSettingTable
                            settings={settings}
                            loading={isLoading}
                            sortBy={sortBy}
                            sortDir={sortDir}
                            onSort={handleSort}
                            onPreview={setPreviewId}
                            onDetail={(id) => navigate(`/settings/${id}`)}
                            onEdit={(id) => navigate(`/settings/${id}/edit`)}
                            onDelete={(id) => deleteMutation.mutate(id)}
                            onRestore={(id) => restoreMutation.mutate(id)}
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
                </div>
                <div className="hidden xl:block shrink-0">
                    <SystemSettingPreviewPanel
                        settingId={previewId}
                        onClose={() => setPreviewId(null)}
                    />
                </div>
            </div>
        </div>
    );
}
