<script setup>
import ButtonBase from "@/components/button/ButtonBase.vue";
</script>

<template>
    <ButtonBase
        class="h-7 px-2 rounded-sm hover:bg-brand-hover"
    >
        <slot />
    </ButtonBase>
</template>
