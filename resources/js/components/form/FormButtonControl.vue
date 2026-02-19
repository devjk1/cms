<script setup>
import ButtonBase from "@/components/button/ButtonBase.vue";
</script>

<template>
    <ButtonBase
        type="button"
        class="p-1 rounded-sm hover:bg-brand-hover"
    >
        <slot />
    </ButtonBase>
</template>
