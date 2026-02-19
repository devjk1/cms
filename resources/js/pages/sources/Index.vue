<script setup>
import FormInput from "@/components/form/FormInput.vue";
import DownMark from "@/components/svg/DownMark.vue";
import UpMark from "@/components/svg/UpMark.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableLink from "@/components/table/TableLink.vue";
import TablePagination from "@/components/table/TablePagination.vue";
import TableText from "@/components/table/TableText.vue";
import { useSources } from "@/composables/sources.js";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import {
    dissertationSourceStatusId,
    earlyAccessSourceStatusId,
    mastersSourceStatusId,
    phdSourceStatusId,
    privateCommunicationSourceStatusId,
    submittedForPublicationSourceStatusId,
    thesisSourceStatusId,
    toBePublishedSourceStatusId,
    unpublishedSourceStatusId,
} from "@/sourceStatuses.js";
import { Head, router, useForm } from "@inertiajs/vue3";
import { onBeforeMount, ref, watch } from "vue";
import DisabledTableLink from "@/components/table/DisabledTableLink.vue";
import PageHeader from "@/components/PageHeader.vue";
const { sourceExtraDetails } = useSources();

const props = defineProps({
    sources: {
        type: Object,
        required: true,
    },
    search: {
        type: [String, null],
        required: true,
    },
});
onBeforeMount(() => {
    resetDropdownToggleBooleans();
});
const form = useForm({
    search: props.search,
});
watch(
    () => form.search,
    () => {
        resetDropdownToggleBooleans();
        router.get(route("sources.index"), form, { preserveState: true });
    },
);
const sourceBooleans = ref([]);
const resetDropdownToggleBooleans = () => {
    const length = props.sources.data.length;
    for (let i = 0; i < length; i++) {
        sourceBooleans.value[i] = {
            showAuthors: false,
            showBookEditors: false,
            showConference: false,
            showJournal: false,
            showLocation: false,
            showSourceDetails: false,
            showSourceStatuses: false,
            showSourceExpanded: false,
        };
    }
};
const toggleAuthors = (index) => {
    sourceBooleans.value[index].showAuthors = !sourceBooleans.value[index].showAuthors;
};
const toggleBookEditors = (index) => {
    sourceBooleans.value[index].showBookEditors = !sourceBooleans.value[index].showBookEditors;
};
const toggleLocation = (index) => {
    sourceBooleans.value[index].showLocation = !sourceBooleans.value[index].showLocation;
};
const toggleJournal = (index) => {
    sourceBooleans.value[index].showJournal = !sourceBooleans.value[index].showJournal;
};
const toggleConference = (index) => {
    sourceBooleans.value[index].showConference = !sourceBooleans.value[index].showConference;
};
const toggleSourceDetails = (index) => {
    sourceBooleans.value[index].showSourceDetails = !sourceBooleans.value[index].showSourceDetails;
};
const toggleSourceStatuses = (index) => {
    sourceBooleans.value[index].showSourceStatuses = !sourceBooleans.value[index].showSourceStatuses;
};
const toggleSourceExpanded = (index) => {
    sourceBooleans.value[index].showSourceExpanded = !sourceBooleans.value[index].showSourceExpanded;
};
const sourceStatus = (source) => {
    let result = "";
    if (source.sourceStatuses.length) {
        source.sourceStatuses.forEach((sourceStatus) => {
            if (sourceStatus.id === mastersSourceStatusId) result += "M.S. ";
            else if (sourceStatus.id === phdSourceStatusId) result += "Ph.D. ";
            if (sourceStatus.id === thesisSourceStatusId) result += "thesis";
            else if (sourceStatus.id === dissertationSourceStatusId) result += "dissertation";
            if (sourceStatus.id === submittedForPublicationSourceStatusId) result += "submitted for publication";
            else if (sourceStatus.id === toBePublishedSourceStatusId) result += "to be published";
            else if (sourceStatus.id === earlyAccessSourceStatusId) result += "early access";
            if (sourceStatus.id === unpublishedSourceStatusId) result += "unpublished";
            else if (sourceStatus.id === privateCommunicationSourceStatusId) result += "private communication";
        });
        return result;
    }
    return "-";
};
const hasSourceDetails = (source) => {
    return source.article_number || source.paper_number || source.patent_number || source.report_number;
};
const previousSourceExpanded = (index) => {
    if (index > 0) {
        const previousIndex = index - 1;
        if (sourceBooleans.value[previousIndex].showSourceExpanded) {
            return true;
        }
        return false;
    }
    return false;
};
</script>

<template>
    <Head>
        <title>Sources Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Sources Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search Sources . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-3">
                <TableLabel name="Type" />
            </div>
            <div class="col-span-7">
                <TableLabel name="Source Title" />
            </div>
            <div class="col-span-1"></div>

            <template v-if="sources.data.length" v-for="(source, index) in sources.data" :key="source.id">
                <template v-if="previousSourceExpanded(index)">
                    <div class="col-span-1">
                        <TableLabel name="ID" />
                    </div>
                    <div class="col-span-3">
                        <TableLabel name="Type" />
                    </div>
                    <div class="col-span-7">
                        <TableLabel name="Source Title" />
                    </div>
                    <div class="col-span-1"></div>
                </template>

                <div class="col-span-1">
                    <button
                        @click="toggleSourceExpanded(index)"
                        type="button"
                        class="flex h-7 w-full cursor-pointer items-center justify-between rounded-sm bg-brand px-1 hover:bg-brand-hover"
                    >
                        <span>{{ source.id }}</span>
                        <DownMark
                            class="size-3"
                            v-show="!sourceBooleans[index].showSourceExpanded"
                        />
                        <UpMark
                            class="size-3"
                            v-show="sourceBooleans[index].showSourceExpanded"
                        />
                    </button>
                </div>
                <div class="col-span-3">
                    <TableText>{{ source.sourceType.name }}</TableText>
                </div>
                <div class="col-span-7">
                    <TableText>
                        {{ source.name }}
                        <span class="ml-2 italic">{{ sourceExtraDetails(source) }}</span>
                    </TableText>
                </div>
                <div class="col-span-1">
                    <TableLink :href="route('sources.edit', source.id)">Edit</TableLink>
                </div>

                <template v-if="sourceBooleans[index].showSourceExpanded">
                    <div class="col-span-1"></div>
                    <div class="col-span-1">
                        <TableLabel name="Volume" />
                    </div>
                    <div class="col-span-1">
                        <TableLabel name="Edition" />
                    </div>
                    <div class="col-span-1"></div>
                    <div class="col-span-8">
                        <TableLabel name="Volume Title" />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-1">
                        <TableText>{{ source.volume }}</TableText>
                    </div>
                    <div class="col-span-1">
                        <TableText>{{ source.edition }}</TableText>
                    </div>
                    <div class="col-span-1"></div>
                    <div class="col-span-8">
                        <TableText>{{ source.volume_title }}</TableText>
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-2">
                        <TableLabel name="DOI" />
                    </div>
                    <div class="col-span-1">
                        <TableLabel name="Series" />
                    </div>
                    <div class="col-span-8">
                        <TableLabel name="Series Title" />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-2">
                        <TableText>{{ source.doi }}</TableText>
                    </div>
                    <div class="col-span-1">
                        <TableText>{{ source.series }}</TableText>
                    </div>
                    <div class="col-span-8">
                        <TableText>{{ source.series_title }}</TableText>
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-7">
                        <TableLabel name="Publisher" />
                    </div>
                    <div class="col-span-2">
                        <TableLabel name="Published Date" />
                    </div>
                    <div class="col-span-2">
                        <TableLabel name="Conference Date" />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-7">
                        <TableText>{{ source.publisher?.name }}</TableText>
                    </div>
                    <div class="col-span-2">
                        <TableText>{{ source.published_date }}</TableText>
                    </div>
                    <div class="col-span-2">
                        <TableText>{{ source.conference_date }}</TableText>
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-7">
                        <TableLabel name="Translator" />
                    </div>
                    <div class="col-span-4">
                        <TableLabel name="Language (untranslated)" />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-7">
                        <TableText>{{ source.translator }}</TableText>
                    </div>
                    <div class="col-span-4">
                        <TableText>{{ source.language }}</TableText>
                    </div>

                    <template v-if="source.authors.length">
                        <div class="col-span-1"></div>
                        <div class="col-span-4">
                            <TableLabel name="Author Last Name" />
                        </div>
                        <div class="col-span-4">
                            <TableLabel name="First Name" />
                        </div>
                        <div class="col-span-3">
                            <TableLabel name="Middle Name" />
                        </div>

                        <div class="col-span-1"></div>
                        <div class="col-span-4">
                            <TableText>{{ source.authors[0].last_name }}</TableText>
                        </div>
                        <div class="col-span-4">
                            <TableText>{{ source.authors[0].first_name }}</TableText>
                        </div>
                        <div class="col-span-3">
                            <TableText>{{ source.authors[0].middle_name }}</TableText>
                        </div>
                    </template>

                    <template v-if="source.authors.length > 1">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleAuthors(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">... more Authors</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showAuthors"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showAuthors"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showAuthors"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showAuthors"
                            class="col-span-4"
                        >
                            <TableLabel name="Author Last Name" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showAuthors"
                            class="col-span-4"
                        >
                            <TableLabel name="First Name" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showAuthors"
                            class="col-span-3"
                        >
                            <TableLabel name="Middle Name" />
                        </div>

                        <template v-for="(author, authorIndex) in source.authors" :key="author.id">
                            <div
                                v-show="sourceBooleans[index].showAuthors && authorIndex > 0"
                                class="col-span-1"
                            ></div>
                            <div
                                v-show="sourceBooleans[index].showAuthors && authorIndex > 0"
                                class="col-span-4"
                            >
                                <TableText>{{ author.last_name }}</TableText>
                            </div>
                            <div
                                v-show="sourceBooleans[index].showAuthors && authorIndex > 0"
                                class="col-span-4"
                            >
                                <TableText>{{ author.first_name }}</TableText>
                            </div>
                            <div
                                v-show="sourceBooleans[index].showAuthors && authorIndex > 0"
                                class="col-span-3"
                            >
                                <TableText>{{ author.middle_name }}</TableText>
                            </div>
                        </template>
                    </template>

                    <template v-if="source.editors.length">
                        <div class="col-span-1"></div>
                        <div class="col-span-4">
                            <TableLabel name="Editor Last Name" />
                        </div>
                        <div class="col-span-4">
                            <TableLabel name="First Name" />
                        </div>
                        <div class="col-span-3">
                            <TableLabel name="Middle Name" />
                        </div>

                        <div class="col-span-1"></div>
                        <div class="col-span-4">
                            <TableText>{{ source.editors[0].last_name }}</TableText>
                        </div>
                        <div class="col-span-4">
                            <TableText>{{ source.editors[0].first_name }}</TableText>
                        </div>
                        <div class="col-span-3">
                            <TableText>{{ source.editors[0].middle_name }}</TableText>
                        </div>
                    </template>

                    <template v-if="source.editors.length > 1">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleBookEditors(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">... more Editors</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showBookEditors"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showBookEditors"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showBookEditors"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showBookEditors"
                            class="col-span-4"
                        >
                            <TableLabel name="Editor Last Name" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showBookEditors"
                            class="col-span-4"
                        >
                            <TableLabel name="First Name" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showBookEditors"
                            class="col-span-3"
                        >
                            <TableLabel name="Middle Name" />
                        </div>

                        <template v-for="(editor, editorIndex) in source.editors" :key="editor.id">
                            <div
                                v-show="sourceBooleans[index].showBookEditors && editorIndex > 0"
                                class="col-span-1"
                            ></div>
                            <div
                                v-show="sourceBooleans[index].showBookEditors && editorIndex > 0"
                                class="col-span-4"
                            >
                                <TableText>{{ editor.last_name }}</TableText>
                            </div>
                            <div
                                v-show="sourceBooleans[index].showBookEditors && editorIndex > 0"
                                class="col-span-4"
                            >
                                <TableText>{{ editor.first_name }}</TableText>
                            </div>
                            <div
                                v-show="sourceBooleans[index].showBookEditors && editorIndex > 0"
                                class="col-span-3"
                            >
                                <TableText>{{ editor.middle_name }}</TableText>
                            </div>
                        </template>
                    </template>

                    <template v-if="source.sourceStatuses.length">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleSourceStatuses(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">Source Statuses</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showSourceStatuses"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showSourceStatuses"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showSourceStatuses"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceStatuses"
                            class="col-span-11"
                        >
                            <TableText>{{ sourceStatus(source) }}</TableText>
                        </div>
                    </template>

                    <template v-if="hasSourceDetails(source)">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleSourceDetails(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">Source Details</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showSourceDetails"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showSourceDetails"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.article_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.article_number"
                            class="col-span-11"
                        >
                            <TableLabel name="Article No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.article_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.article_number"
                            class="col-span-11"
                        >
                            <TableText>{{ source.article_number }}</TableText>
                        </div>

                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.arxiv_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.arxiv_number"
                            class="col-span-11"
                        >
                            <TableLabel name="Arxiv No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.arxiv_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.arxiv_number"
                            class="col-span-11"
                        >
                            <TableText>{{ source.arxiv_number }}</TableText>
                        </div>

                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.paper_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.paper_number"
                            class="col-span-11"
                        >
                            <TableLabel name="Paper No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.paper_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.paper_number"
                            class="col-span-11"
                        >
                            <TableText>{{ source.paper_number }}</TableText>
                        </div>

                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.patent_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.patent_number"
                            class="col-span-11"
                        >
                            <TableLabel name="Patent No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.patent_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.patent_number"
                            class="col-span-11"
                        >
                            <TableText>{{ source.patent_number }}</TableText>
                        </div>

                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.report_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.report_number"
                            class="col-span-11"
                        >
                            <TableLabel name="Report No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.report_number"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showSourceDetails && source.report_number"
                            class="col-span-11"
                        >
                            <TableText>{{ source.report_number }}</TableText>
                        </div>
                    </template>

                    <template v-if="source.location">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleLocation(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">Location</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showLocation"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showLocation"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-5"
                        >
                            <TableLabel name="City" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-2"
                        >
                            <TableLabel name="State" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-4"
                        >
                            <TableLabel name="Country" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-5"
                        >
                            <TableText>{{ source.location?.city?.name }}</TableText>
                        </div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-2"
                        >
                            <TableText>{{ source.location?.state?.name }}</TableText>
                        </div>
                        <div
                            v-show="sourceBooleans[index].showLocation"
                            class="col-span-4"
                        >
                            <TableText>{{ source.location?.country?.name }}</TableText>
                        </div>
                    </template>

                    <template v-if="source.journal">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleJournal(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">Journal</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showJournal"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showJournal"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-1"
                        >
                            <TableLabel name="J. Volume" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-2"
                        >
                            <TableLabel name="Issue No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-8"
                        >
                            <TableLabel name="Journal Title" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-1"
                        >
                            <TableText>{{ source.journal?.volume }}</TableText>
                        </div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-2"
                        >
                            <TableText>{{ source.journal?.issue_number }}</TableText>
                        </div>
                        <div
                            v-show="sourceBooleans[index].showJournal"
                            class="col-span-8"
                        >
                            <TableText>{{ source.journal?.name }}</TableText>
                        </div>
                    </template>

                    <template v-if="source.conference">
                        <div class="col-span-1"></div>
                        <button
                            @click="toggleConference(index)"
                            class="col-span-11 flex cursor-pointer items-center gap-x-2"
                        >
                            <span class="text-sm">Conference</span>
                            <DownMark
                                class="size-3"
                                v-show="!sourceBooleans[index].showConference"
                            />
                            <UpMark
                                class="size-3"
                                v-show="sourceBooleans[index].showConference"
                            />
                        </button>

                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-1"
                        >
                            <TableLabel name="C. Volume" />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-2"
                        >
                            <TableLabel name="Issue No." />
                        </div>
                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-8"
                        >
                            <TableLabel name="Conference Name" />
                        </div>

                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-1"
                        ></div>
                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-1"
                        >
                            <TableText>{{ source.conference?.volume }}</TableText>
                        </div>
                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-2"
                        >
                            <TableText>{{ source.conference?.issue_number }}</TableText>
                        </div>
                        <div
                            v-show="sourceBooleans[index].showConference"
                            class="col-span-8"
                        >
                            <TableText>{{ source.conference?.name }}</TableText>
                        </div>
                    </template>
                </template>
            </template>

            <template v-else>
                <div class="col-span-1">
                    <div class="flex h-7 w-full items-center justify-between rounded-sm bg-brand px-1 hover:bg-brand-hover"></div>
                </div>
                <div class="col-span-3">
                    <TableText></TableText>
                </div>
                <div class="col-span-7">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Edit</DisabledTableLink>
                </div>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <TablePagination :links="sources.meta.links" />
    </FooterSection>
</template>
