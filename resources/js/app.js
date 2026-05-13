import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'
import { createPinia } from 'pinia'
import { ZiggyVue } from '../../vendor/tightenco/ziggy'
import AppLayout from '@/Layouts/AppLayout.vue'

import '../css/app.css'

createInertiaApp({
    // Judul halaman otomatis: "Nama Halaman | App Name"
    title: (title) => `${title} | ${import.meta.env.VITE_APP_NAME}`,

    // Resolusi komponen otomatis dari folder Pages/
    resolve: (name) => {
        const page = resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        )
        // Set default layout
        page.then((module) => {
            module.default.layout = module.default.layout ?? AppLayout
        })
        return page
    },

    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) })

        app.use(plugin)
        app.use(createPinia())
        app.use(ZiggyVue)

        app.mount(el)
    },

    // Progress bar saat navigasi
    progress: {
        color: '#4F46E5',
        includeCSS: true,
        showSpinner: false,
    },
})