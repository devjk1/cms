<script setup>
import ButtonCitationTooltip from "@/components/button/ButtonCitationTooltip.vue";
import ButtonClear from "@/components/button/ButtonClear.vue";
import FormButton from "@/components/form/FormButton.vue";
import ButtonToggleCheckmark from "@/components/button/ButtonToggleCheckmark.vue";
import FormDropdown from "@/components/form/FormDropdown.vue";
import FormInput from "@/components/form/FormInput.vue";
import Modal from "@/components/modal/Modal.vue";
import ModalCitationTooltip from "@/components/modal/ModalCitationTooltip.vue";
import InputSearch from "@/components/search/InputSearch.vue";
import DownMark from "@/components/svg/DownMark.vue";
import ExclamationMark from "@/components/svg/ExclamationMark.vue";
import LeftMark from "@/components/svg/LeftMark.vue";
import PlusMark from "@/components/svg/PlusMark.vue";
import RightMark from "@/components/svg/RightMark.vue";
import UpMark from "@/components/svg/UpMark.vue";
import XMark from "@/components/svg/XMark.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import Editor from "@/components/tiptap/Editor.vue";
import { useConferences } from "@/composables/conferences.js";
import { useEditors } from "@/composables/editors.js";
import { useJournals } from "@/composables/journals.js";
import { useLocations } from "@/composables/locations.js";
import { useModals } from "@/composables/modals.js";
import { usePublishers } from "@/composables/publishers.js";
import { useSourceTypes } from "@/composables/sourceTypes.js";
import { useSources } from "@/composables/sources.js";
import { useTags } from "@/composables/tags.js";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { onBeforeMount, ref, toRef } from "vue";
import FooterButton from "@/components/footer/FooterButton.vue";
import FormInputFile from "@/components/form/FormInputFile.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";
import FormButtonControl from "@/components/form/FormButtonControl.vue";
import PageHeader from "@/components/PageHeader.vue";
import ModalButtonEdit from "@/components/modal/ModalButtonEdit.vue";
import PagePreview from "@/pages/pages/PagePreview.vue";
import FormButtonAccent from "@/components/form/FormButtonAccent.vue";
import ModalAddNewEditor from "@/components/modal/ModalAddNewEditor.vue";
import ButtonModalAddNewEditor from "@/components/modal/ButtonModalAddNewEditor.vue";
import ModalWithButtons from "@/components/modal/ModalWithButtons.vue";
import ModalButton from "@/components/modal/ModalButton.vue";
import ModalLink from "@/components/modal/ModalLink.vue";
import ModalText from "@/components/modal/ModalText.vue";

const {
    editors,
    citations,
    citationPosition,
    citationColor,
    citationDuplicateColor,
    wasCitationDeleted,
    resetDeleteCitation,
    deletedCitationNodes,
    initEditors,
    initCitations,
    addEditor,
    addEditorAtPosition,
    addPartList,
    addPartListItem,
    partListColSpanWidth,
    partListItemStartEndStyle,
    addAudio,
    addPdf,
    addImage,
    addAuthor,
    addBookEditor,
    deleteEditor,
    deletePartList,
    deletePartListItem,
    deleteAudio,
    deletePdf,
    deleteImage,
    deleteAuthor,
    deleteBookEditor,
    moveUpEditor,
    moveDownEditor,
    moveUpChildEditor,
    moveDownChildEditor,
    moveUpListItemEditor,
    moveDownListItemEditor,
    moveUpAuthor,
    moveDownAuthor,
    moveUpBookEditor,
    moveDownBookEditor,
    addCitation,
    deleteCitation,
    increaseEditedEditorsCount,
    requestEditorsToEditCitationNodes,
    checkIfAllCitationNodesWereEdited,
    resetResetDeleteCitation,
    setAuthor,
    setBookEditor,
    setAudio,
    setPdf,
    setImage,
    toggleIsSubmittedForPublication,
    toggleIsToBePublished,
    toggleIsEarlyAccess,
    toggleIsMasters,
    toggleIsPhd,
    toggleIsThesis,
    toggleIsDissertation,
    toggleIsUnpublished,
    toggleIsPrivateCommunication,
    resetAuthor,
    resetBookEditor,
    resetAudio,
    resetPdf,
    resetImage,
    showCitation,
    hideCitations,
    setDeletedCitationNodes,
    setSourceFull,
    resetSourceFull,
    setImageForPreview,
} = useEditors(toRef(() => props.showDifferentCitationColors));
const {
    bookSourceTypeId,
    conferencePresentationSourceTypeId,
    conferenceProceedingsSourceTypeId,
    courseSourceTypeId,
    datasetSourceTypeId,
    govtDocSourceTypeId,
    handbookSourceTypeId,
    lectureSourceTypeId,
    legalSourceTypeId,
    newsSourceTypeId,
    onlineVideoSourceTypeId,
    patentSourceTypeId,
    periodicalSourceTypeId,
    reportSourceTypeId,
    softwareSourceTypeId,
    standardSourceTypeId,
    thesisSourceTypeId,
    unpublishedSourceTypeId,
    websiteSourceTypeId,
    setSourceType,
} = useSourceTypes();
const { setConference, resetConference } = useConferences();
const { setJournal, resetJournal } = useJournals();
const { setPublisher, resetPublisher } = usePublishers();
const { setLocation, resetLocation, setState, setCountry } = useLocations();
const { sourceToString } = useSources();
const { showingModal, showingModal2, showingModal3, showingModal4, showModal, showModal2, showModal3, showModal4, hideModal, hideModal2, hideModal3, hideModal4 } = useModals();
const { tags, addTag, removeTag, initTags } = useTags();

const props = defineProps({
    page: {
        type: Object,
        required: true,
    },
    source_types: {
        type: Object,
        required: true,
    },
    showDifferentCitationColors: {
        type: Boolean,
        required: true,
    },
    allowedAudioMimeTypes: {
        type: String,
        required: true,
    },
    allowedPdfMimeTypes: {
        type: String,
        required: true,
    },
    allowedImageMimeTypes: {
        type: String,
        required: true,
    },
});
onBeforeMount(() => {
    initEditors(props.page.data.parts);
    initCitations(props.page.data.citations);
    initTags(props.page.data.tags);
});
const form = useForm({
    name: props.page.data.name,
    seo: props.page.data.seo,
    tag: "",
    editors: null,
    citations: null,
    tags: null,
});
const submit = async () => {
    form.transform((data) => ({
        ...data,
        editors: editors.value,
        citations: citations.value,
        tags: tags.value,
    })).post(
        route("pages.update", {
            _method: "PATCH",
            page: props.page.data,
        }),
    );
};
const showOneCitation = (citationPosition) => {
    showCitation(citationPosition);
    showModal();
};
const hideAllCitations = () => {
    hideCitations();
    hideModal();
};
const citationPartType = ref("");
const showCitationTooltip = (type) => {
    citationPartType.value = type;
    showModal2();
};
const hideCitationTooltip = () => {
    citationPartType.value = "";
    hideModal2();
};
const currentEditorPosition = ref(0);
const setCurrentEditorPosition = (position) => {
    currentEditorPosition.value = position;
};
const resetCurrentEditorPosition = () => {
    currentEditorPosition.value = 0;
}
const showAddEditorModal = (editorPosition) => {
    setCurrentEditorPosition(editorPosition);
    showModal4();
};
const hideAddEditorModal = () => {
    resetCurrentEditorPosition();
    hideModal4();
};
const addNewEditor = (editorType, currentEditorPosition) => {
    addEditorAtPosition(editorType, currentEditorPosition);
    resetCurrentEditorPosition();
    hideModal4();
};
const navigateAwayHref = ref("");
const navigateAwayName = ref("");
const showNavigateAwayModal = (href, name) => {
    navigateAwayHref.value = href;
    navigateAwayName.value = name;
    showModal3();
};
const hideNavigateAwayModal = () => {
    navigateAwayHref.value = "";
    navigateAwayName.value = "";
    hideModal3();
};
const addExistingTag = (event) => {
    addTag(event.id, event.name);
    form.reset("tag");
};
const addNewTag = (name) => {
    addTag(null, name);
    form.reset("tag");
};
const showingPreview = ref(false);
const togglePreview = () => {
    showingPreview.value = !showingPreview.value;
};
</script>

<style>
.citation-color {
    color: v-bind("citationColor");
}
.citation-duplicate-color {
    color: v-bind("citationDuplicateColor");
}
</style>

<template>
    <Head>
        <title>Pages Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            <span v-show="!showingPreview">Edit Page - {{ page.data.name }}</span>
            <span v-show="showingPreview">Preview</span>
        </PageHeader>

        <form
            v-show="!showingPreview"
            @submit.prevent="submit"
            id="form"
        >
            <div class="grid grid-cols-12 gap-2">
                <div class="col-span-12">
                    <TableLabel
                        name="Page Title"
                        id="page-name"
                    />
                </div>
                <div class="col-span-12">
                    <FormInput
                        v-model="form.name"
                        id="page-name"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-12">
                    <TableError :error="form.errors.name" />
                </div>
                <div class="col-span-12">
                    <TableLabel
                        name="SEO"
                        id="page-seo"
                    />
                </div>
                <div class="col-span-12">
                    <FormInput
                        v-model="form.seo"
                        id="page-seo"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-12">
                    <TableError :error="form.errors.seo" />
                </div>
                <div class="col-span-12">
                    <TableLabel
                        name="Tags"
                        id="page-tags"
                    />
                </div>
                <div class="col-span-4">
                    <InputSearch
                        v-model="form.tag"
                        @set-tag="addExistingTag($event)"
                        type="tags"
                        :disabled="form.processing"
                        id="page-tags"
                    />
                </div>
                <div class="col-span-1">
                    <FormButton
                        @click="addNewTag(form.tag)"
                        title="Add Tag"
                        type="button"
                    >
                        <PlusMark class="size-4" />
                        <span>Add Tag</span>
                    </FormButton>
                </div>
                <div class="col-span-7 flex items-center gap-2">
                    <template
                        v-for="tag in tags"
                        :key="tag.key"
                    >
                        <FormButton
                            @click="removeTag(tag.position)"
                            :title="`Remove '${tag.name}' Tag`"
                            type="button"
                        >
                            <span>{{ tag.name }}</span>
                            <XMark class="size-4" />
                        </FormButton>
                    </template>
                </div>

                <template
                    v-for="editor in editors"
                    :key="editor.key"
                >
                    <!--                    DEFAULT-->
                    <template v-if="editor.type === 'default'">
                        <div class="col-span-12 flex items-center justify-end">
                            <FormButtonAccent
                                @click="showAddEditorModal(editor.position)"
                                class="px-2"
                            >
                                <PlusMark class="size-4" />
                                <span>Editor</span>
                            </FormButtonAccent>
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} up`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} down`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>
                        <div class="col-span-12">
                            <Editor
                                v-model="editors[editor.position].text"
                                :citation-position="citationPosition"
                                :deleted-citation-nodes="deletedCitationNodes"
                                :was-citation-deleted="wasCitationDeleted"
                                :reset-delete-citation="resetDeleteCitation"
                                @add-citation="addCitation"
                                @delete-citation="deleteCitation"
                                @set-deleted-citation-nodes="setDeletedCitationNodes"
                                @increase-edited-editors-count="increaseEditedEditorsCount"
                                @request-editors-to-edit-citation-nodes="requestEditorsToEditCitationNodes"
                                @check-if-all-citation-nodes-were-edited="checkIfAllCitationNodesWereEdited"
                                @reset-reset-delete-citation="resetResetDeleteCitation"
                            />
                        </div>
                    </template>
                    <!--                    LIST-->
                    <template v-if="editor.type === 'list'">
                        <div class="col-span-6">
                            <FormButton
                                @click="addPartList(editor.position)"
                                :title="`Add List to ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                type="button"
                            >
                                <PlusMark class="size-4" />
                                <span>List</span>
                            </FormButton>
                        </div>
                        <div class="col-span-6 flex items-center justify-end">
                            <FormButtonAccent
                                @click="showAddEditorModal(editor.position)"
                                class="px-2"
                            >
                                <PlusMark class="size-4" />
                                <span>Editor</span>
                            </FormButtonAccent>
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} up`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} down`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>

                        <template
                            v-for="partList in editor.partLists"
                            :key="partList.key"
                        >
                            <div
                                class="flex items-center justify-between gap-1"
                                :class="partListColSpanWidth(editor.partLists.length)"
                            >
                                <FormButton
                                    @click="addPartListItem(editor.position, partList.position)"
                                    :title="`Add Item to Editor ${editor.position + 1} List ${partList.position + 1}`"
                                    :disabled="form.processing"
                                    type="button"
                                >
                                    <PlusMark class="size-4" />
                                    <span>Item</span>
                                </FormButton>

                                <div class="flex items-center gap-1">
                                    <FormButtonControl
                                        @click="moveUpChildEditor(editor.position, partList.position)"
                                        :title="`Move list ${partList.position + 1} up in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                    >
                                        <LeftMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="moveDownChildEditor(editor.position, partList.position)"
                                        :title="`Move list ${partList.position + 1} down in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                    >
                                        <RightMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="deletePartList(editor.position, partList.position)"
                                        :title="`Delete list ${partList.position + 1} in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                    >
                                        <XMark class="size-4" />
                                    </FormButtonControl>
                                </div>
                            </div>
                        </template>

                        <div class="col-span-12 grid grid-cols-12">
                            <template
                                v-for="partList in editor.partLists"
                                :key="partList.key"
                            >
                                <template
                                    v-for="partListItem in partList.partListItems"
                                    :key="partListItem.key"
                                >
                                    <div :style="partListItemStartEndStyle(partList.position, partListItem.position, editor.partLists.length)">
                                        <!-- controls for list items-->
                                        <Editor
                                            v-model="editor.partLists[partList.position].partListItems[partListItem.position].text"
                                            type="listItem"
                                            :list-id="partList.id"
                                            :citation-position="citationPosition"
                                            :deleted-citation-nodes="deletedCitationNodes"
                                            :was-citation-deleted="wasCitationDeleted"
                                            :reset-delete-citation="resetDeleteCitation"
                                            @add-citation="addCitation"
                                            @delete-citation="deleteCitation"
                                            @set-deleted-citation-nodes="setDeletedCitationNodes"
                                            @increase-edited-editors-count="increaseEditedEditorsCount"
                                            @request-editors-to-edit-citation-nodes="requestEditorsToEditCitationNodes"
                                            @check-if-all-citation-nodes-were-edited="checkIfAllCitationNodesWereEdited"
                                            @reset-reset-delete-citation="resetResetDeleteCitation"
                                        >
                                            <FormButtonControl
                                                @click="moveUpListItemEditor(editor.position, partList.position, partListItem.position)"
                                                :title="`Move ${editor.type} editor ${editor.position + 1} list ${partList.position + 1} item ${partListItem.position + 1} up`"
                                                :disabled="form.processing"
                                            >
                                                <UpMark class="size-3" />
                                            </FormButtonControl>
                                            <FormButtonControl
                                                @click="moveDownListItemEditor(editor.position, partList.position, partListItem.position)"
                                                :title="`Move ${editor.type} editor ${editor.position + 1} list ${partList.position + 1} item ${partListItem.position + 1} down`"
                                                :disabled="form.processing"
                                            >
                                                <DownMark class="size-3" />
                                            </FormButtonControl>
                                            <FormButtonControl
                                                @click="deletePartListItem(editor.position, partList.position, partListItem.position)"
                                                :title="`Delete ${editor.type} editor ${editor.position + 1} list ${partList.position + 1} item ${partListItem.position + 1}`"
                                                :disabled="form.processing"
                                            >
                                                <XMark class="size-3" />
                                            </FormButtonControl>
                                        </Editor>
                                    </div>
                                </template>
                            </template>
                        </div>
                    </template>
                    <!--                    AUDIO-->
                    <template v-if="editor.type === 'audio'">
                        <div class="col-span-6">
                            <FormButton
                                @click="addAudio(editor.position)"
                                :title="`Add Audio File to ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                type="button"
                            >
                                <PlusMark class="size-4" />
                                <span>Audio</span>
                            </FormButton>
                        </div>
                        <div class="col-span-6 flex items-center justify-end">
                            <FormButtonAccent
                                @click="showAddEditorModal(editor.position)"
                                class="px-2"
                            >
                                <PlusMark class="size-4" />
                                <span>Editor</span>
                            </FormButtonAccent>
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} up`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} down`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>

                        <template
                            v-for="audio in editors[editor.position].audios"
                            :key="audio.key"
                        >
                            <div class="col-span-6 flex items-center gap-x-4">
                                <TableLabel
                                    name="Audio File Title"
                                    :id="`editor-audio-${audio.key}`"
                                />
                                <ButtonClear
                                    @click="resetAudio(editor.position, audio.position)"
                                    :title="`Clear all Audio ${audio.position + 1} fields for Editor ${editor.position + 1}`"
                                    :disabled="form.processing"
                                />
                            </div>
                            <div class="col-span-3">
                                <div class="flex items-center justify-end">
                                    <FormButtonControl
                                        @click="moveUpChildEditor(editor.position, audio.position)"
                                        :title="`Move audio ${audio.position + 1} up in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                    >
                                        <UpMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="moveDownChildEditor(editor.position, audio.position)"
                                        :title="`Move audio ${audio.position + 1} down in ${editor.type} editor ${editor.position + 1}`"
                                        type="button"
                                        :disabled="form.processing"
                                        class="ml-2"
                                    >
                                        <DownMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="deleteAudio(editor.position, audio.position)"
                                        :title="`Delete audio ${audio.position + 1} in ${editor.type} editor ${editor.position + 1}`"
                                        type="button"
                                        :disabled="form.processing"
                                        class="ml-6"
                                    >
                                        <XMark class="size-4" />
                                    </FormButtonControl>
                                </div>
                            </div>
                            <div class="col-span-6">
                                <InputSearch
                                    v-model="editors[editor.position].audios[audio.position].name"
                                    @set-audio="setAudio"
                                    type="audios"
                                    :editor-position="editor.position"
                                    :audio-position="audio.position"
                                    :disabled="audio.id || form.processing"
                                    :id="`editor-audio-${audio.key}`"
                                />
                            </div>
                            <div class="col-span-3">
                                <FormInputFile
                                    v-if="!editors[editor.position].audios[audio.position].id"
                                    @input="editors[editor.position].audios[audio.position].file = $event.target.files[0]"
                                    :accept="allowedAudioMimeTypes"
                                    :required="!editors[editor.position].audios[audio.position].id"
                                    :disabled="form.processing"
                                />
                            </div>
                            <div class="col-span-12">
                                <TableError :error="form.errors[`editors.${editor.position}.audios`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.audios.${audio.position}.id`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.audios.${audio.position}.name`]" />
                            </div>
                        </template>
                    </template>

                    <template v-if="editor.type === 'pdf'">
                        <div class="col-span-6">
                            <FormButton
                                @click="addPdf(editor.position)"
                                :title="`Add PDF File to ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                type="button"
                            >
                                <PlusMark class="size-4" />
                                <span>PDF</span>
                            </FormButton>
                        </div>
                        <div class="col-span-6 flex items-center justify-end">
                            <FormButtonAccent
                                @click="showAddEditorModal(editor.position)"
                                class="px-2"
                            >
                                <PlusMark class="size-4" />
                                <span>Editor</span>
                            </FormButtonAccent>
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} up`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} down`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>

                        <template
                            v-for="pdf in editors[editor.position].pdfs"
                            :key="pdf.key"
                        >
                            <div class="col-span-6 flex items-center gap-x-4">
                                <TableLabel
                                    name="PDF File Title"
                                    :id="`editor-pdf-${pdf.key}`"
                                />
                                <ButtonClear
                                    @click="resetPdf(editor.position, pdf.position)"
                                    :title="`Clear all PDF ${pdf.position + 1} fields for Editor ${editor.position + 1}`"
                                    :disabled="form.processing"
                                />
                            </div>
                            <div class="col-span-3">
                                <div class="flex items-center justify-end">
                                    <FormButtonControl
                                        @click="moveUpChildEditor(editor.position, pdf.position)"
                                        :title="`Move PDF ${pdf.position + 1} up in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                    >
                                        <UpMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="moveDownChildEditor(editor.position, pdf.position)"
                                        :title="`Move PDF ${pdf.position + 1} down in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                        class="ml-2"
                                    >
                                        <DownMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="deletePdf(editor.position, pdf.position)"
                                        :title="`Delete PDF ${pdf.position + 1} in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                        class="ml-6"
                                    >
                                        <XMark class="size-4" />
                                    </FormButtonControl>
                                </div>
                            </div>
                            <div class="col-span-6">
                                <InputSearch
                                    v-model="editors[editor.position].pdfs[pdf.position].name"
                                    @set-pdf="setPdf"
                                    type="pdfs"
                                    :editor-position="editor.position"
                                    :pdf-position="pdf.position"
                                    :disabled="pdf.id || form.processing"
                                    :id="`editor-pdf-${pdf.key}`"
                                />
                            </div>
                            <div class="col-span-3">
                                <FormInputFile
                                    v-if="!editors[editor.position].pdfs[pdf.position].id"
                                    @input="editors[editor.position].pdfs[pdf.position].file = $event.target.files[0]"
                                    :accept="allowedPdfMimeTypes"
                                    :required="!editors[editor.position].pdfs[pdf.position].id"
                                    :disabled="form.processing"
                                />
                            </div>
                            <div class="col-span-12">
                                <TableError :error="form.errors[`editors.${editor.position}.pdfs`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.pdfs.${pdf.position}.id`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.pdfs.${pdf.position}.name`]" />
                            </div>
                        </template>
                    </template>

                    <template v-if="editor.type === 'image'">
                        <div class="col-span-6">
                            <FormButton
                                @click="addImage(editor.position)"
                                :title="`Add Image File to ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                type="button"
                            >
                                <PlusMark class="size-4" />
                                <span>Image</span>
                            </FormButton>
                        </div>
                        <div class="col-span-6 flex items-center justify-end">
                            <FormButtonAccent
                                @click="showAddEditorModal(editor.position)"
                                class="px-2"
                            >
                                <PlusMark class="size-4" />
                                <span>Editor</span>
                            </FormButtonAccent>
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} up`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} down`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>

                        <template
                            v-for="image in editors[editor.position].images"
                            :key="image.key"
                        >
                            <div class="col-span-6 flex items-center gap-x-4">
                                <TableLabel
                                    name="Image File Title"
                                    :id="`editor-image-${image.key}`"
                                />
                                <ButtonClear
                                    @click="resetImage(editor.position, image.position)"
                                    :title="`Clear all Image ${image.position + 1} fields for Editor ${editor.position + 1}`"
                                    :disabled="form.processing"
                                />
                            </div>
                            <div class="col-span-3">
                                <div class="flex items-center justify-end">
                                    <FormButtonControl
                                        @click="moveUpChildEditor(editor.position, image.position)"
                                        :title="`Move Image ${image.position + 1} up in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                    >
                                        <UpMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="moveDownChildEditor(editor.position, image.position)"
                                        :title="`Move Image ${image.position + 1} down in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                        class="ml-2"
                                    >
                                        <DownMark class="size-4" />
                                    </FormButtonControl>
                                    <FormButtonControl
                                        @click="deleteImage(editor.position, image.position)"
                                        :title="`Delete Image ${image.position + 1} in ${editor.type} editor ${editor.position + 1}`"
                                        :disabled="form.processing"
                                        class="ml-6"
                                    >
                                        <XMark class="size-4" />
                                    </FormButtonControl>
                                </div>
                            </div>
                            <div class="col-span-6">
                                <InputSearch
                                    v-model="editors[editor.position].images[image.position].name"
                                    @set-image="setImage"
                                    type="images"
                                    :editor-position="editor.position"
                                    :image-position="image.position"
                                    :disabled="image.id || form.processing"
                                    :id="`editor-image-${image.key}`"
                                />
                            </div>
                            <div class="col-span-3">
                                <FormInputFile
                                    v-if="!editors[editor.position].images[image.position].id"
                                    @input="setImageForPreview(editors[editor.position].images[image.position], $event.target.files[0])"
                                    :accept="allowedImageMimeTypes"
                                    :required="!editors[editor.position].images[image.position].id"
                                    :disabled="image.id || form.processing"
                                />
                            </div>
                            <div class="col-span-12">
                                <TableError :error="form.errors[`editors.${editor.position}.images`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.id`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.name`]" />
                            </div>
                            <div class="col-span-9">
                                <FormInput
                                    v-model="editors[editor.position].images[image.position].alt"
                                    :id="`editor-image-alt-${image.key}`"
                                    placeholder="Description of the image . . ."
                                    :disabled="image.id || form.processing"
                                />
                            </div>
                            <div class="col-span-3"></div>
                            <div class="col-span-9">
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.alt`]" />
                            </div>
                            <div class="col-span-3"></div>
<!--                            <div class="col-span-9">-->
<!--                                <TableLabel-->
<!--                                    name="Image Legend"-->
<!--                                    :id="`editor-image-legend-${image.key}`"-->
<!--                                />-->
<!--                            </div>-->
<!--                            <div class="col-span-3"></div>-->
<!--                            <div class="col-span-9">-->
<!--                                <Editor-->
<!--                                    v-model="editors[editor.position].images[image.position].legend"-->
<!--                                    type="legend"-->
<!--                                    :citation-position="citationPosition"-->
<!--                                    :deleted-citation-nodes="deletedCitationNodes"-->
<!--                                    :was-citation-deleted="wasCitationDeleted"-->
<!--                                    :reset-delete-citation="resetDeleteCitation"-->
<!--                                    @add-citation="addCitation"-->
<!--                                    @delete-citation="deleteCitation"-->
<!--                                    @set-deleted-citation-nodes="setDeletedCitationNodes"-->
<!--                                    @increase-edited-editors-count="increaseEditedEditorsCount"-->
<!--                                    @request-editors-to-edit-citation-nodes="requestEditorsToEditCitationNodes"-->
<!--                                    @check-if-all-citation-nodes-were-edited="checkIfAllCitationNodesWereEdited"-->
<!--                                    @reset-reset-delete-citation="resetResetDeleteCitation"-->
<!--                                />-->
<!--                            </div>-->
<!--                            <div class="col-span-3"></div>-->
                        </template>
                    </template>
                    <template v-if="editor.type === 'figure'">
                        <div class="col-span-6"></div>
                        <div class="col-span-6 flex items-center justify-end">
                            <FormButtonAccent
                                @click="showAddEditorModal(editor.position)"
                                class="px-2"
                            >
                                <PlusMark class="size-4" />
                                <span>Editor</span>
                            </FormButtonAccent>
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} up`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move ${editor.type} editor ${editor.position + 1} down`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete ${editor.type} editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>

                        <template
                            v-for="image in editors[editor.position].images"
                            :key="image.key"
                        >
                            <div class="col-span-6 flex items-center gap-x-4">
                                <TableLabel
                                    name="Image File Title"
                                    :id="`editor-image-${image.key}`"
                                />
                                <ButtonClear
                                    @click="resetImage(editor.position, image.position)"
                                    :title="`Clear all Image ${image.position + 1} fields for Editor ${editor.position + 1}`"
                                    :disabled="form.processing"
                                />
                            </div>
                            <div class="col-span-3"></div>
                            <div class="col-span-6">
                                <InputSearch
                                    v-model="editors[editor.position].images[image.position].name"
                                    @set-image="setImage"
                                    type="images"
                                    :editor-position="editor.position"
                                    :image-position="image.position"
                                    :disabled="image.id || form.processing"
                                    :id="`editor-image-${image.key}`"
                                />
                            </div>
                            <div class="col-span-3">
                                <FormInputFile
                                    v-if="!editors[editor.position].images[image.position].id"
                                    @input="setImageForPreview(editors[editor.position].images[image.position], $event.target.files[0])"
                                    :accept="allowedImageMimeTypes"
                                    :required="!editors[editor.position].images[image.position].id"
                                    :disabled="image.id || form.processing"
                                />
                            </div>
                            <div class="col-span-6">
                                <TableError :error="form.errors[`editors.${editor.position}.images`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.id`]" />
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.name`]" />
                            </div>
                            <div class="col-span-3">
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.file`]" />
                            </div>
                            <div class="col-span-9">
                                <FormInput
                                    v-model="editors[editor.position].images[image.position].alt"
                                    :id="`editor-image-alt-${image.key}`"
                                    placeholder="Description of the image . . ."
                                    :disabled="image.id || form.processing"
                                />
                            </div>
                            <div class="col-span-3"></div>
                            <div class="col-span-9">
                                <TableError :error="form.errors[`editors.${editor.position}.images.${image.position}.alt`]" />
                            </div>
                            <div class="col-span-3"></div>
                            <div class="col-span-9">
                                <TableLabel
                                    name="Image Legend"
                                    :id="`editor-image-legend-${image.key}`"
                                />
                            </div>
                            <div class="col-span-3"></div>
                            <div class="col-span-9">
                                <Editor
                                    v-model="editors[editor.position].images[image.position].legend"
                                    type="legend"
                                    :citation-position="citationPosition"
                                    :deleted-citation-nodes="deletedCitationNodes"
                                    :was-citation-deleted="wasCitationDeleted"
                                    :reset-delete-citation="resetDeleteCitation"
                                    @add-citation="addCitation"
                                    @delete-citation="deleteCitation"
                                    @set-deleted-citation-nodes="setDeletedCitationNodes"
                                    @increase-edited-editors-count="increaseEditedEditorsCount"
                                    @request-editors-to-edit-citation-nodes="requestEditorsToEditCitationNodes"
                                    @check-if-all-citation-nodes-were-edited="checkIfAllCitationNodesWereEdited"
                                    @reset-reset-delete-citation="resetResetDeleteCitation"
                                />
                            </div>
                            <div class="col-span-3"></div>
                        </template>
                    </template>
                </template>
            </div>
        </form>
        <PagePreview
            v-show="showingPreview"
            :name="form.name"
            :editors="editors"
            :citations="citations"
            :tags="tags"
        />

        <!--Modal-->
        <Modal
            v-show="showingModal2"
            @cancel="hideCitationTooltip"
            :level="2"
        >
            <ModalCitationTooltip :type="citationPartType" />
        </Modal>
        <Modal
            v-show="showingModal3"
            @cancel="hideNavigateAwayModal"
            :level="2"
        >
            <ModalWithButtons>
                <ModalText>You will lose all unsaved progress.  Are you sure you want to navigate away to</ModalText>
                <ModalText class="tracking-widest font-semibold">{{ `Edit "${navigateAwayName}"` }}</ModalText>
                <template #buttons>
                    <ModalButton
                        @click="hideNavigateAwayModal"
                        status="cancel"
                    >
                        Cancel
                    </ModalButton>
                    <ModalLink :href="navigateAwayHref">Confirm</ModalLink>
                </template>
            </ModalWithButtons>
        </Modal>
        <Modal
            v-show="showingModal4"
            @cancel="hideAddEditorModal"
            :level="2"
        >
            <ModalAddNewEditor>
                <ButtonModalAddNewEditor
                    @click="addNewEditor('default', currentEditorPosition)"
                    title="Add Default editor"
                >
                    <div>Editor</div>
                </ButtonModalAddNewEditor>
                <ButtonModalAddNewEditor
                    @click="addNewEditor('list', currentEditorPosition)"
                    title="Add List editor"
                >
                    <div>List</div>
                </ButtonModalAddNewEditor>
                <ButtonModalAddNewEditor
                    @click="addNewEditor('audio', currentEditorPosition)"
                    title="Add Audio group editor"
                >
                    <div>Audio</div>
                    <div>Group</div>
                </ButtonModalAddNewEditor>
                <ButtonModalAddNewEditor
                    @click="addNewEditor('pdf', currentEditorPosition)"
                    title="Add PDF group editor"
                >
                    <div>PDF</div>
                    <div>Group</div>
                </ButtonModalAddNewEditor>
                <ButtonModalAddNewEditor
                    @click="addNewEditor('image', currentEditorPosition)"
                    title="Add Image group editor"
                >
                    <div>Image</div>
                    <div>Group</div>
                </ButtonModalAddNewEditor>
                <ButtonModalAddNewEditor
                    @click="addNewEditor('figure', currentEditorPosition)"
                    title="Add Figure editor"
                >
                    <div>Figure</div>
                </ButtonModalAddNewEditor>
            </ModalAddNewEditor>
        </Modal>
        <!--Citation Form Modal-->
        <template
            v-for="citation in citations"
            :key="citation.key"
        >
            <Modal
                v-show="citation.showing"
                @cancel="hideAllCitations"
            >
                <div class="grid grid-cols-12 items-end content-start gap-2 p-4 m-auto h-3/4 w-full overflow-y-auto md:w-11/12 lg:w-10/12 xl:w-9/12 bg-brand-modal rounded-md">
                    <div class="col-span-12 text-lg font-bold tracking-widest">[{{ citation.position + 1 }}]</div>
                    <!-- row -->
                    <div class="col-span-3">
                        <TableLabel
                            name="Source Type"
                            :id="`citation-source-type-${citation.key}`"
                        />
                    </div>
                    <div class="col-span-9 flex items-center gap-x-4">
                        <TableLabel
                            name="Source Title"
                            :id="`citation-source-title-${citation.key}`"
                        />
                        <ButtonClear
                            @click="resetSourceFull(citation)"
                            :title="`Clear all Source fields for Citation ${citation.position + 1}`"
                            :disabled="form.processing"
                        />
                        <ModalButtonEdit
                            v-if="citation.source_id"
                            @click="showNavigateAwayModal(route('sources.edit', citation.source_id), sourceToString(citation.source_title, citation.source_series, citation.source_volume, citation.source_edition))"
                            :title="`Go to edit Source '${sourceToString(citation.source_title, citation.source_series, citation.source_volume, citation.source_edition)}'`"
                        >
                            edit
                        </ModalButtonEdit>
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceTitle')" />
                    </div>
                    <div class="col-span-3">
                        <FormDropdown
                            :data="source_types.data"
                            @set-source-type="setSourceType($event, citation)"
                            type="source_types"
                            :label="citation.source_type"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-source-type-${citation.key}`"
                        />
                    </div>
                    <div class="col-span-9">
                        <InputSearch
                            v-model="citation.source_title"
                            @set-source="setSourceFull($event, citation)"
                            type="sources"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-source-title-${citation.key}`"
                        />
                    </div>
                    <div class="col-span-3">
                        <TableError :error="form.errors[`citations.${citation.position}.source_type`]" />
                    </div>
                    <div class="col-span-9">
                        <TableError :error="form.errors[`citations.${citation.position}.source_title`]" />
                    </div>
                    <!-- row -->
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Volume"
                            :id="`citation-${citation.position + 1}-volume`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceVolume')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Edition"
                            :id="`citation-${citation.position + 1}-edition`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceEdition')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    ></div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Volume Title"
                            :id="`citation-${citation.position + 1}-volume_title`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceVolumeTitle')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.source_volume"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-volume`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.source_edition"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-edition`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    ></div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    >
                        <FormInput
                            v-model="citation.source_volume_title"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-volume_title`"
                        />
                    </div>
                    <!-- row -->
                    <div
                        v-show="
                            [bookSourceTypeId, datasetSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)
                        "
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="DOI"
                            :id="`citation-${citation.position + 1}-doi`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceDOI')" />
                    </div>
                    <div
                        v-show="
                            [bookSourceTypeId, datasetSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)
                        "
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Series"
                            :id="`citation-${citation.position + 1}-series`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceSeries')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Series Title"
                            :id="`citation-${citation.position + 1}-series_title`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceSeriesTitle')" />
                    </div>
                    <div
                        v-show="[datasetSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    ></div>
                    <div
                        v-show="
                            [bookSourceTypeId, datasetSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.source_doi"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-doi`"
                        />
                    </div>
                    <div
                        v-show="
                            [bookSourceTypeId, datasetSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)
                        "
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.source_series"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-series`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    >
                        <FormInput
                            v-model="citation.source_series_title"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-series_title`"
                        />
                    </div>
                    <div
                        v-show="[datasetSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    ></div>
                    <!-- row -->
                    <div
                        v-show="[periodicalSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="J.Volume"
                            :id="`citation-${citation.position + 1}-journal_volume`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('journalVolume')" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Issue No."
                            :id="`citation-${citation.position + 1}-journal_issue_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('journalIssueNumber')" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    ></div>
                    <div
                        v-show="[govtDocSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="[periodicalSourceTypeId, govtDocSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Journal Title"
                            :id="`citation-${citation.position + 1}-journal_title`"
                        />
                        <ButtonClear
                            @click="resetJournal(citation)"
                            :title="`Clear all Journal fields for Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('journalTitle')" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.journal_volume"
                            name="J. Volume"
                            :disabled="citation.source_id || citation.journal_id || form.processing"
                            :id="`citation-${citation.position + 1}-journal_volume`"
                        />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.journal_issue_number"
                            name="Issue No."
                            :disabled="citation.source_id || citation.journal_id || form.processing"
                            :id="`citation-${citation.position + 1}-journal_issue_number`"
                        />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    ></div>
                    <div
                        v-show="[govtDocSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="[periodicalSourceTypeId, govtDocSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    >
                        <InputSearch
                            v-model="citation.journal_title"
                            @set-journal="setJournal($event, citation)"
                            type="journals"
                            :disabled="citation.source_id || citation.journal_id || form.processing"
                            :id="`citation-${citation.position + 1}-journal_title`"
                        />
                    </div>
                    <!-- row -->
                    <!-- periodical -->
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="DOI"
                            :id="`citation-${citation.position + 1}-doi`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceDOI')" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsSubmittedForPublication(citation.position)"
                            :showing="citation.status_is_submitted_for_publication"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Submitted for Publication</span>
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_doi"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-doi`"
                        />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsToBePublished(citation.position)"
                            :showing="citation.status_is_to_be_published"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>To be Published</span>
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsEarlyAccess(citation.position)"
                            :showing="citation.status_is_early_access"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Early Access</span>
                    </div>
                    <!-- end periodical -->
                    <!-- row -->
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, reportSourceTypeId, websiteSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-12 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Chapter Title"
                            :id="`citation-${citation.position + 1}-chapter-title`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationChapterTitle')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, reportSourceTypeId, websiteSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-12"
                    >
                        <FormInput
                            v-model="citation.citation_chapter_title"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-chapter-title`"
                        />
                    </div>
                    <!-- row -->
                    <!-- report / thesis -->
                    <div
                        v-show="[reportSourceTypeId, thesisSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Report No."
                            :id="`citation-${citation.position + 1}-report-number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceReportNumber')" />
                    </div>
                    <div
                        v-show="[reportSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    ></div>
                    <div
                        v-show="[thesisSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsMasters(citation.position)"
                            :showing="citation.status_is_masters"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>M.S.</span>
                    </div>
                    <div
                        v-show="[thesisSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsThesis(citation.position)"
                            :showing="citation.status_is_thesis"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Thesis</span>
                    </div>
                    <div
                        v-show="[reportSourceTypeId, thesisSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_report_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-report-number`"
                        />
                    </div>
                    <div
                        v-show="[reportSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    ></div>
                    <div
                        v-show="[thesisSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsPhd(citation.position)"
                            :showing="citation.status_is_phd"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Ph.D.</span>
                    </div>
                    <div
                        v-show="[thesisSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsDissertation(citation.position)"
                            :showing="citation.status_is_dissertation"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Dissertation</span>
                    </div>
                    <!-- end report / thesis -->
                    <!-- row -->
                    <!-- standard -->
                    <div
                        v-show="[standardSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Standard Number"
                            :id="`citation-${citation.position + 1}-standard_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationStandardNumber')" />
                    </div>
                    <div
                        v-show="[standardSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <div
                        v-show="[standardSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5"
                    >
                        <FormInput
                            v-model="citation.citation_standard_number"
                            name="Standard Number"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-standard_number`"
                        />
                    </div>
                    <div
                        v-show="[standardSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <!-- end standard -->
                    <!-- row -->
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Opener"
                            :id="`citation-${citation.position + 1}-opener`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationOpener')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Chapter"
                            :id="`citation-${citation.position + 1}-citation-chapter`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationChapter')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Section"
                            :id="`citation-${citation.position + 1}-citation-section`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationSection')" />
                    </div>
                    <div
                        v-show="
                            [bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)
                        "
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Pages"
                            :id="`citation-${citation.position + 1}-citation-pages`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationPp')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Closer"
                            :id="`citation-${citation.position + 1}-closer`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationCloser')" />
                    </div>
                    <div
                        v-show="[handbookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-10"
                    ></div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.citation_opener"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-opener`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.citation_chapter"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-citation-chapter`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.citation_section"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-citation-section`"
                        />
                    </div>
                    <div
                        v-show="
                            [bookSourceTypeId, handbookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.citation_pp"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-citation-pages`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId, legalSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.citation_closer"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-closer`"
                        />
                    </div>
                    <div
                        v-show="[handbookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-10"
                    ></div>
                    <!-- row -->
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="C.Volume"
                            :id="`citation-${citation.position + 1}-conference_volume`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('conferenceVolume')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Issue No."
                            :id="`citation-${citation.position + 1}-conference_issue_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('conferenceIssueNumber')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Conference Name"
                            :id="`citation-${citation.position + 1}-conference_name`"
                        />
                        <ButtonClear
                            @click="resetConference(citation)"
                            :title="`Clear all Conference fields for Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('conference')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Conference Date"
                            :id="`citation-${citation.position + 1}-conference_date`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('conferenceDate')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.conference_volume"
                            name="C. Volume"
                            :disabled="citation.source_id || citation.conference_id || form.processing"
                            :id="`citation-${citation.position + 1}-conference_volume`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    >
                        <FormInput
                            v-model="citation.conference_issue_number"
                            name="Issue No."
                            :disabled="citation.source_id || citation.conference_id || form.processing"
                            :id="`citation-${citation.position + 1}-conference_issue_number`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-1"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    >
                        <InputSearch
                            v-model="citation.conference"
                            @set-conference="setConference($event, citation)"
                            type="conferences"
                            :disabled="citation.source_id || citation.conference_id || form.processing"
                            :id="`citation-${citation.position + 1}-conference_name`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.conference_date"
                            name="Conference Date"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-conference_date`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.conference`]" />
                    </div>
                    <!-- row -->
                    <!-- conference -->
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="DOI"
                            :id="`citation-${citation.position + 1}-doi`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceDOI')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Paper Number"
                            :id="`citation-${citation.position + 1}-paper_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourcePaperNumber')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-4"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Pages"
                            :id="`citation-${citation.position + 1}-citation-pages`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('citationPp')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_doi"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-doi`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_paper_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-paper_number`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-4"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.citation_pp"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-citation-pages`"
                        />
                    </div>
                    <!-- end conference -->
                    <!-- row -->
                    <!-- unpublished -->
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Paper Number"
                            :id="`citation-${citation.position + 1}-paper_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourcePaperNumber')" />
                    </div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsUnpublished(citation.position)"
                            :showing="citation.status_is_unpublished"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Unpublished</span>
                    </div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_paper_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-paper_number`"
                        />
                    </div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9 flex items-center gap-x-4"
                    >
                        <ButtonToggleCheckmark
                            @click="toggleIsPrivateCommunication(citation.position)"
                            :showing="citation.status_is_private_communication"
                            :disabled="citation.source_id || form.processing"
                        />
                        <span>Private Communication</span>
                    </div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Arxiv Number"
                            :id="`citation-${citation.position + 1}-arxiv_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceArxivNumber')" />
                    </div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    ></div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_arxiv_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-arxiv_number`"
                        />
                    </div>
                    <div
                        v-show="[unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-9"
                    ></div>
                    <!-- end unpublished -->
                    <!-- row -->
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Publisher"
                            :id="`citation-publisher-${citation.key}`"
                        />
                        <ButtonClear
                            @click="resetPublisher(citation)"
                            :title="`Clear all Publisher fields for Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Publ. Date"
                            :id="`citation-${citation.position + 1}-published_date`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('publishedDate')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Translator"
                            :id="`citation-${citation.position + 1}-source-translator`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceTranslator')" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Language (untranslated)"
                            :id="`citation-${citation.position + 1}-source-language`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceLanguage')" />
                    </div>
                    <div
                        v-show="
                            [
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    ></div>
                    <div
                        v-show="
                            [onlineVideoSourceTypeId, reportSourceTypeId, govtDocSourceTypeId, unpublishedSourceTypeId].includes(
                                citation.source_type_id,
                            )
                        "
                        class="col-span-10"
                    ></div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <InputSearch
                            v-model="citation.publisher"
                            @set-publisher="setPublisher($event, citation)"
                            type="publishers"
                            :disabled="citation.source_id || citation.publisher_id || form.processing"
                            :id="`citation-publisher-${citation.key}`"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.published_date"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-published_date`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_translator"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-source-translator`"
                        />
                    </div>
                    <div
                        v-show="[bookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.source_language"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-source-language`"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    ></div>
                    <div
                        v-show="[onlineVideoSourceTypeId, govtDocSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-10"
                    ></div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.publisher`]" />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    ></div>
                    <div
                        v-show="[bookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.source_translator`]" />
                    </div>
                    <div
                        v-show="[bookSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.source_language`]" />
                    </div>
                    <div
                        v-show="
                            [
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    ></div>
                    <div
                        v-show="[onlineVideoSourceTypeId, govtDocSourceTypeId, unpublishedSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-10"
                    ></div>
                    <!-- row -->
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Published City"
                            :id="`citation-location-city-${citation.key}`"
                        />
                        <ButtonClear
                            @click="resetLocation(citation)"
                            :title="`Clear all Location fields for Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <TableLabel
                            name="State"
                            :id="`citation-location-state-${citation.key}`"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <TableLabel
                            name="Country"
                            :id="`citation-location-country-${citation.key}`"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <InputSearch
                            v-model="citation.location_city"
                            @set-location="setLocation($event, citation)"
                            type="locations"
                            :disabled="citation.source_id || citation.location_id || form.processing"
                            :id="`citation-location-city-${citation.key}`"
                            :error="form.errors[`citations.${citation.position}.location_city`]"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <InputSearch
                            v-model="citation.location_state"
                            @set-state="setState($event, citation)"
                            type="states"
                            :disabled="citation.source_id || citation.location_id || citation.location_state_id || form.processing"
                            :id="`citation-location-state-${citation.key}`"
                            :error="form.errors[`citations.${citation.position}.location_state`]"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <InputSearch
                            v-model="citation.location_country"
                            @set-country="setCountry($event, citation)"
                            type="countries"
                            :disabled="citation.source_id || citation.location_id || citation.location_country_id || form.processing"
                            :id="`citation-location-country-${citation.key}`"
                            :error="form.errors[`citations.${citation.position}.location_country`]"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.location_city`]" />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.location_state`]" />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                conferencePresentationSourceTypeId,
                                conferenceProceedingsSourceTypeId,
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                onlineVideoSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-5"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.location_country`]" />
                    </div>
                    <!-- row -->
                    <!-- patent / periodical -->
                    <div
                        v-show="[patentSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Patent Number"
                            :id="`citation-${citation.position + 1}-patent_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourcePatentNumber')" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Article Number"
                            :id="`citation-${citation.position + 1}-article_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceArticleNumber')" />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Publ. Date"
                            :id="`citation-${citation.position + 1}-published_date`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('publishedDate')" />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Translator"
                            :id="`citation-${citation.position + 1}-source-translator`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceTranslator')" />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Language (untranslated)"
                            :id="`citation-${citation.position + 1}-source-language`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceLanguage')" />
                    </div>
                    <div
                        v-show="[patentSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5"
                    >
                        <FormInput
                            v-model="citation.source_patent_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-patent_number`"
                        />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5"
                    >
                        <FormInput
                            v-model="citation.source_article_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-article_number`"
                        />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.published_date"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-published_date`"
                        />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.source_translator"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-source-translator`"
                        />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.source_language"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-source-language`"
                        />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.source_translator`]" />
                    </div>
                    <div
                        v-show="[patentSourceTypeId, periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.source_language`]" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Arxiv Number"
                            :id="`citation-${citation.position + 1}-arxiv_number`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('sourceArxivNumber')" />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5"
                    >
                        <FormInput
                            v-model="citation.source_arxiv_number"
                            :disabled="citation.source_id || form.processing"
                            :id="`citation-${citation.position + 1}-arxiv_number`"
                        />
                    </div>
                    <div
                        v-show="[periodicalSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <!-- end patent / periodical -->
                    <!-- row -->
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                periodicalSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-7 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Accessed URL"
                            :id="`citation-${citation.position + 1}-accessed_url`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('accessedURL')" />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                periodicalSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Accessed Date"
                            :id="`citation-${citation.position + 1}-accessed_date`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('accessedDate')" />
                    </div>
                    <div
                        v-show="
                            [bookSourceTypeId, datasetSourceTypeId, lectureSourceTypeId, periodicalSourceTypeId, softwareSourceTypeId].includes(
                                citation.source_type_id,
                            )
                        "
                        class="col-span-3 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Accessed Medium"
                            :id="`citation-${citation.position + 1}-accessed_medium`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('accessedMedium')" />
                    </div>
                    <div
                        v-show="
                            [
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                legalSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                periodicalSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-7"
                    >
                        <FormInput
                            v-model="citation.accessed_url"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-accessed_url`"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                periodicalSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.accessed_date"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-accessed_date`"
                        />
                    </div>
                    <div
                        v-show="
                            [bookSourceTypeId, datasetSourceTypeId, lectureSourceTypeId, periodicalSourceTypeId, softwareSourceTypeId].includes(
                                citation.source_type_id,
                            )
                        "
                        class="col-span-3"
                    >
                        <FormInput
                            v-model="citation.accessed_medium"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-accessed_medium`"
                        />
                    </div>
                    <div
                        v-show="
                            [
                                courseSourceTypeId,
                                handbookSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                reportSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                periodicalSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-12 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Archived URL"
                            :id="`citation-${citation.position + 1}-archived_url`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('archivedURL')" />
                    </div>
                    <div
                        v-show="
                            [
                                bookSourceTypeId,
                                courseSourceTypeId,
                                datasetSourceTypeId,
                                handbookSourceTypeId,
                                lectureSourceTypeId,
                                legalSourceTypeId,
                                newsSourceTypeId,
                                onlineVideoSourceTypeId,
                                patentSourceTypeId,
                                periodicalSourceTypeId,
                                reportSourceTypeId,
                                softwareSourceTypeId,
                                standardSourceTypeId,
                                thesisSourceTypeId,
                                govtDocSourceTypeId,
                                unpublishedSourceTypeId,
                                websiteSourceTypeId,
                            ].includes(citation.source_type_id)
                        "
                        class="col-span-12"
                    >
                        <FormInput
                            v-model="citation.archived_url"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-archived_url`"
                        />
                    </div>
                    <!-- row -->
                    <!-- conference -->
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Publisher"
                            :id="`citation-publisher-${citation.key}`"
                        />
                        <ButtonClear
                            @click="resetPublisher(citation)"
                            :title="`Clear all Publisher fields for Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5"
                    >
                        <InputSearch
                            v-model="citation.publisher"
                            @set-publisher="setPublisher($event, citation)"
                            type="publishers"
                            :disabled="citation.source_id || citation.publisher_id || form.processing"
                            :id="`citation-publisher-${citation.key}`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-5"
                    >
                        <TableError :error="form.errors[`citations.${citation.position}.publisher`]" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Accessed URL"
                            :id="`citation-${citation.position + 1}-accessed_url`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('accessedURL')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Accessed Date"
                            :id="`citation-${citation.position + 1}-accessed_date`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('accessedDate')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-7"
                    >
                        <FormInput
                            v-model="citation.accessed_url"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-accessed_url`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-2"
                    >
                        <FormInput
                            v-model="citation.accessed_date"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-accessed_date`"
                        />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-3"
                    ></div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-12 flex items-center gap-x-4"
                    >
                        <TableLabel
                            name="Archived URL"
                            :id="`citation-${citation.position + 1}-archived_url`"
                        />
                        <ButtonCitationTooltip @click="showCitationTooltip('archivedURL')" />
                    </div>
                    <div
                        v-show="[conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(citation.source_type_id)"
                        class="col-span-12"
                    >
                        <FormInput
                            v-model="citation.archived_url"
                            :disabled="form.processing"
                            :id="`citation-${citation.position + 1}-archived_url`"
                        />
                    </div>
                    <!-- end conference -->
                    <!-- row -->
                    <div class="col-span-12">
                        <FormButton
                            @click="addAuthor(citation.position)"
                            :title="`Add Author to Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                            type="button"
                        >
                            <PlusMark class="size-4" />
                            <span>Author</span>
                        </FormButton>
                    </div>
                    <template
                        v-for="author in citation.authors"
                        :key="author.key"
                    >
                        <div class="col-span-12 flex items-center justify-end">
                            <FormButtonControl
                                @click="moveUpAuthor(citation.position, author.position)"
                                :title="`Move citation ${citation.position + 1} author ${author.position + 1} up`"
                                :disabled="form.processing || citation.source_id"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownAuthor(citation.position, author.position)"
                                :title="`Move citation ${citation.position + 1} author ${author.position + 1} down`"
                                :disabled="form.processing || citation.source_id"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteAuthor(citation.position, author.position)"
                                :title="`Delete citation ${citation.position + 1} author ${author.position + 1}`"
                                :disabled="form.processing || citation.source_id"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>
                        <div class="col-span-4 flex items-center gap-x-4">
                            <TableLabel
                                :name="author.position === 0 ? `Author Last Name (primary)` : `Author Last Name`"
                                :id="`citation-author-last-name-${citation.key}`"
                            />
                            <ButtonClear
                                @click="resetAuthor(author)"
                                :title="`Clear all Author ${author.position + 1} fields for Citation ${citation.position + 1}`"
                                :disabled="form.processing || citation.source_id"
                            />
                        </div>
                        <div class="col-span-4">
                            <TableLabel
                                name="First Name"
                                :id="`citation-author-first-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <TableLabel
                                name="Middle Name"
                                :id="`citation-author-middle-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <InputSearch
                                v-model="author.last_name"
                                @set-author="setAuthor($event, author)"
                                type="authors"
                                :disabled="citation.source_id || author.id || form.processing"
                                :id="`citation-author-last-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <InputSearch
                                v-model="author.first_name"
                                @set-author="setAuthor($event, author)"
                                type="authors"
                                :disabled="citation.source_id || author.id || form.processing"
                                :id="`citation-author-first-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <InputSearch
                                v-model="author.middle_name"
                                @set-author="setAuthor($event, author)"
                                type="authors"
                                :disabled="citation.source_id || author.id || form.processing"
                                :id="`citation-author-middle-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <TableError :error="form.errors[`citations.${citation.position}.authors.${author.position}.last_name`]" />
                        </div>
                        <div class="col-span-4">
                            <TableError :error="form.errors[`citations.${citation.position}.authors.${author.position}.first_name`]" />
                        </div>
                        <div class="col-span-4">
                            <TableError :error="form.errors[`citations.${citation.position}.authors.${author.position}.middle_name`]" />
                        </div>
                    </template>

                    <div class="col-span-12">
                        <FormButton
                            @click="addBookEditor(citation.position)"
                            :title="`Add Editor to Citation ${citation.position + 1}`"
                            :disabled="form.processing || citation.source_id"
                            type="button"
                        >
                            <PlusMark class="size-4" />
                            <span>Editor</span>
                        </FormButton>
                    </div>
                    <template
                        v-for="editor in citation.editors"
                        :key="editor.key"
                    >
                        <div class="col-span-12 flex items-center justify-end">
                            <FormButtonControl
                                @click="moveUpBookEditor(citation.position, editor.position)"
                                :title="`Move citation ${citation.position + 1} editor ${editor.position + 1} up`"
                                :disabled="form.processing || citation.source_id"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownBookEditor(citation.position, editor.position)"
                                :title="`Move citation ${citation.position + 1} editor ${editor.position + 1} down`"
                                :disabled="form.processing || citation.source_id"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteBookEditor(citation.position, editor.position)"
                                :title="`Delete citation ${citation.position + 1} editor ${editor.position + 1}`"
                                :disabled="form.processing || citation.source_id"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>
                        <div class="col-span-4 flex items-center gap-x-4">
                            <TableLabel
                                :name="editor.position === 0 ? `Editor Last Name (primary)` : `Editor Last Name`"
                                :id="`citation-editor-last-name-${citation.key}`"
                            />
                            <ButtonClear
                                @click="resetBookEditor(editor)"
                                :title="`Clear all Editor ${editor.position + 1} fields for Citation ${citation.position + 1}`"
                                :disabled="form.processing || citation.source_id"
                            />
                        </div>
                        <div class="col-span-4">
                            <TableLabel
                                name="First Name"
                                :id="`citation-editor-first-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <TableLabel
                                name="Middle Name"
                                :id="`citation-editor-middle-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <InputSearch
                                v-model="editor.last_name"
                                @set-book-editor="setBookEditor($event, editor)"
                                type="editors"
                                :disabled="citation.source_id || editor.id || form.processing"
                                :id="`citation-editor-last-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <InputSearch
                                v-model="editor.first_name"
                                @set-book-editor="setBookEditor($event, editor)"
                                type="editors"
                                :disabled="citation.source_id || editor.id || form.processing"
                                :id="`citation-editor-first-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <InputSearch
                                v-model="editor.middle_name"
                                @set-book-editor="setBookEditor($event, editor)"
                                type="editors"
                                :disabled="citation.source_id || editor.id || form.processing"
                                :id="`citation-editor-middle-name-${citation.key}`"
                            />
                        </div>
                        <div class="col-span-4">
                            <TableError :error="form.errors[`citations.${citation.position}.editors.${editor.position}.last_name`]" />
                        </div>
                        <div class="col-span-4">
                            <TableError :error="form.errors[`citations.${citation.position}.editors.${editor.position}.first_name`]" />
                        </div>
                        <div class="col-span-4">
                            <TableError :error="form.errors[`citations.${citation.position}.editors.${editor.position}.middle_name`]" />
                        </div>
                    </template>
                </div>
            </Modal>
        </template>
    </MainSection>

    <FooterSection>
        <div class="flex justify-between items-end gap-2">
            <div
                v-show="!showingPreview && citations.length"
                class="grid grid-cols-5 md:grid-cols-5 lg:grid-cols-10 xl:grid-cols-20 2xl:grid-cols-25 3xl:grid-cols-30 4xl:grid-cols-35 5xl:grid-cols-40"
            >
                <template
                    v-for="citation in citations"
                    :key="citation.key"
                >
                    <FooterButton
                        @click="showOneCitation(citation.position)"
                        :title="`Show Citation ${citation.position + 1}`"
                        type="button"
                        class="relative"
                    >
                        <ExclamationMark
                            v-show="Object.keys(form.errors).some((key) => key.includes(`citations.${citation.position}.`))"
                            class="absolute top-0 left-0 size-4 text-red-400"
                        />
                        [{{ citation.position + 1 }}]
                    </FooterButton>
                </template>
            </div>
            <div v-show="showingPreview || !citations.length"></div>

            <div class="flex items-center gap-2 mt-8">
                <FooterButtonAccent
                    @click="togglePreview"
                    type="button"
                    title="Preview"
                    :disabled="form.processing"
                    class="px-16"
                >
                    <span v-show="!showingPreview">Show Preview</span>
                    <span v-show="showingPreview">Close Preview</span>
                </FooterButtonAccent>
                <FooterButtonAccent
                    type="submit"
                    form="form"
                    title="Save Draft"
                    :disabled="form.processing"
                    class="px-16"
                >
                    Save Edit
                </FooterButtonAccent>
            </div>
        </div>
    </FooterSection>
</template>
