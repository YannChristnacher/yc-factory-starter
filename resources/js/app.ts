import { createInertiaApp } from '@inertiajs/vue3';
import type { DefineComponent } from 'vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

const pages = import.meta.glob<{ default: DefineComponent }>(
    './modules/*/Pages/**/*.vue',
);

void createInertiaApp({
    // Page names are paths relative to resources/js, e.g. "modules/_exemple/Pages/Index".
    resolve: async (name) => {
        const page = pages[`./${name}.vue`];

        if (!page) {
            throw new Error(`Page not found: ${name}`);
        }

        return (await page()).default;
    },
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});
