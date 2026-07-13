import { ChevronLeft, ChevronRight } from 'lucide-react';

interface PaginationProps {
    currentPage: number;
    lastPage: number;
    total: number;
    onPageChange: (page: number) => void;
}

function getPageNumbers(current: number, last: number): (number | '...')[] {
    if (last <= 7) return Array.from({ length: last }, (_, i) => i + 1);

    const pages: (number | '...')[] = [1];
    if (current > 3) pages.push('...');

    const start = Math.max(2, current - 1);
    const end = Math.min(last - 1, current + 1);

    for (let i = start; i <= end; i++) pages.push(i);

    if (current < last - 2) pages.push('...');
    pages.push(last);

    return pages;
}

export default function Pagination({
    currentPage,
    lastPage,
    total,
    onPageChange,
}: PaginationProps) {
    if (lastPage <= 1) return null;

    const pages = getPageNumbers(currentPage, lastPage);

    return (
        <div className="flex items-center justify-between pt-4">
            <p className="text-sm text-muted-foreground">
                {total} registro{total !== 1 ? 's' : ''}
            </p>
            <div className="flex items-center gap-1">
                <button
                    disabled={currentPage <= 1}
                    onClick={() => onPageChange(currentPage - 1)}
                    className="h-8 w-8 flex items-center justify-center rounded-lg text-muted-foreground hover:text-foreground hover:bg-accent transition-colors disabled:opacity-30 disabled:pointer-events-none"
                >
                    <ChevronLeft className="h-4 w-4" />
                </button>

                {pages.map((page, i) =>
                    page === '...' ? (
                        <span
                            key={`dots-${i}`}
                            className="h-8 w-8 flex items-center justify-center text-sm text-muted-foreground"
                        >
                            ...
                        </span>
                    ) : (
                        <button
                            key={page}
                            onClick={() => onPageChange(page)}
                            className={[
                                'h-8 min-w-[2rem] px-2 flex items-center justify-center rounded-lg text-sm font-medium transition-all',
                                page === currentPage
                                    ? 'bg-primary text-primary-foreground shadow-sm'
                                    : 'text-muted-foreground hover:text-foreground hover:bg-accent',
                            ].join(' ')}
                        >
                            {page}
                        </button>
                    ),
                )}

                <button
                    disabled={currentPage >= lastPage}
                    onClick={() => onPageChange(currentPage + 1)}
                    className="h-8 w-8 flex items-center justify-center rounded-lg text-muted-foreground hover:text-foreground hover:bg-accent transition-colors disabled:opacity-30 disabled:pointer-events-none"
                >
                    <ChevronRight className="h-4 w-4" />
                </button>
            </div>
        </div>
    );
}
