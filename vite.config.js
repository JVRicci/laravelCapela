import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js', // Entrypoint antigo
                'resources/js/app.tsx' // Entrypoint do react 
            ],
            refresh: [
                'routes/**',
                'resources/views/**'
            ]
        }),
        react()
    ],
    resolve: {
        alias: {
            '@': '/resources/js/'
        }
    },
    server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'localhost'
        },
        watch : { usePolling: true }
    }
});

