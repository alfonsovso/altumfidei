import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/passkeys.js',
                'resources/js/rosary.js',
                'resources/js/cross.js',
                'resources/js/mass.js',
            ],
            refresh: true,
            fonts: [
                bunny('Cormorant Garamond', {
                    weights: [300, 400, 500, 600],
                    styles: ['normal', 'italic'],
                }),
                bunny('Cinzel', {
                    weights: [400, 500, 600],
                }),
                bunny('EB Garamond', {
                    weights: [400, 500],
                    styles: ['normal', 'italic'],
                }),
            ],
        }),
        tailwindcss(),
    ]),
    server: {
        cors: true,
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/storage/framework/views/**',
                '**/vendor/**',
            ],
        },
    },
});
