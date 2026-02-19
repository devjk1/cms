<script setup>
const props = defineProps({
    path: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div>
        <audio class="w-full"
               preload="none"
               controls
        >
            <source :src="path"
                    type="audio/mpeg"
            >
        </audio>
    </div>
</template>
