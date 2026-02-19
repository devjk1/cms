<script setup>
import ButtonClear from "@/components/button/ButtonClear.vue";
import ButtonToggleCheckmark from "@/components/button/ButtonToggleCheckmark.vue";
import FormDropdown from "@/components/form/FormDropdown.vue";
import FormInput from "@/components/form/FormInput.vue";
import InputSearch from "@/components/search/InputSearch.vue";
import DownMark from "@/components/svg/DownMark.vue";
import PlusMark from "@/components/svg/PlusMark.vue";
import UpMark from "@/components/svg/UpMark.vue";
import XMark from "@/components/svg/XMark.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableText from "@/components/table/TableText.vue";
import { useConferences } from "@/composables/conferences.js";
import { useEditors } from "@/composables/editors.js";
import { useJournals } from "@/composables/journals.js";
import { useLocations } from "@/composables/locations.js";
import { usePublishers } from "@/composables/publishers.js";
import { useSources } from "@/composables/sources.js";
import { useSourceStatuses } from "@/composables/sourceStatuses.js";
import { useSourceTypes } from "@/composables/sourceTypes.js";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { computed, onBeforeMount, ref } from "vue";
import Warning from "@/components/Warning.vue";
import LinkEdit from "@/components/link/LinkEdit.vue";
import FormButton from "@/components/form/FormButton.vue";
import FormButtonControl from "@/components/form/FormButtonControl.vue";
import PageHeader from "@/components/PageHeader.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";

const { defaultSource, setSource } = useSources();
const { defaultSourceType, setSourceType } = useSourceTypes();
const { defaultPublisher, setPublisher, resetPublisher } = usePublishers();
const {
    defaultAuthor,
    setAuthors,
    setAuthor,
    resetAuthor,
    defaultBookEditor,
    setBookEditors,
    setBookEditor,
    resetBookEditor,
    authorToString,
    bookEditorToString,
} = useEditors();
const { defaultLocation, setLocation, resetLocation, setState, setCountry, locationToString } = useLocations();
const { defaultConference, setConference, resetConference, conferenceToString } = useConferences();
const { defaultJournal, setJournal, resetJournal, journalToString } = useJournals();
const {
    defaultSourceStatuses,
    setSourceStatuses,
    toggleIsMasters,
    toggleIsPhd,
    toggleIsThesis,
    toggleIsDissertation,
    toggleIsSubmittedForPublication,
    toggleIsToBePublished,
    toggleIsEarlyAccess,
    toggleIsUnpublished,
    toggleIsPrivateCommunication,
} = useSourceStatuses();

const props = defineProps({
    source: {
        type: Object,
        required: true,
    },
    source_types: {
        type: Object,
        required: true,
    },
    count: {
        type: Number,
        required: true,
    },
});
const form = useForm({});
const formSource = ref({});
const formSourceType = ref({});
const formPublisher = ref({});
const formLocation = ref({});
const formConference = ref({});
const formJournal = ref({});
const formSourceStatuses = ref({});
const formAuthors = ref({ authors: [] });
const formEditors = ref({ editors: [] });

onBeforeMount(() => {
    formSource.value = defaultSource();
    formSourceType.value = defaultSourceType();
    formPublisher.value = defaultPublisher();
    formLocation.value = defaultLocation();
    formConference.value = defaultConference();
    formJournal.value = defaultJournal();
    formSourceStatuses.value = defaultSourceStatuses();

    setSource(props.source.data, formSource.value);
    setSourceType(props.source.data.sourceType, formSourceType.value);
    setPublisher(props.source.data.publisher, formPublisher.value);
    setLocation(props.source.data.location, formLocation.value);
    setConference(props.source.data.conference, formConference.value);
    setJournal(props.source.data.journal, formJournal.value);
    setSourceStatuses(props.source.data.sourceStatuses, formSourceStatuses.value);

    setAuthors(props.source.data.authors, formAuthors.value);
    setBookEditors(props.source.data.editors, formEditors.value);

    formSource.value.position = 0;
});
const submit = () => {
    form.transform((data) => ({
        ...data,
        ...formSource.value,
        ...formSourceType.value,
        ...formPublisher.value,
        ...formLocation.value,
        ...formConference.value,
        ...formJournal.value,
        ...formSourceStatuses.value,
        ...formAuthors.value,
        ...formEditors.value,
    })).post(
        route("sources.update", {
            _method: "PATCH",
            source: props.source.data.id,
        }),
    );
};
const addAuthor = (target) => {
    const authorsSize = target.authors.length;
    target.authors[authorsSize] = defaultAuthor();
    target.authors[authorsSize].position = authorsSize;
};
const deleteAuthor = (authorPosition, target) => {
    target.authors.splice(authorPosition, 1);
    target.authors.forEach((author) => {
        if (author.position > authorPosition) author.position--;
    });
};
const moveUpAuthor = (authorPosition, target) => {
    if (authorPosition > 0) {
        let swappedAuthor = target.authors[authorPosition - 1];
        target.authors[authorPosition].position = authorPosition - 1;
        target.authors[swappedAuthor.position] = target.authors[authorPosition];
        target.authors[authorPosition] = swappedAuthor;
        target.authors[authorPosition].position = authorPosition;
    }
};
const moveDownAuthor = (authorPosition, target) => {
    if (authorPosition + 1 < target.authors.length) {
        let swappedAuthor = target.authors[authorPosition + 1];
        target.authors[authorPosition].position = authorPosition + 1;
        target.authors[swappedAuthor.position] = target.authors[authorPosition];
        target.authors[authorPosition] = swappedAuthor;
        target.authors[authorPosition].position = authorPosition;
    }
};
const addBookEditor = (target) => {
    const editorsSize = target.editors.length;
    target.editors[editorsSize] = defaultBookEditor();
    target.editors[editorsSize].position = editorsSize;
};
const deleteBookEditor = (editorPosition, target) => {
    target.editors.splice(editorPosition, 1);
    target.editors.forEach((editor) => {
        if (editor.position > editorPosition) editor.position--;
    });
};
const moveUpBookEditor = (editorPosition, target) => {
    if (editorPosition > 0) {
        let swappedEditor = target.editors[editorPosition - 1];
        target.editors[editorPosition].position = editorPosition - 1;
        target.editors[swappedEditor.position] = target.editors[editorPosition];
        target.editors[editorPosition] = swappedEditor;
        target.editors[editorPosition].position = editorPosition;
    }
};
const moveDownBookEditor = (editorPosition, target) => {
    if (editorPosition + 1 < target.editors.length) {
        let swappedEditor = target.editors[editorPosition + 1];
        target.editors[editorPosition].position = editorPosition + 1;
        target.editors[swappedEditor.position] = target.editors[editorPosition];
        target.editors[editorPosition] = swappedEditor;
        target.editors[editorPosition].position = editorPosition;
    }
};
const warningMessage = computed(() => {
    return `Editing this Source will affect ${props.count} Citations`;
});
</script>

<template>
    <Head>
        <title>Sources Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Source -
            <span>
                {{ source.data.name }}
            </span>
        </PageHeader>
        <Warning v-if="count" :message="warningMessage" />

        <form
            @submit.prevent="submit"
            id="form"
        >
            <div class="grid grid-cols-12 items-end gap-2">
                <div class="col-span-1">
                    <TableLabel name="ID" />
                </div>
                <div class="col-span-3">
                    <TableLabel
                        name="Source Type"
                        :id="`citation-source-type-${formSource.key}`"
                    />
                </div>
                <div class="col-span-8">
                    <TableLabel
                        name="Source Title"
                        :id="`citation-source-title-${formSource.key}`"
                    />
                </div>

                <div class="col-span-1">
                    <TableText>{{ formSource.source_id }}</TableText>
                </div>
                <div class="col-span-3">
                    <FormDropdown
                        :data="source_types.data"
                        @set-source-type="setSourceType($event, formSourceType)"
                        type="source_types"
                        :label="formSourceType.source_type"
                        :id="`citation-source-type-${formSource.key}`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-8">
                    <FormInput
                        v-model="formSource.source_title"
                        :id="`citation-${formSource.position + 1}-source_title`"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <TableError :error="form.errors.source_type" />
                </div>
                <div class="col-span-8">
                    <TableError :error="form.errors.source_title" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <TableLabel
                        name="Volume"
                        :id="`citation-${formSource.position + 1}-volume`"
                    />
                </div>
                <div class="col-span-1">
                    <TableLabel
                        name="Edition"
                        :id="`citation-${formSource.position + 1}-edition`"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-8">
                    <TableLabel
                        name="Volume Title"
                        :id="`citation-${formSource.position + 1}-volume_title`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <FormInput
                        v-model="formSource.source_volume"
                        :id="`citation-${formSource.position + 1}-volume`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1">
                    <FormInput
                        v-model="formSource.source_edition"
                        :id="`citation-${formSource.position + 1}-edition`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-8">
                    <FormInput
                        v-model="formSource.source_volume_title"
                        :id="`citation-${formSource.position + 1}-volume_title`"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <TableError :error="form.errors.source_volume" />
                </div>
                <div class="col-span-1">
                    <TableError :error="form.errors.source_edition" />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-8">
                    <TableError :error="form.errors.source_volume_title" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <TableLabel
                        name="DOI"
                        :id="`citation-${formSource.position + 1}-doi`"
                    />
                </div>
                <div class="col-span-1">
                    <TableLabel
                        name="Series"
                        :id="`citation-${formSource.position + 1}-series`"
                    />
                </div>
                <div class="col-span-8">
                    <TableLabel
                        name="Series Title"
                        :id="`citation-${formSource.position + 1}-series_title`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <FormInput
                        v-model="formSource.source_doi"
                        :id="`citation-${formSource.position + 1}-doi`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1">
                    <FormInput
                        v-model="formSource.source_series"
                        :id="`citation-${formSource.position + 1}-series`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-8">
                    <FormInput
                        v-model="formSource.source_series_title"
                        :id="`citation-${formSource.position + 1}-series_title`"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <TableError :error="form.errors.source_doi" />
                </div>
                <div class="col-span-1">
                    <TableError :error="form.errors.source_series" />
                </div>
                <div class="col-span-8">
                    <TableError :error="form.errors.source_series_title" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <TableLabel
                        name="Published Date"
                        :id="`citation-${formSource.position + 1}-published_date`"
                    />
                </div>
                <div class="col-span-2">
                    <TableLabel
                        name="Conference Date"
                        :id="`citation-${formSource.position + 1}-conference_date`"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <TableLabel
                        name="Translator"
                        :id="`citation-${formSource.position + 1}-source-translator`"
                    />
                </div>
                <div class="col-span-3">
                    <TableLabel
                        name="Language (untranslated)"
                        :id="`citation-${formSource.position + 1}-source-language`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <FormInput
                        v-model="formSource.published_date"
                        :id="`citation-${formSource.position + 1}-published_date`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-2">
                    <FormInput
                        v-model="formSource.conference_date"
                        :id="`citation-${formSource.position + 1}-conference_date`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <FormInput
                        v-model="formSource.source_translator"
                        :id="`citation-${formSource.position + 1}-source-translator`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-3">
                    <FormInput
                        v-model="formSource.source_language"
                        :id="`citation-${formSource.position + 1}-source-language`"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <TableError :error="form.errors.published_date" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.conference_date" />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <TableError :error="form.errors.source_translator" />
                </div>
                <div class="col-span-3">
                    <TableError :error="form.errors.source_language" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableLabel
                        name="Article Number"
                        :id="`citation-${formSource.position + 1}-article_number`"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <FormInput
                        v-model="formSource.source_article_number"
                        :id="`citation-${formSource.position + 1}-article_number`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.source_article_number" />
                </div>
                <div class="col-span-6"></div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableLabel
                        name="Paper Number"
                        :id="`citation-${formSource.position + 1}-paper_number`"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <FormInput
                        v-model="formSource.source_paper_number"
                        :id="`citation-${formSource.position + 1}-paper_number`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.source_paper_number" />
                </div>
                <div class="col-span-6"></div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableLabel
                        name="Patent Number"
                        :id="`citation-${formSource.position + 1}-patent_number`"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <FormInput
                        v-model="formSource.source_patent_number"
                        :id="`citation-${formSource.position + 1}-patent_number`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.source_patent_number" />
                </div>
                <div class="col-span-6"></div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableLabel
                        name="Report Number"
                        :id="`citation-${formSource.position + 1}-report_number`"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <FormInput
                        v-model="formSource.source_report_number"
                        :id="`citation-${formSource.position + 1}-report_number`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.source_report_number" />
                </div>
                <div class="col-span-6"></div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableLabel
                        name="Arxiv Number"
                        :id="`citation-${formSource.position + 1}-arxiv_number`"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <FormInput
                        v-model="formSource.source_arxiv_number"
                        :id="`citation-${formSource.position + 1}-arxiv_number`"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-6"></div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.source_arxiv_number" />
                </div>
                <div class="col-span-6"></div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-11 flex items-center gap-x-8">
                    <TableLabel
                        name="Publisher"
                        :id="`citation-publisher-${formSource.key}`"
                    />
                    <ButtonClear
                        @click="resetPublisher(formPublisher)"
                        title="Clear all Publisher fields"
                        :disabled="form.processing"
                    />
                    <LinkEdit
                        v-if="formPublisher.publisher_id"
                        :href="route('publishers.edit', formPublisher.publisher_id)"
                        :title="`Go to edit Publisher ${formPublisher.publisher}`"
                    >
                        edit
                    </LinkEdit>
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <InputSearch
                        v-model="formPublisher.publisher"
                        @set-publisher="setPublisher($event, formPublisher)"
                        type="publishers"
                        :disabled="formPublisher.publisher_id || form.processing"
                        :id="`citation-publisher-${formSource.key}`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <TableError :error="form.errors.publisher" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-5 flex items-center gap-x-8">
                    <TableLabel
                        name="Published City"
                        :id="`citation-location-city-${formLocation.key}`"
                    />
                    <ButtonClear
                        @click="resetLocation(formLocation)"
                        title="Clear all Location fields"
                        :disabled="form.processing"
                    />
                    <LinkEdit
                        v-if="formLocation.location_id"
                        :href="route('locations.edit', formLocation.location_id)"
                        :title="`Go to edit Location ${locationToString(formLocation.location_city, formLocation.location_state, formLocation.location_country)}`"
                    >
                        edit
                    </LinkEdit>
                </div>
                <div class="col-span-2">
                    <TableLabel
                        name="State"
                        :id="`citation-location-state-${formLocation.key}`"
                    />
                </div>
                <div class="col-span-4">
                    <TableLabel
                        name="Country"
                        :id="`citation-location-country-${formLocation.key}`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <InputSearch
                        v-model="formLocation.location_city"
                        @set-location="setLocation($event, formLocation)"
                        type="locations"
                        :disabled="formLocation.location_id || form.processing"
                        :id="`citation-location-city-${formLocation.key}`"
                    />
                </div>
                <div class="col-span-2">
                    <InputSearch
                        v-model="formLocation.location_state"
                        @set-state="setState($event, formLocation)"
                        type="states"
                        :disabled="formLocation.location_id || formLocation.location_state_id || form.processing"
                        :id="`citation-location-state-${formLocation.key}`"
                    />
                </div>
                <div class="col-span-4">
                    <InputSearch
                        v-model="formLocation.location_country"
                        @set-country="setCountry($event, formLocation)"
                        type="countries"
                        :disabled="formLocation.location_id || formLocation.location_country_id || form.processing"
                        :id="`citation-location-country-${formLocation.key}`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-5">
                    <TableError :error="form.errors.location_city" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.location_state" />
                </div>
                <div class="col-span-4">
                    <TableError :error="form.errors.location_country" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-7 flex items-center gap-x-8">
                    <TableLabel
                        name="Conference"
                        :id="`citation-${formConference.position + 1}-conference_name`"
                    />
                    <ButtonClear
                        @click="resetConference(formConference)"
                        title="Clear all Conference fields"
                        :disabled="form.processing"
                    />
                    <LinkEdit
                        v-if="formConference.conference_id"
                        :href="route('conferences.edit', formConference.conference_id)"
                        :title="`Go to edit Conference ${conferenceToString(formConference.conference, formConference.conference_volume, formConference.conference_issue_number)}`"
                    >
                        edit
                    </LinkEdit>
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <TableLabel
                        name="C. Volume"
                        :id="`citation-${formSource.position + 1}-conference_date`"
                    />
                </div>
                <div class="col-span-2">
                    <TableLabel
                        name="Issue No."
                        :id="`citation-${formSource.position + 1}-conference_date`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-7">
                    <InputSearch
                        v-model="formConference.conference"
                        @set-conference="setConference($event, formConference)"
                        type="conferences"
                        :disabled="formConference.conference_id || form.processing"
                        :id="`citation-${formConference.position + 1}-conference_name`"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <FormInput
                        v-model="formConference.conference_volume"
                        :id="`citation-${formSource.position + 1}-conference_volume`"
                        :disabled="formConference.conference_id || form.processing"
                    />
                </div>
                <div class="col-span-2">
                    <FormInput
                        v-model="formConference.conference_issue_number"
                        :id="`citation-${formSource.position + 1}-conference_issue_number`"
                        :disabled="formConference.conference_id || form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-7">
                    <TableError :error="form.errors.conference" />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <TableError :error="form.errors.conference_volume" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.conference_issue_number" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-7 flex items-center gap-x-8">
                    <TableLabel
                        name="Journal"
                        :id="`citation-${formJournal.position + 1}-journal_title`"
                    />
                    <ButtonClear
                        @click="resetJournal(formJournal)"
                        title="Clear all Journal fields"
                        :disabled="form.processing"
                    />
                    <LinkEdit
                        v-if="formJournal.journal_id"
                        :href="route('journals.edit', formJournal.journal_id)"
                        :title="`Go to edit Journal ${journalToString(formJournal.journal_title, formJournal.journal_volume, formJournal.journal_issue_number)}`"
                    >
                        edit
                    </LinkEdit>
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <TableLabel
                        name="J. Volume"
                        :id="`citation-${formSource.position + 1}-journal_volume`"
                    />
                </div>
                <div class="col-span-2">
                    <TableLabel
                        name="Issue No."
                        :id="`citation-${formSource.position + 1}-journal_issue_number`"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-7">
                    <InputSearch
                        v-model="formJournal.journal_title"
                        @set-journal="setJournal($event, formJournal)"
                        type="journals"
                        :disabled="formJournal.journal_id || form.processing"
                        :id="`citation-${formJournal.position + 1}-journal_title`"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <FormInput
                        v-model="formJournal.journal_volume"
                        :id="`citation-${formSource.position + 1}-journal_volume`"
                        :disabled="formJournal.journal_id || form.processing"
                    />
                </div>
                <div class="col-span-2">
                    <FormInput
                        v-model="formJournal.journal_issue_number"
                        :id="`citation-${formSource.position + 1}-journal_issue_number`"
                        :disabled="formJournal.journal_id || form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-7">
                    <TableError :error="form.errors.journal_title" />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <TableError :error="form.errors.journal_volume" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.journal_issue_number" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-2 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsMasters(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_masters"
                    />
                    <span>M.S.</span>
                </div>
                <div class="col-span-2 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsThesis(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_thesis"
                    />
                    <span>Thesis</span>
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsSubmittedForPublication(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_submitted_for_publication"
                    />
                    <span>Submitted for Publication</span>
                </div>
                <div class="col-span-3 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsUnpublished(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_unpublished"
                    />
                    <span>Unpublished</span>
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <TableError :error="form.errors.status_is_masters" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.status_is_thesis" />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <TableError :error="form.errors.status_is_submitted_for_publication" />
                </div>
                <div class="col-span-3">
                    <TableError :error="form.errors.status_is_unpublished" />
                </div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-2 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsPhd(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_phd"
                    />
                    <span>Ph.D.</span>
                </div>
                <div class="col-span-2 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsDissertation(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_dissertation"
                    />
                    <span>Dissertation</span>
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsToBePublished(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_to_be_published"
                    />
                    <span>To be Published</span>
                </div>
                <div class="col-span-3 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsPrivateCommunication(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_private_communication"
                    />
                    <span>Private Communication</span>
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-2">
                    <TableError :error="form.errors.status_is_phd" />
                </div>
                <div class="col-span-2">
                    <TableError :error="form.errors.status_is_dissertation" />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <TableError :error="form.errors.status_is_to_be_published" />
                </div>
                <div class="col-span-3">
                    <TableError :error="form.errors.status_is_private_communication" />
                </div>
                <!-- row -->
                <div class="col-span-6"></div>
                <div class="col-span-3 flex items-center gap-x-4">
                    <ButtonToggleCheckmark
                        @click="toggleIsEarlyAccess(formSourceStatuses)"
                        :showing="formSourceStatuses.status_is_early_access"
                    />
                    <span>Early Access</span>
                </div>
                <div class="col-span-3"></div>

                <div class="col-span-6"></div>
                <div class="col-span-3">
                    <TableError :error="form.errors.status_is_early_access" />
                </div>
                <div class="col-span-3"></div>
                <!-- row -->
                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <FormButton
                        @click="addAuthor(formAuthors)"
                        :title="`Add Author`"
                        :disabled="form.processing"
                        type="button"
                    >
                        <PlusMark class="size-4" />
                        <span>Author</span>
                    </FormButton>
                </div>

                <template
                    v-for="author in formAuthors.authors"
                    :key="author.key"
                >
                    <div class="col-span-1"></div>
                    <div class="col-span-11 flex items-center justify-end">
                        <FormButtonControl
                            @click="moveUpAuthor(author.position, formAuthors)"
                            :title="`Move author ${author.position + 1} up`"
                            :disabled="form.processing"
                        >
                            <UpMark class="size-4" />
                        </FormButtonControl>
                        <FormButtonControl
                            @click="moveDownAuthor(author.position, formAuthors)"
                            :title="`Move author ${author.position + 1} down`"
                            :disabled="form.processing"
                            class="ml-2"
                        >
                            <DownMark class="size-4" />
                        </FormButtonControl>
                        <FormButtonControl
                            @click="deleteAuthor(author.position, formAuthors)"
                            :title="`Delete author ${author.position + 1}`"
                            :disabled="form.processing"
                            class="ml-6"
                        >
                            <XMark class="size-4" />
                        </FormButtonControl>
                    </div>
                    <!-- row -->
                    <div class="col-span-1"></div>
                    <div class="col-span-4 flex items-center gap-x-8">
                        <TableLabel
                            :name="author.position === 0 ? `Author Last Name (primary)` : `Author Last Name`"
                            :id="`citation-author-last-name-${author.key}`"
                        />
                        <ButtonClear
                            @click="resetAuthor(author)"
                            :title="`Clear all Author ${author.position + 1} fields`"
                            :disabled="form.processing"
                        />
                        <LinkEdit
                            v-if="author.id"
                            :href="route('authors.edit', author.id)"
                            :title="`Go to edit Author ${authorToString(author.last_name, author.first_name, author.middle_name)}`"
                        >
                            edit
                        </LinkEdit>
                    </div>
                    <div class="col-span-4">
                        <TableLabel
                            name="First Name"
                            :id="`citation-author-first-name-${author.key}`"
                        />
                    </div>
                    <div class="col-span-3">
                        <TableLabel
                            name="Middle Name"
                            :id="`citation-author-middle-name-${author.key}`"
                        />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-4">
                        <InputSearch
                            v-model="author.last_name"
                            @set-author="setAuthor($event, author)"
                            type="authors"
                            :disabled="author.id || form.processing"
                            :id="`citation-author-last-name-${author.key}`"
                        />
                    </div>
                    <div class="col-span-4">
                        <InputSearch
                            v-model="author.first_name"
                            @set-author="setAuthor($event, author)"
                            type="authors"
                            :disabled="author.id || form.processing"
                            :id="`citation-author-first-name-${author.key}`"
                        />
                    </div>
                    <div class="col-span-3">
                        <InputSearch
                            v-model="author.middle_name"
                            @set-author="setAuthor($event, author)"
                            type="authors"
                            :disabled="author.id || form.processing"
                            :id="`citation-author-middle-name-${author.key}`"
                        />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-4">
                        <TableError :error="form.errors[`authors.${author.position}.last_name`]" />
                    </div>
                    <div class="col-span-4">
                        <TableError :error="form.errors[`authors.${author.position}.first_name`]" />
                    </div>
                    <div class="col-span-3">
                        <TableError :error="form.errors[`authors.${author.position}.middle_name`]" />
                    </div>
                </template>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <FormButton
                        @click="addBookEditor(formEditors)"
                        :title="`Add Editor`"
                        :disabled="form.processing"
                        type="button"
                    >
                        <PlusMark class="size-4" />
                        <span>Editor</span>
                    </FormButton>
                </div>

                <template
                    v-for="editor in formEditors.editors"
                    :key="editor.key"
                >
                    <div class="col-span-1"></div>
                    <div class="col-span-11 flex items-center justify-end">
                        <FormButtonControl
                            @click="moveUpBookEditor(editor.position, formEditors)"
                            :title="`Move editor ${editor.position + 1} up`"
                            :disabled="form.processing"
                        >
                            <UpMark class="size-4" />
                        </FormButtonControl>
                        <FormButtonControl
                            @click="moveDownBookEditor(editor.position, formEditors)"
                            :title="`Move editor ${editor.position + 1} down`"
                            :disabled="form.processing"
                            class="ml-2"
                        >
                            <DownMark class="size-4" />
                        </FormButtonControl>
                        <FormButtonControl
                            @click="deleteBookEditor(editor.position, formEditors)"
                            :title="`Delete editor ${editor.position + 1}`"
                            :disabled="form.processing"
                            class="ml-6"
                        >
                            <XMark class="size-4" />
                        </FormButtonControl>
                    </div>
                    <!-- row -->
                    <div class="col-span-1"></div>
                    <div class="col-span-4 flex items-center gap-x-8">
                        <TableLabel
                            :name="editor.position === 0 ? `Editor Last Name (primary)` : `Editor Last Name`"
                            :id="`citation-editor-last-name-${editor.key}`"
                        />
                        <ButtonClear
                            @click="resetBookEditor(editor)"
                            :title="`Clear all Editor ${editor.position + 1} fields`"
                            :disabled="form.processing"
                        />
                        <LinkEdit
                            v-if="editor.id"
                            :href="route('editors.edit', editor.id)"
                            :title="`Go to edit Editor ${bookEditorToString(editor.last_name, editor.first_name, editor.middle_name)}`"
                        >
                            edit
                        </LinkEdit>
                    </div>
                    <div class="col-span-4">
                        <TableLabel
                            name="First Name"
                            :id="`citation-editor-first-name-${editor.key}`"
                        />
                    </div>
                    <div class="col-span-3">
                        <TableLabel
                            name="Middle Name"
                            :id="`citation-editor-middle-name-${editor.key}`"
                        />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-4">
                        <InputSearch
                            v-model="editor.last_name"
                            @set-book-editor="setBookEditor($event, editor)"
                            type="editors"
                            :disabled="editor.id || form.processing"
                            :id="`citation-editor-last-name-${editor.key}`"
                        />
                    </div>
                    <div class="col-span-4">
                        <InputSearch
                            v-model="editor.first_name"
                            @set-book-editor="setBookEditor($event, editor)"
                            type="editors"
                            :disabled="editor.id || form.processing"
                            :id="`citation-editor-first-name-${editor.key}`"
                        />
                    </div>
                    <div class="col-span-3">
                        <InputSearch
                            v-model="editor.middle_name"
                            @set-book-editor="setBookEditor($event, editor)"
                            type="editors"
                            :disabled="editor.id || form.processing"
                            :id="`citation-editor-middle-name-${editor.key}`"
                        />
                    </div>

                    <div class="col-span-1"></div>
                    <div class="col-span-4">
                        <TableError :error="form.errors[`editors.${editor.position}.last_name`]" />
                    </div>
                    <div class="col-span-4">
                        <TableError :error="form.errors[`editors.${editor.position}.first_name`]" />
                    </div>
                    <div class="col-span-3">
                        <TableError :error="form.errors[`editors.${editor.position}.middle_name`]" />
                    </div>
                </template>
            </div>
        </form>
    </MainSection>

    <FooterSection>
        <div class="flex justify-end">
            <FooterButtonAccent
                type="submit"
                form="form"
                title="Save"
                :disabled="form.processing"
                class="px-16"
            >
                Save
            </FooterButtonAccent>
        </div>
    </FooterSection>
</template>
