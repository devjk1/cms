<script setup>
import TableLabel from "@/components/table/TableLabel.vue";
import TableLink from "@/components/table/TableLink.vue";
import TablePagination from "@/components/table/TablePagination.vue";
import TableText from "@/components/table/TableText.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, router, usePage } from "@inertiajs/vue3";
import { formatTime } from "@/helpers.js";
import { useEchoNotification } from "@laravel/echo-vue";
import DisabledTableLink from "@/components/table/DisabledTableLink.vue";
import { computed, inject, ref } from "vue";
import PageHeader from "@/components/PageHeader.vue";

const { addToast } = inject("toast");
router.on('finish', (event) => {
    if (event.detail.visit.async) {
        if (status.value === "success") {
            addToast(`CSV #${csvId.value} export completed`, "success");
        }
        if (status.value === "fail") {
            addToast(`CSV #${csvId.value} export failed`, "fail");
        }
    }
});

const props = defineProps({
    csvs: {
        type: Object,
        required: true,
    },
});
const page = usePage();
const userId = computed(() => page.props.auth.user.data.id);
useEchoNotification(
    `App.Models.User.${userId.value}`,
    (notification) => {
        setToast(notification.csvId, "success");
        router.reload({
            only: ['csvs'],
            preserveScroll: true,
        });
    },
    "App.Notifications.ExportDatabaseCompleted",
);
useEchoNotification(
    `App.Models.User.${userId.value}`,
    (notification) => {
        setToast(notification.csvId, "fail");
        router.reload({
            only: ['csvs'],
            preserveScroll: true,
        });
    },
    "App.Notifications.ExportDatabaseFailed",
);
const csvId = ref(null);
const status = ref(null);
const setToast = (id, sts) => {
    csvId.value = id;
    status.value = sts;
};
</script>

<template>
    <Head>
        <title>Csvs Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Csvs Index
        </PageHeader>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-6">
                <TableLabel name="Path" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Failed" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Completed" />
            </div>
            <div class="col-span-1"></div>

            <template v-if="csvs.data.length" v-for="csv in csvs.data" :key="csv.id">
                <div class="col-span-1">
                    <TableText>{{ csv.id }}</TableText>
                </div>
                <div class="col-span-6">
                    <TableText>{{ csv.path }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(csv.failed_at) }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(csv.failed_at, "time") }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(csv.completed_at) }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(csv.completed_at, "time") }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableLink
                        v-if="csv.path"
                        :href="route('download.db.csv', csv.id)"
                        as="a"
                    >
                        Download
                    </TableLink>
                    <DisabledTableLink
                        v-else
                    >
                        Download
                    </DisabledTableLink>
                </div>
            </template>

            <template v-else>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-6">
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
                <div class="col-span-1">
                    <DisabledTableLink>Download</DisabledTableLink>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="csvs.meta.links" />
    </FooterSection>
</template>
