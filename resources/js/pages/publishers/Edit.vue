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
    publisher: {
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
    form.id = props.publisher.data.id;
    form.name = props.publisher.data.name;
});
const submit = () => {
    form.post(
        route("publishers.update", {
            _method: "PATCH",
            publisher: props.publisher.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Publisher will affect ${props.count} Sources`;
});
</script>

<template>
    <Head>
        <title>Publishers Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Publisher -
            <span>
                {{ publisher.data.name }}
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
                        name="Publisher Name"
                        id="publisher-name"
                    />
                </div>

                <div class="col-span-1">
                    <TableText>{{ publisher.data.id }}</TableText>
                </div>
                <div class="col-span-11">
                    <FormInput
                        v-model="form.name"
                        id="publisher-name"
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
