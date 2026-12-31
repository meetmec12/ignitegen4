import { defineConfig } from 'vite';
import path from 'path';

export default defineConfig({
    build: {
        outDir: 'public/assets',
        emptyOutDir: false,
        rollupOptions: {
            input: {
                app:      'resources/js/app.js',
                ignitegen: 'resources/js/ignitegen.js',
            },
            output: {
                entryFileNames: 'js/[name].js',
                chunkFileNames: 'js/[name].js',
                assetFileNames: (assetInfo) => {
                    if (/\.css$/.test(assetInfo.name)) return 'css/[name][extname]';
                    if (/\.(woff2?|ttf|eot|svg)$/.test(assetInfo.name)) return 'fonts/[name][extname]';
                    return 'img/[name][extname]';
                },
            },
        },
    },
    resolve: {
        alias: {
            '~bootstrap': path.resolve(__dirname, 'node_modules/bootstrap'),
            '~bootstrap-icons': path.resolve(__dirname, 'node_modules/bootstrap-icons'),
        },
    },
});
