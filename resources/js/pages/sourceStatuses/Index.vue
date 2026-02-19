<script setup>
import TableText from "@/components/table/TableText.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head } from "@inertiajs/vue3";

const props = defineProps({
    sourceStatuses: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head>
        <title>Source Statuses Index</title>
    </Head>

    <MainSection>
        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">ID</div>
            <div class="col-span-10">Source Status</div>
            <div class="col-span-1"></div>
            <template v-for="sourceStatus in sourceStatuses.data" :key="sourceStatus.id">
                <div class="col-span-1">
                    <TableText>{{ sourceStatus.id }}</TableText>
                </div>
                <div class="col-span-10">
                    <TableText>{{ sourceStatus.name }}</TableText>
                </div>
                <div class="col-span-1"></div>
            </template>
        </div>
    </MainSection>
</template>
