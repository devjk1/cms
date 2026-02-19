<script setup>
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
            class="h-32 w-48"
        />
    </button>
</template>
