<script setup>
import {computed} from "vue";

const props = defineProps({
    src: {
        type: String,
        required: true,
    },
    alt: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    size: {
        type: String,
        required: false,
    },
});
const classes = computed(() => {
    return props.size === "lg" ? "w-120 h-80" : "w-60 h-40";
});
</script>

<template>
    <button
        type="button"
        :title="title"
        class="cursor-pointer"
    >
        <img
            :src="src"
            :alt="alt"
            class="object-cover rounded"
            :class="classes"
        />
    </button>
</template>
