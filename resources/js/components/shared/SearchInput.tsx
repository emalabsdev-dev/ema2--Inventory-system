import { useEffect, useRef, useState } from 'react';
import { Search, X } from 'lucide-react';

interface SearchInputProps {
    value: string;
    onChange: (value: string) => void;
    placeholder?: string;
}

export default function SearchInput({
    value,
    onChange,
    placeholder = 'Buscar...',
}: SearchInputProps) {
    const [local, setLocal] = useState(value);
    const onChangeRef = useRef(onChange);
    onChangeRef.current = onChange;

    useEffect(() => {
        setLocal(value);
    }, [value]);

    useEffect(() => {
        const timer = setTimeout(() => {
            if (local !== value) {
                onChangeRef.current(local);
            }
        }, 300);
        return () => clearTimeout(timer);
    }, [local, value]);

    return (
        <div className="relative">
            <Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
            <input
                value={local}
                onChange={(e) => setLocal(e.target.value)}
                placeholder={placeholder}
                className="flex h-9 w-full rounded-lg border border-input bg-background pl-9 pr-9 py-2 text-sm placeholder:text-muted-foreground/60 transition-all duration-150 hover:border-foreground/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:border-ring"
            />
            {local && (
                <button
                    className="absolute right-1.5 top-1/2 h-6 w-6 -translate-y-1/2 flex items-center justify-center rounded-md text-muted-foreground hover:text-foreground hover:bg-accent transition-colors"
                    onClick={() => {
                        setLocal('');
                        onChange('');
                    }}
                >
                    <X className="h-3.5 w-3.5" />
                </button>
            )}
        </div>
    );
}
