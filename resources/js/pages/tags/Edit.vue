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
    tag: {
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
    name: "",
});
onBeforeMount(() => {
    form.id = props.tag.data.id;
    form.name = props.tag.data.name;
});
const submit = () => {
    form.post(
        route("tags.update", {
            _method: "PATCH",
            tag: props.tag.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Tag will affect ${props.count} Pages`;
});
</script>

<template>
    <Head>
        <title>Tags Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Tag -
            <span>
                {{ tag.data.name }}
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
                <div class="col-span-11">
                    <TableLabel
                        name="Tag Name"
                        id="tag-name"
                    />
                </div>

                <div class="col-span-1">
                    <TableText>{{ tag.data.id }}</TableText>
                </div>
                <div class="col-span-11">
                    <FormInput
                        v-model="form.name"
                        id="tag-name"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <TableError :error="form.errors.name" />
                </div>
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
