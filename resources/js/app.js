import "./bootstrap";
import * as directives from "@/directives.js";
import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { ZiggyVue } from "ziggy-js";
import AppLayout from "./layouts/AppLayout.vue";
import { configureEcho } from '@laravel/echo-vue';

configureEcho({
    broadcaster: 'reverb',
});

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob("./pages/**/*.vue", { eager: true });
        let page = pages[`./pages/${name}.vue`];
        page.default.layout = !name.startsWith("auth/") ? AppLayout : undefined;

        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .directive("clickout", directives.clickout)
            .mount(el)
    },
});
