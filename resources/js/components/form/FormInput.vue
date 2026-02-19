<script setup>
import InputBase from "@/components/input/InputBase.vue";

const props = defineProps({
    id: {
        type: String,
        required: true,
    },
    disabled: {
        type: [Boolean, Number],
        required: false,
    },
    placeholder: {
        type: String,
        required: false,
    },
});
const model = defineModel();
</script>

<template>
    <InputBase
        v-model="model"
        :id="id"
        :disabled="!!disabled"
        :placeholder="placeholder"
        :class="[!!disabled ? 'bg-brand-disabled' : '']"
    />
</template>
