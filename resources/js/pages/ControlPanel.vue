<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import MainSection from "@/layouts/MainSection.vue";
import TableError from "@/components/table/TableError.vue";
import PageHeader from "@/components/PageHeader.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";
import LinkAccent from "@/components/link/LinkAccent.vue";

const form = useForm({
    csv: null,
});
const submit = () => {
    form.post(route("db.import"));
};
</script>

<template>
    <Head>
        <title>Control Panel</title>
    </Head>

    <MainSection>
        <PageHeader>
            Control Panel
        </PageHeader>

        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12">
                <LinkAccent
                    :href="route('audios.index')"
                    class="inline"
                >
                    Manage Audios
                </LinkAccent>
            </div>
            <div class="col-span-12">
                <LinkAccent
                    :href="route('images.index')"
                    class="inline"
                >
                    Manage Images
                </LinkAccent>
            </div>
            <div class="col-span-12">
                <LinkAccent
                    :href="route('pdfs.index')"
                    class="inline"
                >
                    Manage PDFs
                </LinkAccent>
            </div>
            <div class="col-span-12">
                <LinkAccent
                    :href="route('contacts.index')"
                    class="inline"
                >
                    Manage Contacts
                </LinkAccent>
            </div>
            <div class="col-span-12">
                <LinkAccent
                    :href="route('db.export')"
                    class="inline"
                >
                    Export Database
                </LinkAccent>
            </div>

            <div class="col-span-12">
                <form
                    @submit.prevent="submit"
                    id="form"
                >
                    <div>Import Database</div>
                    <input
                        @input="form.csv = $event.target.files[0]"
                        type="file"
                        accept=".csv, .txt"
                        :disabled="form.processing"
                        class="block h-7 cursor-pointer border border-gray-400 bg-gray-600 focus:ring focus:ring-slate-500 focus:outline-none"
                    />
                </form>
            </div>
            <div class="col-span-12">
                <FooterButtonAccent
                    type="submit"
                    form="form"
                    title="Upload Database"
                    :disabled="form.processing"
                    class="px-16"
                >
                    Upload Database
                </FooterButtonAccent>
            </div>
            <div class="col-span-12">
                <TableError :error="form.errors.csv" />
            </div>
        </div>
    </MainSection>
</template>
