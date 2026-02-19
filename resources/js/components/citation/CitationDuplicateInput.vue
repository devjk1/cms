<script setup>
const model = defineModel();
</script>

<template>
    <input
        v-model="model"
        class="h-5 w-8 text-center px-1 border border-brand-outline focus:outline focus:outline-brand-outline"
    />
</template>
