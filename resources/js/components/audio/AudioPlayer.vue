<script setup>
const props = defineProps({
    path: {
        type: String,
        required: false,
    },
});
</script>

<template>
    <div>
        <audio class="w-full"
               preload="none"
               controls
        >
            <source
                v-if="path"
                :src="path"
                type="audio/mpeg"
            >
        </audio>
    </div>
</template>
