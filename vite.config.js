import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: 5173, // o cualquier puerto libre
        strictPort: true,
        hmr: {
            host: '192.168.1.8', // Tu IP local
            host: '127.0.0.1', // Tu IP laravel

        cors: true,}

    },
});

