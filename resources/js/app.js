import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import Particles from '@tsparticles/vue3';
import { loadSlim } from '@tsparticles/slim';

const appName = import.meta.env.VITE_APP_NAME || 'Versus';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .use(Particles, {
                init: async (engine) => {
                    await loadSlim(engine);
                },
            })
            .mount(el);
    },
    progress: {
        color: '#8b5cf6',
    },
});
