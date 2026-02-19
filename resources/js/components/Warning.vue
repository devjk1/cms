<script setup>
import ExclamationMark from "@/components/svg/ExclamationMark.vue";

const props = defineProps({
    message: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="flex items-center gap-x-2 mb-6 rounded-lg text-brand-warning">
        <ExclamationMark class="size-6 text-brand-warning" />
        <span>{{ message }}</span>
    </div>
</template>

<style scoped>

</style>
