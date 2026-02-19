<script setup>
import { computed } from "vue";

const props = defineProps({
    level: {
        type: Number,
        required: false,
        default: 1,
    },
});
const classes = computed(() => {
    const zClasses = {
        1: "z-10",
        2: "z-30",
        3: "z-50",
    };
    return zClasses[props.level];
});
</script>
<template>
    <button
        type="button"
        class="absolute inset-0 block cursor-default bg-brand-modal-bg opacity-90"
        :class="classes"
    ></button>
</template>
