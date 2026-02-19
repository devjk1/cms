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
        1: "z-20 bg-brand-modal",
        2: "z-40 bg-brand-modal-2",
        3: "z-60 bg-brand-modal-3",
    };
    return zClasses[props.level];
});
</script>

<template>
    <div
        class="absolute inset-0 m-auto h-3/4 w-full p-4 overflow-y-auto md:w-11/12 lg:w-10/12 xl:w-9/12"
        :class="classes"
    >
        <slot />
    </div>
</template>
