<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title data-inertia>{{ config('app.name', 'SSAP') }}</title>
        <script>
            (() => {
                // Verifica se existe um tema salvo no localStorage
                const saved = localStorage.getItem('theme') || 'system';
                // Verifica se o navegador usa modo escuro
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if(saved == 'dark' || (saved === 'system' && prefersDark)) {
                    return document.documentElement.classList.add('dark');
                }

                return document.documentElement.classList.remove('dark');
            })()
        </script>

        @routes
        @viteReactRefresh
        @vite(['resources/js/app.tsx', "resources/js/Pages/{$page['component']}.tsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>