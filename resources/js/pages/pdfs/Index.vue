<script setup>
import DisabledTableLink from "@/components/table/DisabledTableLink.vue";
import FormInput from "@/components/form/FormInput.vue";
import PageHeader from "@/components/PageHeader.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableText from "@/components/table/TableText.vue";
import MainSection from "@/layouts/MainSection.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import { Head, router, useForm } from "@inertiajs/vue3";
import TablePagination from "@/components/table/TablePagination.vue";
import { inject, watch } from "vue";
import { formatTime } from "@/helpers.js";
import TableButton from "@/components/table/TableButton.vue";
import { useModals } from "@/composables/modals.js";
import Modal from "@/components/modal/Modal.vue";
import FormInputFile from "@/components/form/FormInputFile.vue";
import TableError from "@/components/table/TableError.vue";
import { LoaderCircle } from "lucide-vue-next";
import TableLink from "@/components/table/TableLink.vue";
import ModalWithButtons from "@/components/modal/ModalWithButtons.vue";
import ModalButton from "@/components/modal/ModalButton.vue";
import ModalText from "@/components/modal/ModalText.vue";

const { showingModal, showingModal2, showModal, showModal2, hideModal, hideModal2 } = useModals();
const { addToast } = inject("toast");

router.on("error", (errors) => {
    if (errors.detail.errors.file) {
        addToast(errors.detail.errors.file, "fail");
    }
});
const props = defineProps({
    pdfs: {
        type: Object,
        required: true,
    },
    search: {
        type: [String, null],
        required: true,
    },
    allowedMimeTypes: {
        type: String,
        required: true,
    },
});
const form = useForm({
    search: props.search,
});
watch(
    () => form.search,
    () => {
        router.get(route("pdfs.index"), form, { preserveState: true });
    },
);
const updateForm = useForm({
    id: null,
    file: null,
    name: "",
});
const updateFormSubmit = () => {
    hideModal();
    updateForm.post(
        route("pdfs.reupload", {
            _method: "PATCH",
            pdf: updateForm.id,
        })
    );
};
const resetUpdateForm = () => {
    updateForm.id = null;
    updateForm.file = null;
    updateForm.name = "";
};
const showUpdateForm = (pdfId, pdfName) => {
    resetUpdateForm();
    updateForm.id = pdfId;
    updateForm.name = pdfName;
    showModal();
};
const hideUpdateForm = () => {
    hideModal();
};
const deleteForm = useForm({
    id: null,
    name: "",
});
const deleteFormSubmit = () => {
    hideModal2();
    deleteForm.post(
        route("pdfs.delete", {
            _method: "DELETE",
            pdf: deleteForm.id,
        })
    );
};
const resetDeleteForm = () => {
    deleteForm.id = null;
    deleteForm.name = "";
};
const showDeleteForm = (pdfId, pdfName) => {
    resetDeleteForm();
    deleteForm.id = pdfId;
    deleteForm.name = pdfName;
    showModal2();
};
const hideDeleteForm = () => {
    hideModal2();
};
</script>

<template>
    <Head>
        <title>PDFs Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            PDFs Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search PDFs . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-3">
                <TableLabel name="Name" />
            </div>
            <div class="col-span-3">
                <TableLabel name="Path" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Imported" />
            </div>
            <div class="col-span-1"></div>
            <div class="col-span-1"></div>
            <div class="col-span-1"></div>

            <template v-if="pdfs.data.length" v-for="pdf in pdfs.data" :key="pdf.id">
                <div class="col-span-1">
                    <TableText>{{ pdf.id }}</TableText>
                </div>
                <div class="col-span-3">
                    <TableText>{{ pdf.name }}</TableText>
                </div>
                <div class="col-span-3">
                    <TableText>{{ pdf.path }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(pdf.imported_at) }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(pdf.imported_at, "time") }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableButton
                        @click="showDeleteForm(pdf.id, pdf.name)"
                        type="button"
                        class="bg-brand-fail hover:bg-brand-fail-hover"
                    >
                        <LoaderCircle
                            v-if="deleteForm.processing && pdf.id === deleteForm.id"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>
                            Delete
                        </span>
                    </TableButton>
                </div>
                <div class="col-span-1">
                    <TableButton
                        @click="showUpdateForm(pdf.id, pdf.name)"
                        type="button"
                    >
                        <LoaderCircle
                            v-if="updateForm.processing && pdf.id === updateForm.id"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>
                            Replace
                        </span>
                    </TableButton>
                </div>
                <div class="col-span-1">
                    <TableLink
                        :href="route('pdfs.edit', pdf.id)"
                    >
                        Edit
                    </TableLink>
                </div>
            </template>

            <template v-else>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-3">
                    <TableText></TableText>
                </div>
                <div class="col-span-3">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <TableText></TableText>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Delete</DisabledTableLink>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Replace</DisabledTableLink>
                </div>
                <div class="col-span-1">
                    <DisabledTableLink>Edit</DisabledTableLink>
                </div>
            </template>
        </div>

        <Modal
            v-show="showingModal"
            @cancel="hideUpdateForm"
        >
            <ModalWithButtons>
                <ModalText>
                    Replace file for PDF: <span class="font-bold ml-2">"{{ updateForm.name }}"</span>
                </ModalText>
                <FormInputFile
                    @input="updateForm.file = $event.target.files[0]"
                    :accept="allowedMimeTypes"
                    :disabled="updateForm.processing || deleteForm.processing"
                />
                <TableError :error="updateForm.errors.file" />
                <template #buttons>
                    <form
                        @submit.prevent="updateFormSubmit"
                        id="updateForm"
                    >
                        <ModalButton
                            type="submit"
                            form="updateForm"
                            :disabled="updateForm.processing || deleteForm.processing"
                        >
                            Replace
                        </ModalButton>
                    </form>
                </template>
            </ModalWithButtons>
        </Modal>

        <Modal
            v-show="showingModal2"
            @cancel="hideDeleteForm"
        >
            <ModalWithButtons>
                <ModalText>
                    Are you sure you want to delete File: <span class="font-bold ml-2">"{{ deleteForm.name }}"</span>
                </ModalText>
                <template #buttons>
                    <ModalButton
                        @click="hideDeleteForm"
                        status="cancel"
                    >
                        Cancel
                    </ModalButton>
                    <form
                        @submit.prevent="deleteFormSubmit"
                        id="deleteForm"
                    >
                        <ModalButton
                            type="submit"
                            status="fail"
                            form="deleteForm"
                            :disabled="updateForm.processing || deleteForm.processing"
                        >
                            Delete
                        </ModalButton>
                    </form>
                </template>
            </ModalWithButtons>
        </Modal>
    </MainSection>

    <FooterSection>
        <TablePagination :links="pdfs.meta.links" />
    </FooterSection>
</template>
