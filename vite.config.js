import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    base: './',
    plugins: [tailwindcss()],
    build: {
        cssMinify: true,
        emptyOutDir: true,
        outDir: 'dist',
        rollupOptions: {
            input: {
                theme: 'resources/theme.js',
                styles: 'resources/theme.css',
            },
            output: {
                entryFileNames: 'theme.js',
                assetFileNames: (asset) => {
                    const name = asset.names?.[0] ?? asset.name ?? '';

                    return name.endsWith('.css') ? 'theme.css' : 'assets/[name]-[hash][extname]';
                },
            },
        },
    },
});
