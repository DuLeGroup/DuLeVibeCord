import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
             input: [
                'resources/css/app.css',
                'resources/css/main.css',
                'resources/css/start.css',
                'resources/css/welcome.css',
                'resources/css/bs5.css',
                 'resources/css/bootstrap.min.css.map',

                 'resources/js/app.js',
                 'resources/js/bs5.js',
                 'resources/js/bootstrap.bundle.min.js.map',
                'resources/js/start_regestration.js',
                'resources/js/start_login.js',
             ], 
            refresh: true,
        }),
        tailwindcss(),
    ],
});
