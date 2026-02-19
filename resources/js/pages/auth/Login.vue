<script setup lang="ts">
import FormCheckbox from "@/components/form/FormCheckbox.vue";
import FormInput from "@/components/form/FormInput.vue";
import TableError from "@/components/table/TableError.vue";
import TableLabel from "@/components/table/TableLabel.vue";
import AuthLayout from "@/layouts/AuthLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { LoaderCircle } from "lucide-vue-next";

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <AuthLayout
        title="Log in to your account"
        description="Enter your email and password below to log in"
    >
        <Head title="Log in" />

        <div
            v-if="status"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            {{ status }}
        </div>

        <form
            @submit.prevent="submit"
            id="form"
            class="flex flex-col gap-6"
        >
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <TableLabel
                        id="email"
                        name="Email address"
                    />
                    <FormInput
                        v-model="form.email"
                        id="email"
                        type="email"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="email"
                        placeholder="email@example.com"
                        :disabled="form.processing"
                    />
                    <TableError :error="form.errors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <TableLabel
                            id="password"
                            name="Password"
                        />
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-xs underline"
                            :tabindex="5"
                        >
                            Forgot password?
                        </Link>
                    </div>
                    <FormInput
                        v-model="form.password"
                        id="password"
                        type="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        placeholder="Password"
                        :disabled="form.processing"
                    />
                    <TableError :message="form.errors.password" />
                </div>

                <div class="flex items-center gap-2">
                    <FormCheckbox
                        name="remember"
                        v-model="form.remember"
                        :tabindex="3"
                    />
                    <span>Remember me</span>
                </div>

                <button
                    form="form"
                    type="submit"
                    class="flex h-7 cursor-pointer items-center justify-center gap-2 rounded bg-brand-accent text-center hover:bg-brand-accent-hover"
                    :tabindex="4"
                    :disabled="form.processing"
                >
                    <LoaderCircle
                        v-if="form.processing"
                        class="h-4 w-4 animate-spin"
                    />
                    <span>Log in</span>
                </button>
            </div>
        </form>
    </AuthLayout>
</template>
