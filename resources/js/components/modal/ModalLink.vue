<script setup>
import {computed} from "vue";

const props = defineProps({
    status: {
        type: String,
        required: false,
        default: "success",
    },
});
const classes = computed(() => {
    const colorClasses = {
        "success": "bg-brand-success hover:bg-brand-success-hover",
        "warning": "bg-brand-warning hover:bg-brand-warning-hover",
        "fail": "bg-brand-fail hover:bg-brand-fail-hover",
        "cancel": "bg-brand-cancel hover:bg-brand-cancel-hover",
    };
    return colorClasses[props.status];
});
</script>

<template>
    <a
        target="_blank"
        rel="noopener noreferrer"
        class="block w-full sm:w-auto mt-4 sm:mt-0 text-center px-4 py-1 rounded-md"
        :class="classes"
    >
        <slot />
    </a>
</template>
