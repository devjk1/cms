<script setup>
const props = defineProps({
    error: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <div
        v-if="error"
        class="text-red-400"
    >
        {{ error }}
    </div>
</template>
