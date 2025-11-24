import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/auth-validation.js',
                'resources/js/theme-toggle.js',
                'resources/js/mobile-menu.js',
                'resources/js/mobile-search.js',
                'resources/js/dropdown.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
