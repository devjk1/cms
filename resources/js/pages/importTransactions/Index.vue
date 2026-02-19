<script setup>
import TableLabel from "@/components/table/TableLabel.vue";
import TablePagination from "@/components/table/TablePagination.vue";
import TableText from "@/components/table/TableText.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import { formatTime } from "@/helpers.js";
import { useEchoNotification } from "@laravel/echo-vue";
import { computed, inject, ref } from "vue";
import PageHeader from "@/components/PageHeader.vue";

const { addToast } = inject("toast");
router.on('finish', (event) => {
    if (event.detail.visit.async) {
        if (status.value === "success") {
            addToast(`Import Transaction #${importTransactionId.value} completed`, "success");
        }
        if (status.value === "fail") {
            addToast(`Import Transaction #${importTransactionId.value} failed`, "fail");
        }
    }
});

const props = defineProps({
    importTransactions: {
        type: Object,
        required: true,
    },
});
const page = usePage();
const userId = computed(() => page.props.auth.user.data.id);
useEchoNotification(
    `App.Models.User.${userId.value}`,
    (notification) => {
        setToast(notification.importTransactionId, "success");
        router.reload({
            only: ['importTransactions'],
            preserveScroll: true,
        });
    },
    "App.Notifications.ImportDatabaseCompleted",
);
useEchoNotification(
    `App.Models.User.${userId.value}`,
    (notification) => {
        setToast(notification.importTransactionId, "fail");
        router.reload({
            only: ['importTransactions'],
            preserveScroll: true,
        });
    },
    "App.Notifications.ImportDatabaseFailed",
);
const importTransactionId = ref(null);
const status = ref(null);
const setToast = (id, sts) => {
    importTransactionId.value = id;
    status.value = sts;
};
</script>

<template>
    <Head>
        <title>Import Transactions Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Csv Import Transactions Index
        </PageHeader>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-7">
                <TableLabel name="Name" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Failed" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Completed" />
            </div>

            <template v-if="importTransactions.data.length" v-for="importTransaction in importTransactions.data" :key="importTransaction.id">
                <div class="col-span-1">
                    <TableText>{{ importTransaction.id }}</TableText>
                </div>
                <div class="col-span-7">
                    <TableText>{{ importTransaction.file_name }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(importTransaction.failed_at) }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(importTransaction.failed_at, "time") }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(importTransaction.completed_at) }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(importTransaction.completed_at, "time") }}</TableText>
                </div>
            </template>

            <template v-else>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-7">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="importTransactions.meta.links" />
    </FooterSection>
</template>
