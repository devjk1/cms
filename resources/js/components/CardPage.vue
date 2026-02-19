<script setup>
import { Link } from "@inertiajs/vue3";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    author: {
        type: String,
        required: true,
    },
    text: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <Link
        :href="href"
        class="block outline-2 outline-brand rounded-sm p-2 hover:outline-brand-hover"
    >
        <div class="flex items-baseline gap-4">
            <span class="font-medium text-2xl">
                {{ title }}
            </span>
            <span class="italic text-lg">
                by {{ author }}
            </span>
        </div>
        <div
            v-html="text"
            class="prose max-w-none truncate mt-2 text-base"
        ></div>
    </Link>
</template>
