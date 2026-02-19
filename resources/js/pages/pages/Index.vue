<script setup>
import FormInput from "@/components/form/FormInput.vue";
import InputSearch from "@/components/search/InputSearch.vue";
import CheckMark from "@/components/svg/CheckMark.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableLink from "@/components/table/TableLink.vue";
import TablePagination from "@/components/table/TablePagination.vue";
import TableText from "@/components/table/TableText.vue";
import { formatTime } from "@/helpers.js";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import { watch } from "vue";
import DisabledTableLink from "@/components/table/DisabledTableLink.vue";
import PageHeader from "@/components/PageHeader.vue";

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
const form = useForm({
    search: props.search,
    searchTag: props.searchTag,
});
watch(
    form,
    () => {
        router.get(route("pages.index"), form, { preserveState: true });
    },
    { deep: true },
);
const searchPageTags = (tag) => {
    form.searchTag = tag.name;
};
</script>

<template>
    <Head>
        <title>Pages Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Pages Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/3">
                <FormInput
                    v-model="form.search"
                    id="search-pages"
                    placeholder="Search by Title . . ."
                    :disabled="form.processing"
                />
            </div>
            <div class="w-1/3">
                <InputSearch
                    @set-tag="searchPageTags($event)"
                    type="tags"
                    id="search-tags"
                    placeholder="Search by Tag . . ."
                    :reset-button="true"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-7">
                <TableLabel name="Page Title" />
            </div>
            <div class="col-span-1">
                <TableLabel name="Author" />
            </div>
            <div class="col-span-1">
                <TableLabel name="Published" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Updated at" />
            </div>
            <div class="col-span-1"></div>

            <template v-if="pages.data.length" v-for="page in pages.data" :key="page.id">
                <div class="col-span-7">
                    <TableText>
                        {{ page.name }}
                    </TableText>
                </div>
                <div class="col-span-1">
                    <TableText>
                        {{ page.user.name }}
                    </TableText>
                </div>
                <div class="col-span-1">
                    <TableText>
                        <CheckMark
                            v-if="page.published_at"
                            class="size-4"
                        />
                    </TableText>
                </div>
                <div class="col-span-1">
                    <TableText>
                        {{ formatTime(page.updated_at) }}
                    </TableText>
                </div>
                <div class="col-span-1">
                    <TableText>
                        {{ formatTime(page.updated_at, "time") }}
                    </TableText>
                </div>
                <div class="col-span-1">
                    <TableLink :href="route('pages.show', page)">Edit</TableLink>
                </div>
            </template>

            <template v-else>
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
                <div class="col-span-1">
                    <DisabledTableLink>Edit</DisabledTableLink>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="pages.meta.links" />
    </FooterSection>
</template>
