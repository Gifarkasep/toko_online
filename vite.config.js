import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    // Properti 'base' ini yang paling penting untuk mengatasi masalah di HP
    base: process.env.VITE_ASSET_URL,

    server: {
        hmr: {
            host: "localhost",
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
