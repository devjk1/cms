<script setup>
import FormInput from "@/components/form/FormInput.vue";
import InputSearch from "@/components/search/InputSearch.vue";
import TablePagination from "@/components/table/TablePagination.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import { watch } from "vue";
import CardPage from "@/components/CardPage.vue";
import debounce from "lodash-es/debounce";

const props = defineProps({
    pages: {
        type: Object,
    },
    search: {
        type: [String, null],
        required: false,
    },
    searchTag: {
        type: [String, null],
        required: false,
    },
});
const debounceDelay = 300;
const form = useForm({
    search: props.search,
    searchTag: props.searchTag,
});
watch(
    form,
    debounce(function () {
        router.get(route("home"), form, { preserveState: true });
    }, debounceDelay),
    { deep: true },
);
const searchPageTags = (tag) => {
    form.searchTag = tag.name;
};
</script>

<template>
    <Head>
        <title>Home</title>
    </Head>

    <MainSection>
        <div class="grid grid-cols-12 gap-4 mx-auto max-w-7xl">
            <div class="col-span-0 md:col-span-6"></div>
            <div class="col-span-12 md:col-span-6">
                <FormInput
                    v-model="form.search"
                    id="search-pages"
                    placeholder="Search by Title . . ."
                    :disabled="form.processing"
                />
            </div>

            <div class="col-span-0 md:col-span-6"></div>
            <div class="col-span-12 md:col-span-6 relative">
                <InputSearch
                    @set-tag="searchPageTags($event)"
                    type="tags"
                    id="search-tags"
                    placeholder="Search by Tag . . ."
                    :reset-button="true"
                    :debounce-delay="debounceDelay"
                />
            </div>

            <template v-for="page in pages.data" :key="page.id">
                <div class="col-span-12">
                    <CardPage
                        :href="route('pages.show', page)"
                        :title="page.name"
                        :author="page.user.name"
                        :text="page.parts[0].text"
                    />
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="pages.meta.links" />
    </FooterSection>
</template>
