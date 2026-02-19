<script setup>
const props = defineProps({
    name: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <input
        type="checkbox"
        :id="name"
    />
</template>
