<script setup>
import DownMark from "@/components/svg/DownMark.vue";
import { computed, ref } from "vue";
import ButtonOption from "@/components/button/ButtonOption.vue";

const props = defineProps({
    data: {
        type: Array,
        required: true,
    },
    type: {
        type: String,
        required: false,
    },
    label: {
        type: String,
        required: false,
    },
    id: {
        type: String,
        required: true,
    },
    disabled: {
        type: [Boolean, Number],
        required: false,
    },
});
const emit = defineEmits(["setSourceType"]);

const showingData = ref(false);
const toggleShowData = () => (showingData.value = !showingData.value);
const hideData = () => (showingData.value = false);
const setSourceType = (sourceType) => {
    emit("setSourceType", sourceType);
    hideData();
};
const isLabelEmpty = computed(() => {
    return props.label === "";
});
</script>

<template>
    <div class="relative">
        <button
            @click="toggleShowData"
            v-clickout="{ except: [id], handle: hideData }"
            type="button"
            name="Show source types"
            :id="id"
            :disabled="!!disabled"
            class="flex h-7 w-full cursor-default items-center justify-between rounded-sm tracking-widest text-sm border border-brand-outline focus:outline focus:outline-brand-outline"
            :class="[!!disabled ? 'bg-brand-disabled' : '']"
        >
            <span
                class="px-2 py-1"
                :class="[isLabelEmpty ? 'italic' : '']"
            >
                {{ isLabelEmpty ? "Select Source Type ..." : label }}
            </span>

            <DownMark class="mr-2 size-3" />
        </button>

        <div
            v-show="showingData"
            class="absolute z-50 w-full"
        >
            <template v-if="type === 'source_types'">
                <ButtonOption
                    v-for="sourceType in data"
                    :key="sourceType.id"
                    @click="setSourceType(sourceType)"
                    type="button"
                    :disabled="!!disabled"
                    class="z-60"
                >
                    <span>
                        {{ sourceType.name }}
                    </span>
                </ButtonOption>
            </template>
        </div>
    </div>
</template>
