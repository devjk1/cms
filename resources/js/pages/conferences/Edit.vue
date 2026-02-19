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
    conference: {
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
    form.id = props.conference.data.id;
    form.name = props.conference.data.name;
    form.volume = props.conference.data.volume;
    form.issue_number = props.conference.data.issue_number;
});
const submit = () => {
    form.post(
        route("conferences.update", {
            _method: "PATCH",
            conference: props.conference.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Conference will affect ${props.count} Sources`;
});
const conferenceName = computed(() => {
    let result = props.conference.data.name;
    if (props.conference.data.volume) result += `, vol. ${props.conference.data.volume}`;
    if (props.conference.data.issue_number) result += `, no. ${props.conference.data.issue_number}`;
    return result;
});
</script>

<template>
    <Head>
        <title>Conferences Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Conference -
            <span>
                {{ conferenceName }}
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
                        name="Conference Name"
                        id="conference-name"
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
                    <TableText>{{ conference.data.id }}</TableText>
                </div>
                <div class="col-span-9">
                    <FormInput
                        v-model="form.name"
                        id="conference-name"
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
