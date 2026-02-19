<script setup lang="ts">
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import AuthLayout from "@/layouts/AuthLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { LoaderCircle } from "lucide-vue-next";

const form = useForm({
    password: "",
});

const submit = () => {
    form.post(route("password.confirm"), {
        onFinish: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <AuthLayout
        title="Confirm your password"
        description="This is a secure area of the application. Please confirm your password before continuing."
    >
        <Head title="Confirm password" />

        <form
            @submit.prevent="submit"
            id="form"
        >
            <div class="gap-y-6">
                <div class="grid gap-2">
                    <TableLabel
                        id="password"
                        name="Password"
                    />
                    <FormInput
                        v-model="form.password"
                        id="password"
                        type="password"
                        class="mt-1 block w-full"
                        required
                        autocomplete="current-password"
                        :disabled="form.processing"
                        autofocus
                    />
                    <TableError :message="form.errors.password" />
                </div>

                <div class="flex items-center">
                    <button
                        form="form"
                        type="submit"
                        class="flex h-7 cursor-pointer items-center justify-center gap-2 rounded bg-indigo-800 text-center hover:bg-indigo-700"
                        :disabled="form.processing"
                    >
                        <LoaderCircle
                            v-if="form.processing"
                            class="h-4 w-4 animate-spin"
                        />
                        <span>Confirm Password</span>
                    </button>
                </div>
            </div>
        </form>
    </AuthLayout>
</template>
