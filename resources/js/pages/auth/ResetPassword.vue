<script setup lang="ts">
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import AuthLayout from "@/layouts/AuthLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { LoaderCircle } from "lucide-vue-next";

interface Props {
    token: string;
    email: string;
}

const props = defineProps<Props>();

const form = useForm({
    token: props.token,
    email: props.email,
    password: "",
    password_confirmation: "",
});

const submit = () => {
    form.post(route("password.store"), {
        onFinish: () => {
            form.reset("password", "password_confirmation");
        },
    });
};
</script>

<template>
    <AuthLayout
        title="Reset password"
        description="Please enter your new password below"
    >
        <Head title="Reset password" />

        <form @submit.prevent="submit">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <TableLabel
                        id="email"
                        name="Email"
                    />
                    <FormInput
                        v-model="form.email"
                        id="Email"
                        type="email"
                        autocomplete="email"
                        class="mt-1 block w-full"
                        readonly
                        :disabled="form.processing"
                    />
                    <TableError
                        :error="form.errors.email"
                        class="mt-2"
                    />
                </div>

                <div class="grid gap-2">
                    <TableLabel
                        id="password"
                        name="Password"
                    />
                    <FormInput
                        v-model="form.password"
                        id="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Password"
                        class="mt-1 block w-full"
                        autofocus
                        :disabled="form.processing"
                    />
                    <TableError :error="form.errors.password" />
                </div>

                <div class="grid gap-2">
                    <TableLabel
                        id="password_confirmation"
                        name="Confirm Password"
                    />
                    <FormInput
                        v-model="form.password_confirmation"
                        id="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        class="mt-1 block w-full"
                        placeholder="Confirm password"
                        :disabled="form.processing"
                    />
                    <TableError :error="form.errors.password_confirmation" />
                </div>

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
                    Reset password
                </button>
            </div>
        </form>
    </AuthLayout>
</template>
