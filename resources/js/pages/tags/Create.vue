<script setup>
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import PageHeader from "@/components/PageHeader.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";

const form = useForm({
    name: "",
});
const submit = () => {
    form.post(route("tags.store"));
};
</script>

<template>
    <Head>
        <title>Tags Create</title>
    </Head>

    <MainSection>
        <PageHeader>
            Create New Tag
        </PageHeader>

        <form
            @submit.prevent="submit"
            id="form"
        >
            <div class="grid grid-cols-12 gap-2">
                <div class="col-span-12">
                    <TableLabel
                        name="Tag Name"
                        id="tag-name"
                    />
                </div>

                <div class="col-span-12">
                    <FormInput
                        v-model="form.name"
                        id="tag-name"
                        :disabled="form.processing"
                    />
                </div>

                <div class="col-span-12">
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
                title="Create"
                :disabled="form.processing"
                class="px-16"
            >
                Create
            </FooterButtonAccent>
        </div>
    </FooterSection>
</template>
