<script setup>
const props = defineProps({
    name: {
        type: String,
        required: true,
    },
    id: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <label
        :for="id"
    >
        {{ name }}
    </label>
</template>
