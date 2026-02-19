<script setup>
import TableButton from "@/components/table/TableButton.vue";
import TableLink from "@/components/table/TableLink.vue";

const props = defineProps({
    href: {
        type: String,
        required: true,
    },
});
const emit = defineEmits([
    "cancel",
]);
const cancel = () => {
    emit("cancel");
};
const classes = "text-xl tracking-wider";
const message = "Are you sure you want to navigate away to";
</script>

<template>
    <div
        class="grid grid-cols-12 gap-2"
        :class="classes"
    >
        <div class="col-span-8">
            <span>{{ message }}</span>
            <span class="ml-1 font-bold">{{ href }}</span>
            <span class="ml-1">?</span>
        </div>
        <span class="col-span-2">
        </span>
        <TableButton
            @click="cancel"
            title="Cancel"
            status="gray"
            class="col-span-1"
        >
            Cancel
        </TableButton>
        <TableLink
            :href="href"
            as="a"
            :new-tab="true"
            title="Confirm"
        >
            Confirm
        </TableLink>
    </div>
</template>
