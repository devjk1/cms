<script setup>
const model = defineModel();
</script>
<template>
    <input
        v-model="model"
        class="block h-7 w-full px-2 rounded-sm placeholder-brand-text-muted border border-brand-outline focus:outline focus:outline-brand-outline"
    />
</template>
