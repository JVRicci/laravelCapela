import type { PageProps as InertiaPageProps } from '@inertiajs/core';

export interface User {
    id: number;
    name: string;
    email: string
}

export interface PageProps extends InertiaPageProps {
    auth: {
        user: User | null;
    }

    flash: {
        success: string | null;
        error: string | null
    }
}

declare global {
    function route(
        name: string,
        params?: Record<string, string | number | boolean> | string | number,
        absolute?: boolean
    ): string;
}