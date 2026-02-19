<script setup>
import Topbar from "@/layouts/Topbar.vue";
import Sidebar from "@/layouts/Sidebar.vue";
import Toast from "@/layouts/Toast.vue";
import { provide, ref, watch } from "vue";
import { router, usePage } from "@inertiajs/vue3";
const page = usePage();

router.on("start", () => {
    resetToast();
});
watch(
    () => page.props.flash.notification,
    (message) => {
        if (message) {
            addToast(message, "success");
        }
    }
);
watch(
    () => page.props.flash.error,
    (message) => {
        if (message) {
            addToast(message, "fail");
        }
    }
);

const toast = ref({
    showing: false,
    message: null,
    type: null,
    classes: null,
});
const addToast = (message, type) => {
    toast.value.message = message;
    toast.value.type = type;
    if (type === "success") toast.value.classes = "bg-brand-success";
    if (type === "fail") toast.value.classes = "bg-brand-fail";
    showToast();
};
const resetToast = () => {
    hideToast();
    toast.value.message = null;
    toast.value.type = null;
    toast.value.classes = null;
};
const showToast = () => {
    toast.value.showing = true;
};
const hideToast = () => {
    toast.value.showing = false;
};
provide("toast", {
    toast,
    addToast,
    resetToast,
});
</script>

<template>
    <div class="relative text-brand-text">
        <div class="flex h-screen w-full flex-col">
            <Topbar />
            <Toast />

            <div class="flex flex-1 overflow-y-hidden">
                <Sidebar v-if="$page.props.auth.roles.length" />
                <div class="flex flex-col flex-1 mt-1">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
