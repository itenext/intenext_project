import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'],
            refresh: true,
            detectTls: false,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0', // 'localhost' ko hata kar '0.0.0.0' kiya gaya hai
        port: 5173,
        strictPort: true,
        cors: true,
        hmr: {
            // host: '192.168.1.7', // Yahan apna computer ka IPv4 address dalein
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
