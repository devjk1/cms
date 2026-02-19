<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="px-6 py-2 text-lg tracking-widest hover:bg-brand-hover focus:outline focus:outline-brand-outline"
    >
        <slot />
    </Link>
</template>
