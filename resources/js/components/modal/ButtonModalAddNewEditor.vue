<script setup>
const props = defineProps({
    title: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <button
        :title="title"
        type="button"
        class="p-8 rounded cursor-pointer border border-brand-border hover:bg-brand-hover"
    >
        <slot />
    </button>
</template>
