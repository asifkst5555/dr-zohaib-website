import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/css/admin.css'],
            refresh: true,
            // Fonts are downloaded at build time and served from our own domain (faster, no third-party requests).
            fonts: [
                google('Source Serif 4', { weights: [400, 600], styles: ['normal', 'italic'], subsets: ['latin'], display: 'swap' }),
                google('DM Sans', { weights: [400, 500, 600, 700], subsets: ['latin'], display: 'swap' }),
                google('Noto Nastaliq Urdu', { weights: [400, 600], subsets: ['arabic'], display: 'swap', preload: false }),
                google('Noto Naskh Arabic', { weights: [400, 600], subsets: ['arabic'], display: 'swap', preload: false }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
