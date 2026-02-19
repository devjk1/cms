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
    journals: {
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
        router.get(route("journals.index"), form, { preserveState: true });
    },
);
</script>

<template>
    <Head>
        <title>Journals Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Journals Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search Journals . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-7">
                <TableLabel name="Journal" />
            </div>
            <div class="col-span-1">
                <TableLabel name="Volume" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Issue No." />
            </div>
            <div class="col-span-1"></div>

            <template v-if="journals.data.length" v-for="journal in journals.data" :key="journal.id">
                <div class="col-span-1">
                    <TableText>{{ journal.id }}</TableText>
                </div>
                <div class="col-span-7">
                    <TableText>{{ journal.name }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ journal.volume }}</TableText>
                </div>
                <div class="col-span-2">
                    <TableText>{{ journal.issue_number }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableLink :href="route('journals.edit', journal.id)">Edit</TableLink>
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
        <TablePagination :links="journals.meta.links" />
    </FooterSection>
</template>
