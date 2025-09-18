// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        // Membuat server Vite 'mendengarkan' koneksi dari semua alamat jaringan
        host: '0.0.0.0', 
        
        // Memberitahu browser untuk mencari aset Vite di 'localhost'
        // Ini adalah kunci untuk memperbaiki error ERR_ADDRESS_INVALID
        hmr: {
            host: 'localhost',
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});