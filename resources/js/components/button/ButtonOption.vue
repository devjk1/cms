<script setup>
import ButtonBase from "@/components/button/ButtonBase.vue";
</script>

<template>
    <ButtonBase
        class="w-full h-7 px-2 text-left bg-brand hover:bg-brand-hover"
    >
        <slot />
    </ButtonBase>
</template>
