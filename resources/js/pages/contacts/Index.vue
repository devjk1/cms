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
import ModalBackground from "@/components/modal/ModalBackground.vue";
import Modal from "@/components/modal/Modal.vue";
import FormInputFile from "@/components/form/FormInputFile.vue";
import TableError from "@/components/table/TableError.vue";
import { LoaderCircle } from "lucide-vue-next";
import TableLink from "@/components/table/TableLink.vue";

const { showingModal, showingModal2, showModal, showModal2, hideModal, hideModal2 } = useModals();
const { addToast } = inject("toast");

router.on("error", (errors) => {
    if (errors.detail.errors.file) {
        addToast(errors.detail.errors.file, "fail");
    }
});
const props = defineProps({
    contacts: {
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
        router.get(route("contacts.index"), form, { preserveState: true });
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
        route("contacts.reupload", {
            _method: "PATCH",
            contact: updateForm.id,
        })
    );
};
const resetUpdateForm = () => {
    updateForm.id = null;
    updateForm.file = null;
    updateForm.name = "";
};
const showUpdateForm = (contactId, contactName) => {
    resetUpdateForm();
    updateForm.id = contactId;
    updateForm.name = contactName;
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
        route("contacts.delete", {
            _method: "DELETE",
            contact: deleteForm.id,
        })
    );
};
const resetDeleteForm = () => {
    deleteForm.id = null;
    deleteForm.name = "";
};
const showDeleteForm = (contactId, contactName) => {
    resetDeleteForm();
    deleteForm.id = contactId;
    deleteForm.name = contactName;
    showModal2();
};
const hideDeleteForm = () => {
    hideModal2();
};
</script>

<template>
    <Head>
        <title>Contacts Index</title>
    </Head>

    <MainSection>
        <PageHeader>
            Contacts Index
        </PageHeader>

        <div class="w-full mb-6 flex items-center gap-2">
            <div class="w-1/2">
                <FormInput
                    v-model="form.search"
                    id="search"
                    placeholder="Search Contacts . . ."
                    :disabled="form.processing"
                />
            </div>
        </div>

        <div class="grid grid-cols-12 gap-2">
            <div class="col-span-1">
                <TableLabel name="ID" />
            </div>
            <div class="col-span-3">
                <TableLabel name="Name / Email" />
            </div>
            <div class="col-span-3">
                <TableLabel name="Path / Title" />
            </div>
            <div class="col-span-2">
                <TableLabel name="Imported" />
            </div>
            <div class="col-span-1"></div>
            <div class="col-span-1"></div>
            <div class="col-span-1"></div>

            <template v-if="contacts.data.length" v-for="contact in contacts.data" :key="contact.id">
                <div class="col-span-1">
                    <TableText>{{ contact.id }}</TableText>
                </div>
                <div class="col-span-3">
                    <TableText>{{ contact.name }}</TableText>
                </div>
                <div class="col-span-3">
                    <TableText>{{ contact.path }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(contact.imported_at) }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableText>{{ formatTime(contact.imported_at, "time") }}</TableText>
                </div>
                <div class="col-span-1">
                    <TableButton
                        @click="showDeleteForm(contact.id, contact.name)"
                        type="button"
                        class="bg-brand-fail hover:bg-brand-fail-hover"
                    >
                        <LoaderCircle
                            v-if="deleteForm.processing && contact.id === deleteForm.id"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>
                            Delete
                        </span>
                    </TableButton>
                </div>
                <div class="col-span-1">
                    <TableButton
                        @click="showUpdateForm(contact.id, contact.name)"
                        type="button"
                    >
                        <LoaderCircle
                            v-if="updateForm.processing && contact.id === updateForm.id"
                            class="h-4 w-4 animate-spin"
                        />
                        <span v-else>
                            Replace
                        </span>
                    </TableButton>
                </div>
                <div class="col-span-1">
                    <TableLink
                        :href="route('contacts.edit', contact.id)"
                    >
                        Edit
                    </TableLink>
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-3">
                    <TableText class="pl-8">{{ contact.email }}</TableText>
                </div>
                <div class="col-span-8">
                    <TableText class="pl-8">{{ contact.title }}</TableText>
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

        <ModalBackground
            v-show="showingModal"
            @click="hideUpdateForm"
        />
        <Modal v-show="showingModal">
            <div class="grid grid-cols-12 gap-2">
                <div class="col-span-12">
                    <div class="text-lg">
                        <span>
                            Replace file for Contact:
                        </span>
                        <span class="font-bold ml-2">
                            '{{ updateForm.name }}'
                        </span>
                    </div>
                </div>
                <div class="col-span-10">
                    <FormInputFile
                        @input="updateForm.file = $event.target.files[0]"
                        :accept="allowedMimeTypes"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1"></div>
                <div class="col-span-1">
                    <form
                        @submit.prevent="updateFormSubmit"
                        id="updateForm"
                    >
                        <TableButton
                            type="submit"
                            form="updateForm"
                            title="Replace"
                            :disabled="updateForm.processing"
                        >
                            Replace
                        </TableButton>
                    </form>
                </div>
                <div class="col-span-12">
                    <TableError :error="updateForm.errors.file" />
                </div>
            </div>
        </Modal>

        <ModalBackground
            v-show="showingModal2"
            @click="hideDeleteForm"
        />
        <Modal v-show="showingModal2">
            <div class="grid grid-cols-12 gap-2">
                <div class="col-span-12">
                    <div class="text-lg">
                        <span>
                            Are you sure you want to delete Contact:
                        </span>
                        <span class="font-bold ml-2">
                            '{{ deleteForm.name }}'
                        </span>
                    </div>
                </div>
                <div class="col-span-10">
                </div>
                <div class="col-span-1">
                    <TableButton
                        @click="hideDeleteForm"
                        type="button"
                        title="Cancel"
                        status="gray"
                        :disabled="form.processing"
                    >
                        Cancel
                    </TableButton>
                </div>
                <div class="col-span-1">
                    <form
                        @submit.prevent="deleteFormSubmit"
                        id="deleteForm"
                    >
                        <TableButton
                            type="submit"
                            form="deleteForm"
                            title="Delete"
                            :disabled="deleteForm.processing"
                        >
                            Delete
                        </TableButton>
                    </form>
                </div>
            </div>
        </Modal>
    </MainSection>

    <FooterSection>
        <TablePagination :links="contacts.meta.links" />
    </FooterSection>
</template>
