<script setup>
const props = defineProps({
    showing: {
        type: Boolean,
        required: true,
    },
});
</script>

<template>
    <button
        class="h-4 w-4 cursor-pointer border-gray-300 bg-gray-100 text-slate-900 focus:ring-2 focus:ring-slate-600"
        type="button"
    >
        <svg
            v-show="showing"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-4 bg-gray-100"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="m4.5 12.75 6 6 9-13.5"
            />
        </svg>
    </button>
</template>
