<script setup>
import EditMark from "@/components/svg/EditMark.vue";
</script>

<template>
    <button
        type="button"
        class="flex items-center text-sm cursor-pointer"
    >
        <EditMark class="mr-1 size-3" />
        <span class="underline">
            <slot />
        </span>
    </button>
</template>
