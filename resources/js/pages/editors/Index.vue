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
    editors: {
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
        router.get(route("editors.index"), form, { preserveState: true });
    },
);
</script>

<template>
    <Head>
        <title>Editors Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Editors Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search Editors . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-4">
                <TableLabel name="Last Name" />
            </div>
            <div class="col-span-3">
                <TableLabel name="First Name" />
            </div>
            <div class="col-span-3">
                <TableLabel name="Middle Name" />
            </div>
            <div class="col-span-1"></div>

            <template v-if="editors.data.length" v-for="editor in editors.data" :key="editor.id">
                <div class="col-span-1">
                    <TableText>{{ editor.id }}</TableText>
                </div>
                <div class="col-span-4">
                    <TableText>{{ editor.last_name }}</TableText>
                </div>
                <div class="col-span-3">
                    <TableText>{{ editor.first_name }}</TableText>
                </div>
                <div class="col-span-3">
                    <TableText>{{ editor.middle_name }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableLink :href="route('editors.edit', editor.id)">Edit</TableLink>
                </div>
            </template>

            <template v-else>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-4">
                    <TableText></TableText>
                </div>
                <div class="col-span-3">
                    <TableText></TableText>
                </div>
                <div class="col-span-3">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Edit</DisabledTableLink>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="editors.meta.links" />
    </FooterSection>
</template>
