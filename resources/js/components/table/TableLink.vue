<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    as: {
        type: String,
        required: false,
    },
    newTab: {
        type: Boolean,
        required: false,
    },
});
</script>

<template>
    <a
        v-if="as === 'a' && newTab"
        :href="href"
        class="flex h-7 items-center justify-center rounded-sm bg-brand-accent text-center hover:bg-brand-accent-hover focus:outline focus:outline-brand-outline"
        target="_blank"
        rel="noopener noreferrer"
    >
        <span>
            <slot />
        </span>
    </a>
    <a
        v-else-if="as === 'a' && !newTab"
        :href="href"
        class="flex h-7 items-center justify-center rounded-sm bg-brand-accent text-center hover:bg-brand-accent-hover focus:outline focus:outline-brand-outline"
    >
        <span>
            <slot />
        </span>
    </a>
    <Link
        v-else
        :href="href"
        class="flex h-7 items-center justify-center rounded-sm bg-brand-accent text-center hover:bg-brand-accent-hover focus:outline focus:outline-brand-outline"
    >
        <span>
            <slot />
        </span>
    </Link>
</template>
