import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue'; // <-- 1. Tambahkan baris import ini

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss', // atau 'resources/css/app.css' (sesuaikan dengan file asli Anda)
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        vue({ // <-- 2. Tambahkan plugin vue() di sini
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: { // <-- 3. Opsional, namun disarankan untuk Vue di Laravel
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
});
