<script setup>
import { computed } from "vue";

const props = defineProps({
    status: {
        type: String,
        required: false,
        default: "accent"
    },
});
const classes = computed(() => {
    const types = {
        "accent": "bg-brand-accent hover:bg-brand-accent-hover",
        "gray": "bg-brand hover:bg-brand-hover",
    };

    return types[props.status];
});
</script>

<template>
    <button
        class="flex h-7 w-full items-center justify-center rounded-sm text-center cursor-pointer focus:outline focus:outline-brand-outline"
        :class="classes"
    >
        <span>
            <slot />
        </span>
    </button>
</template>
