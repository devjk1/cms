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
        class="flex items-center gap-1 px-2 py-1 cursor-pointer whitespace-nowrap focus:outline focus:outline-brand-outline"
    >
        <slot />
    </Link>
</template>
