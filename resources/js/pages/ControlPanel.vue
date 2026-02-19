<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import MainSection from "@/layouts/MainSection.vue";
import TableError from "@/components/table/TableError.vue";
import PageHeader from "@/components/PageHeader.vue";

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
                <Link
                    :href="route('audios.index')"
                >
                    Manage Audios
                </Link>
            </div>
            <div class="col-span-12">
                <Link
                    :href="route('images.index')"
                >
                    Manage Images
                </Link>
            </div>
            <div class="col-span-12">
                <Link
                    :href="route('pdfs.index')"
                >
                    Manage PDFs
                </Link>
            </div>
            <div class="col-span-12">
                <Link
                    :href="route('contacts.index')"
                >
                    Manage Contacts
                </Link>
            </div>
            <div class="col-span-12">
                <a
                    :href="route('db.export')"
                    class="cursor-pointer whitespace-nowrap hover:bg-form-btn-hover"
                >
                    Export Database
                </a>
            </div>

            <div class="col-span-2">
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
            <div class="col-span-10">
                <button
                    type="submit"
                    form="form"
                    :disabled="form.processing"
                    class="cursor-pointer px-4 py-2 whitespace-nowrap hover:bg-form-btn-hover"
                >
                    Upload Database
                </button>
            </div>
            <div class="col-span-12">
                <TableError :error="form.errors.csv" />
            </div>
        </div>
    </MainSection>
</template>
