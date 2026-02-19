<script setup>
import FormInput from "@/components/form/FormInput.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableLink from "@/components/table/TableLink.vue";
import TablePagination from "@/components/table/TablePagination.vue";
import TableText from "@/components/table/TableText.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import { watch } from "vue";
import DisabledTableLink from "@/components/table/DisabledTableLink.vue";
import PageHeader from "@/components/PageHeader.vue";

const props = defineProps({
    conferences: {
        type: Object,
        required: true,
    },
    search: {
        type: [String, null],
        required: true,
    },
});
const form = useForm({
    search: props.search,
});
watch(
    () => form.search,
    () => {
        router.get(route("conferences.index"), form, { preserveState: true });
    },
);
</script>

<template>
    <Head>
        <title>Conferences Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Conferences Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search Conferences . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-7">
                <TableLabel name="Conference" />
            </div>
            <div class="col-span-1">
                <TableLabel name="Volume" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Issue No." />
            </div>
            <div class="col-span-1"></div>

            <template v-if="conferences.data.length" v-for="conference in conferences.data" :key="conference.id">
                <div class="col-span-1">
                    <TableText>{{ conference.id }}</TableText>
                </div>
                <div class="col-span-7">
                    <TableText>{{ conference.name }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ conference.volume }}</TableText>
                </div>
                <div class="col-span-2">
                    <TableText>{{ conference.issue_number }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableLink :href="route('conferences.edit', conference.id)">Edit</TableLink>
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
                <div class="col-span-2">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Edit</DisabledTableLink>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="conferences.meta.links" />
    </FooterSection>
</template>
