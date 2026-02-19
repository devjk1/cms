<script setup>
import ButtonBase from "@/components/button/ButtonBase.vue";
</script>

<template>
    <ButtonBase
        class="h-7 px-4 py-2 rounded-sm bg-brand-accent hover:bg-brand-accent-hover"
    >
        <slot />
    </ButtonBase>
</template>
