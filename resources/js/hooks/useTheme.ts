import { useEffect, useState } from "react";

export type Theme = 'light' | 'dark' | 'system';

const applyTheme = (theme: Theme) : void => {
    const prefersDark = window.matchMedia('(prefers-color-scheme:dark').matches;
    const isDark = theme === 'dark' || (theme === 'system' && prefersDark);

    document.documentElement.classList.toggle('dark', isDark)
}

export const useTheme = () => {
    const [ theme, setTheme ] = useState<Theme>(() => {
        if(typeof window === 'undefined') return 'system';
        return (localStorage.getItem('theme') as Theme) || 'system';
    });

    useEffect(() => {
        applyTheme(theme);
        localStorage.setItem('theme', theme);

        if(theme !== 'system') return;

        const media = window.matchMedia('prefers-color-scheme:dark');
        const onChange = () => applyTheme('system');
        media.addEventListener('change', onChange);

        return () => media.removeEventListener('change', onChange)
    }, [ theme ])

    return { theme, setTheme }
}