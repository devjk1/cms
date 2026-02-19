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
    locations: {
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
        router.get(route("locations.index"), form, { preserveState: true });
    },
);
</script>

<template>
    <Head>
        <title>Locations Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Locations Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search Locations . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-4">
                <TableLabel name="City" />
            </div>
            <div class="col-span-2">
                <TableLabel name="State" />
            </div>
            <div class="col-span-4">
                <TableLabel name="Country" />
            </div>
            <div class="col-span-1"></div>

            <template v-if="locations.data.length" v-for="location in locations.data" :key="location.id">
                <div class="col-span-1">
                    <TableText>{{ location.id }}</TableText>
                </div>
                <div class="col-span-4">
                    <TableText>{{ location.city?.name }}</TableText>
                </div>
                <div class="col-span-2">
                    <TableText>{{ location.state?.name }}</TableText>
                </div>
                <div class="col-span-4">
                    <TableText>{{ location.country.name }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableLink :href="route('locations.edit', location.id)">Edit</TableLink>
                </div>
            </template>

            <template v-else>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-4">
                    <TableText></TableText>
                </div>
                <div class="col-span-2">
                    <TableText></TableText>
                </div>
                <div class="col-span-4">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Edit</DisabledTableLink>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="locations.meta.links" />
    </FooterSection>
</template>
