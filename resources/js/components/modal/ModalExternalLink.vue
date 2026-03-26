<script setup>
import { computed } from "vue";

const props = defineProps({
    level: {
        type: Number,
        required: false,
        default: 1,
    },
});
const emit = defineEmits([
    "cancel",
]);
const cancel = () => {
    emit("cancel");
};
const modalClasses = computed(() => {
    const mClasses = {
        1: "z-20",
        2: "z-40",
        3: "z-60",
    };
    return mClasses[props.level];
});
const backgroundClasses = computed(() => {
    const bgClasses = {
        1: "z-10",
        2: "z-30",
        3: "z-50",
    };
    return bgClasses[props.level];
});
const message = "Are you sure you want to navigate away to";
</script>

<template>
    <div>
        <div
            class="fixed inset-0 bg-black opacity-85"
            :class="backgroundClasses"
        ></div>

        <div
            @click.self="cancel"
            class="fixed inset-0 flex justify-center items-center bg-transparent"
            :class="modalClasses"
        >
            <div class="flex flex-col gap-4 max-w-3xl p-8 rounded-md bg-brand-modal">
                <slot />
                <div class="mt-4 sm:flex sm:justify-end sm:items-center sm:gap-3">
                    <slot name="buttons" />
                </div>
            </div>
        </div>
    </div>
</template>
