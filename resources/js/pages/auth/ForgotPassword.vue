<script setup lang="ts">
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import AuthLayout from "@/layouts/AuthLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { LoaderCircle } from "lucide-vue-next";

defineProps<{
    status?: string;
}>();

const form = useForm({
    email: "",
});

const submit = () => {
    form.post(route("password.email"));
};
</script>

<template>
    <AuthLayout
        title="Forgot password"
        description="Enter your email to receive a password reset link"
    >
        <Head title="Forgot password" />

        <div
            v-if="status"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            {{ status }}
        </div>

        <div class="gap-y-6">
            <form
                @submit.prevent="submit"
                id="form"
            >
                <div class="grid gap-2">
                    <TableLabel
                        id="email"
                        name="Email address"
                    />
                    <FormInput
                        v-model="form.email"
                        id="email"
                        type="email"
                        autocomplete="off"
                        autofocus
                        placeholder="email@example.com"
                        :disabled="form.processing"
                    />
                    <TableError :error="form.errors.email" />
                </div>

                <div class="my-6 flex items-center justify-start">
                    <button
                        form="form"
                        type="submit"
                        class="flex h-7 w-full cursor-pointer items-center justify-center gap-2 rounded bg-brand-accent text-center hover:bg-brand-accent-hover"
                        :disabled="form.processing"
                    >
                        <LoaderCircle
                            v-if="form.processing"
                            class="h-4 w-4 animate-spin"
                        />
                        <span>Email password reset link</span>
                    </button>
                </div>
            </form>

            <div class="flex justify-center gap-x-1 text-center text-sm text-muted-foreground">
                <span>Or, return to</span>
                <Link
                    :href="route('login')"
                    class="underline"
                >
                    Log in
                </Link>
            </div>
        </div>
    </AuthLayout>
</template>
