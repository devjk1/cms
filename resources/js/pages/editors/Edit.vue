<script setup>
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableText from "@/components/table/TableText.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { computed, onBeforeMount } from "vue";
import Warning from "@/components/Warning.vue";
import PageHeader from "@/components/PageHeader.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";

const props = defineProps({
    editor: {
        type: Object,
        required: true,
    },
    count: {
        type: Number,
        required: true,
    },
});
const form = useForm({
    id: null,
    last_name: "",
    first_name: "",
    middle_name: "",
});
onBeforeMount(() => {
    form.id = props.editor.data.id;
    form.last_name = props.editor.data.last_name;
    form.first_name = props.editor.data.first_name;
    form.middle_name = props.editor.data.middle_name;
});
const submit = () => {
    form.post(
        route("editors.update", {
            _method: "PATCH",
            editor: props.editor.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Editor will affect ${props.count} Sources`;
});
const editorName = computed(() => {
    let result = props.editor.data.last_name;
    if (props.editor.data.first_name) result += `, ${props.editor.data.first_name}`;
    if (props.editor.data.middle_name) result += ` ${props.editor.data.middle_name}`;
    return result;
});
</script>

<template>
    <Head>
        <title>Editors Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Editor -
            <span>
                {{ editorName }}
            </span>
        </PageHeader>
        <Warning v-if="count" :message="warningMessage" />

        <form
            @submit.prevent="submit"
            id="form"
        >
            <div class="grid grid-cols-12 gap-2">
                <div class="col-span-1">
                    <TableLabel name="ID" />
                </div>
                <div class="col-span-4">
                    <TableLabel
                        name="Editor Last Name"
                        id="last-name"
                    />
                </div>
                <div class="col-span-3">
                    <TableLabel
                        name="First Name"
                        id="first-name"
                    />
                </div>
                <div class="col-span-3">
                    <TableLabel
                        name="Middle Name"
                        id="middle-name"
                    />
                </div>
                <div class="col-span-1"></div>

                <div class="col-span-1">
                    <TableText>{{ editor.data.id }}</TableText>
                </div>
                <div class="col-span-4">
                    <FormInput
                        v-model="form.last_name"
                        id="last-name"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-3">
                    <FormInput
                        v-model="form.first_name"
                        id="first-name"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-3">
                    <FormInput
                        v-model="form.middle_name"
                        id="middle-name"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1"></div>

                <div class="col-span-1"></div>
                <div class="col-span-4">
                    <TableError :error="form.errors.last_name" />
                </div>
                <div class="col-span-3">
                    <TableError :error="form.errors.first_name" />
                </div>
                <div class="col-span-3">
                    <TableError :error="form.errors.middle_name" />
                </div>
                <div class="col-span-1"></div>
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
