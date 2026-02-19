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
    journal: {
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
    volume: "",
    issue_number: "",
});
onBeforeMount(() => {
    form.id = props.journal.data.id;
    form.name = props.journal.data.name;
    form.volume = props.journal.data.volume;
    form.issue_number = props.journal.data.issue_number;
});
const submit = () => {
    form.post(
        route("journals.update", {
            _method: "PATCH",
            journal: props.journal.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Journal will affect ${props.count} Sources`;
});
const journalName = computed(() => {
    let result = props.journal.data.name;
    if (props.journal.data.volume) result += `, vol. ${props.journal.data.volume}`;
    if (props.journal.data.issue_number) result += `, no. ${props.journal.data.issue_number}`;
    return result;
});
</script>

<template>
    <Head>
        <title>Journals Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Journal -
            <span>
                {{ journalName }}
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
                <div class="col-span-9">
                    <TableLabel
                        name="Journal Name"
                        id="name"
                    />
                </div>
                <div class="col-span-1">
                    <TableLabel
                        name="Volume"
                        id="volume"
                    />
                </div>
                <div class="col-span-1">
                    <TableLabel
                        name="Issue No."
                        id="issue-number"
                    />
                </div>

                <div class="col-span-1">
                    <TableText>{{ journal.data.id }}</TableText>
                </div>
                <div class="col-span-9">
                    <FormInput
                        v-model="form.name"
                        id="name"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1">
                    <FormInput
                        v-model="form.volume"
                        id="volume"
                        :disabled="form.processing"
                    />
                </div>
                <div class="col-span-1">
                    <FormInput
                        v-model="form.issue_number"
                        id="issue-number"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-9">
                    <TableError :error="form.errors.name" />
                </div>
                <div class="col-span-1">
                    <TableError :error="form.errors.volume" />
                </div>
                <div class="col-span-1">
                    <TableError :error="form.errors.issue_number" />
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
