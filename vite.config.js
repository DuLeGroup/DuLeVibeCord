import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
             input: [
                'resources/css/app.css',
                'resources/css/main.css',
                'resources/css/start.css',
                'resources/css/messenger.css',
                'resources/css/welcome.css',
                'resources/css/bs5.css',

                 'resources/js/app.js',
                 'resources/js/bs5.js',
                'resources/js/start_regestration.js',
                'resources/js/start_login.js',
             ], 
            refresh: true,
        }),
    ],
});
