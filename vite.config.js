import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/scan_location_market.js',
                'resources/js/geoloc.js'
            ],
            refresh: true,
        }),
    ],
});
