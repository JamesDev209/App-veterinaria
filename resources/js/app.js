// resources/js/app.js
import './bootstrap'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap'
import VueTheMask from 'vue-the-mask'
import '../css/style.css'

import { createApp, h } from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'

// Configura Axios


// Crea la aplicación Inertia
createInertiaApp({
  resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) })
      .use(plugin)
      .use(VueTheMask)
      .mount(el)
  },
})
