<script setup>
import { onBeforeMount } from "vue";
import { Head, useForm } from "@inertiajs/vue3";
import { useEditors } from "@/composables/editors.js";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import FormInput from "@/components/form/FormInput.vue";
import MainSection from "@/layouts/MainSection.vue";
import PageHeader from "@/components/PageHeader.vue";
import PlusMark from "@/components/svg/PlusMark.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import EditorBasic from "@/components/tiptap/EditorBasic.vue";
import FormButtonControl from "@/components/form/FormButtonControl.vue";
import XMark from "@/components/svg/XMark.vue";
import UpMark from "@/components/svg/UpMark.vue";
import DownMark from "@/components/svg/DownMark.vue";
import FormInputFile from "@/components/form/FormInputFile.vue";
const {
    editors,
    initEditors,
    addEditor,
    moveUpEditor,
    moveDownEditor,
    deleteEditor,
} = useEditors();

const props = defineProps({
    about: {
        type: [Object, null],
        required: true,
    },
    allowedImageMimeTypes: {
        type: String,
        required: true,
    },
});
onBeforeMount(() => {
    initEditors(props.about.data.parts);
});
const form = useForm({
    id: props.about.data.id,
    name: props.about.data.name,
    editors: null,
});
const submit = () => {
    form.transform((data) => ({
        ...data,
        editors: editors.value,
    })).post(
        route("about.update", {
            _method: "PATCH",
            about: props.about.data,
        }),
    );
};
</script>

<template>
    <Head>
        <title>About Page Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit About Page
        </PageHeader>

        <form
            @submit.prevent="submit"
            id="form"
        >
            <div class="grid grid-cols-12 gap-2 my-8">
                <div class="col-span-12">
                    <TableLabel
                        name="About Page Name"
                        id="about-name"
                    />
                </div>
                <div class="col-span-12">
                    <FormInput
                        v-model="form.name"
                        :disabled="form.processing"
                        id="about-name"
                    />
                </div>
                <div class="col-span-12">
                    <TableError :error="form.errors.name" />
                </div>

                <template v-for="editor in editors" :key="editor.key">
                    <template v-if="editor.type === 'contact'">
                        <div class="col-span-6">
                            <TableLabel
                                name="Contact Name *"
                                :id="`editor-${editor.position + 1}-name`"
                            />
                        </div>
                        <div class="col-span-2">
                            <TableLabel name="Contact Avatar" />
                        </div>
                        <div class="col-span-4 flex items-center justify-end">
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move up Editor ${editor.position + 1}`"
                                :disabled="form.processing"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move down Editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete Editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>
                        <div class="col-span-6">
                            <FormInput
                                v-model="editor.contact.name"
                                :disabled="form.processing || editor.contact.id"
                                :id="`editor-${editor.position + 1}-name`"
                            />
                        </div>
                        <div class="col-span-6">
                            <FormInputFile
                                v-if="!editor.contact.id"
                                @input="editor.contact.file = $event.target.files[0]"
                                :accept="allowedImageMimeTypes"
                                :disabled="form.processing"
                            />
                        </div>
                        <div class="col-span-6">
                            <TableError :error="form.errors[`editors.${editor.position}.contact.name`]" />
                        </div>
                        <div class="col-span-6">
                            <TableError :error="form.errors[`editors.${editor.position}.contact.file`]" />
                        </div>

                        <div class="col-span-6">
                            <TableLabel
                                name="Contact Title"
                                :id="`editor-${editor.position + 1}-title`"
                            />
                        </div>
                        <div class="col-span-6">
                            <TableLabel
                                name="Contact Email"
                                :id="`editor-${editor.position + 1}-email`"
                            />
                        </div>
                        <div class="col-span-6">
                            <FormInput
                                v-model="editor.contact.title"
                                :disabled="form.processing || editor.contact.id"
                                :id="`editor-${editor.position + 1}-title`"
                            />
                        </div>
                        <div class="col-span-6">
                            <FormInput
                                v-model="editor.contact.email"
                                :disabled="form.processing || editor.contact.id"
                                :id="`editor-${editor.position + 1}-email`"
                            />
                        </div>
                        <div class="col-span-6">
                            <TableError :error="form.errors[`editors.${editor.position}.contact.title`]" />
                        </div>
                        <div class="col-span-6">
                            <TableError :error="form.errors[`editors.${editor.position}.contact.email`]" />
                        </div>

                        <div class="col-span-12">
                            <EditorBasic
                                v-model="editor.text"
                                name="Contact Description"
                            />
                        </div>
                    </template>

                    <template v-else-if="editor.type === 'default'">
                        <div class="col-span-8"></div>
                        <div class="col-span-4 flex items-center justify-end">
                            <FormButtonControl
                                @click="moveUpEditor(editor.position)"
                                :title="`Move up Editor ${editor.position + 1}`"
                                :disabled="form.processing"
                            >
                                <UpMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="moveDownEditor(editor.position)"
                                :title="`Move down Editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-2"
                            >
                                <DownMark class="size-4" />
                            </FormButtonControl>
                            <FormButtonControl
                                @click="deleteEditor(editor.position)"
                                :title="`Delete Editor ${editor.position + 1}`"
                                :disabled="form.processing"
                                class="ml-6"
                            >
                                <XMark class="size-4" />
                            </FormButtonControl>
                        </div>
                        <div class="col-span-12">
                            <EditorBasic
                                v-model="editor.text"
                            />
                        </div>
                    </template>
                </template>
            </div>
        </form>
    </MainSection>

    <FooterSection>
        <div class="flex items-end justify-between gap-2">
            <div class="flex items-end gap-2">
                <FooterButtonAccent
                    @click="addEditor('default')"
                    type="button"
                    title="Add Editor"
                    :disabled="form.processing"
                    class="px-4"
                >
                    <PlusMark class="size-4" />
                    <span>Editor</span>
                </FooterButtonAccent>
                <FooterButtonAccent
                    @click="addEditor('contact')"
                    type="button"
                    title="Add Contact"
                    :disabled="form.processing"
                    class="px-4"
                >
                    <PlusMark class="size-4" />
                    <span>Contact</span>
                </FooterButtonAccent>
            </div>

            <FooterButtonAccent
                type="submit"
                form="form"
                title="Create"
                :disabled="form.processing"
                class="px-16"
            >
                Save
            </FooterButtonAccent>
        </div>
    </FooterSection>
</template>
