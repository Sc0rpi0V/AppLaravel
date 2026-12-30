import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { globSync } from 'node:fs';

export default defineConfig({
    plugins: [
        laravel({
            // Chaque vue charge sa propre feuille de style via @vite() : toutes doivent être compilées.
            input: [
                ...globSync('resources/css/*.css'),
                ...globSync('resources/js/*.js'),
            ],
            refresh: true,
        }),
    ],
});
