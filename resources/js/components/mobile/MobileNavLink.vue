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
        class="block w-full p-3 text-left hover:bg-gray-800"
    >
        <slot />
    </Link>
</template>
