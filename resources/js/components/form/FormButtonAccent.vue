<script setup>
import ButtonBase from "@/components/button/ButtonBase.vue";
</script>

<template>
    <ButtonBase
        type="button"
        class="h-7 rounded-sm bg-brand-accent hover:bg-brand-accent-hover"
    >
        <slot />
    </ButtonBase>
</template>
