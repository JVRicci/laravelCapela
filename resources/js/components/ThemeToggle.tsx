import { useTheme, type Theme } from '@/hooks/useTheme';

const options: { value: Theme; label: string }[] = [
    { value: 'light', label: 'Claro' },
    { value: 'dark', label: 'Escuro' },
    { value: 'system', label: 'Sistema' },
];

export default function ThemeToggle() {
    const { theme, setTheme } = useTheme();

    return (
        <div className="inline-flex rounded-lg border border-gray-200 bg-gray-100 p-1 dark:border-gray-700 dark:bg-gray-800">
            {options.map((opt) => (
                <button
                    key={opt.value}
                    type="button"
                    onClick={() => setTheme(opt.value)}
                    className={`rounded-md px-3 py-1 text-xs font-medium transition ${
                        theme === opt.value
                            ? 'bg-white text-gray-900 shadow-sm dark:bg-gray-700 dark:text-white'
                            : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                    }`}
                >
                    {opt.label}
                </button>
            ))}
        </div>
    );
}