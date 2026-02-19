<script setup>
import QuestionMark from "@/components/svg/QuestionMark.vue";
</script>

<template>
    <button
        type="button"
        class="relative cursor-pointer"
    >
        <QuestionMark class="size-4" />
        <slot />
    </button>
</template>
