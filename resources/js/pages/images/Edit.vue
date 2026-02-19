<script setup>
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import TableText from "@/components/table/TableText.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { computed } from "vue";
import Warning from "@/components/Warning.vue";
import PageHeader from "@/components/PageHeader.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";

const props = defineProps({
    image: {
        type: Object,
        required: true,
    },
    count: {
        type: Number,
        required: true,
    },
});
const form = useForm({
    id: props.image.data.id,
    name: props.image.data.name,
    alt: props.image.data.alt,
});
const submit = () => {
    form.post(
        route("images.update", {
            _method: "PATCH",
            image: props.image.data.id,
        }),
    );
};
const warningMessage = computed(() => {
    return `Editing this Image will affect ${props.count} Parts`;
});
</script>

<template>
    <Head>
        <title>Images Edit</title>
    </Head>

    <MainSection>
        <PageHeader>
            Edit Image -
            <span>
                {{ image.data.name }}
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
                        name="Image Name"
                        id="image-name"
                    />
                </div>

                <div class="col-span-1">
                    <TableText>{{ image.data.id }}</TableText>
                </div>
                <div class="col-span-11">
                    <FormInput
                        v-model="form.name"
                        id="image-name"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <TableError :error="form.errors.name" />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <TableLabel
                        name="Image Alt Description"
                        id="image-alt"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <FormInput
                        v-model="form.alt"
                        id="image-alt"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-1"></div>
                <div class="col-span-11">
                    <TableError :error="form.errors.alt" />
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
