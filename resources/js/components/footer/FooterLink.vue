<script setup>
import LinkBase from "@/components/link/LinkBase.vue";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
});
</script>
<template>
    <LinkBase
        :href="href"
        class="h-7 px-16 rounded-sm bg-brand-accent hover:bg-brand-accent-hover"
    >
        <slot />
    </LinkBase>
</template>
