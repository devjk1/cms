<script setup>
import { inject } from "vue";
const { toast, resetToast } = inject("toast");
</script>

<template>
    <div class="relative">
        <button
            @click="resetToast"
            v-show="toast.showing"
            class="absolute top-0 right-0 mr-6 cursor-pointer rounded-lg px-4 py-3 font-medium tracking-widest z-10"
            :class="toast.classes"
        >
            <span>
                {{ toast.message }}
            </span>
        </button>
    </div>
</template>
