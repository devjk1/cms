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
});
</script>

<template>
    <img
        :src="src"
        :alt="alt"
        class="absolute inset-0 m-auto h-7/8 md:h-5/6 lg:h-3/4 max-w-full md:max-w-7/8 lg:max-w-5/6 xl:max-w-3/4 z-20 cursor-pointer object-contain"
    />
</template>
