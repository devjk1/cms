<script setup>
import { Link } from "@inertiajs/vue3";
import EditMark from "@/components/svg/EditMark.vue";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <Link
        :href="href"
        :title="title"
        class="flex items-center text-sm"
    >
        <EditMark class="mr-1 size-3" />
        <span class="underline">
            <slot />
        </span>
    </Link>
</template>
