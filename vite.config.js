import { defineConfig } from 'vite';
import laravel, { refreshPaths } from 'laravel-vite-plugin';
import purge from '@erbelion/vite-plugin-laravel-purgecss'

let assets = [
    'resources/styles/filament.css','resources/scripts/filament.js',
    'resources/styles/app.css','resources/scripts/app.js'
    ];

export default defineConfig(({ command, mode, ssrBuild }) => {
    if (command === 'serve') {
        return {
            // dev specific config
            plugins: [
                laravel({
                    input: assets,
                    refresh: [
                        ...refreshPaths,
                        'app/Providers/**',
                        'app/Filament/**',
                        'app/Livewire/**',
                        'app/Filament/*',
                        'app/Models/*',
                        'resources/**',
                        'resources/vendors/**',
                    ],        
                }),
            ],
        }
    } else {
        // command === 'build'
        return {
            // prod specific config
            plugins: [
                laravel({
                    input: assets,
                }),
                //purge({
                //    templates: ['blade'],
                //    paths: ['resources/views/*']
                //})
            ],
            outDir: 'public',
        }
    }
});
