<script setup lang="ts">
import AuthLayout from "@/layouts/AuthLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { LoaderCircle } from "lucide-vue-next";

defineProps<{
    status?: string;
}>();

const form = useForm({});

const submit = () => {
    form.post(route("verification.send"));
};
</script>

<template>
    <AuthLayout
        title="Verify email"
        description="Please verify your email address by clicking on the link we just emailed to you."
    >
        <Head title="Email verification" />

        <div
            v-if="status === 'verification-link-sent'"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            A new verification link has been sent to the email address you provided during registration.
        </div>

        <form
            @submit.prevent="submit"
            id="form"
            class="space-y-6 text-center"
        >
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
                <span>Resend verification email</span>
            </button>

            <Link
                :href="route('logout')"
                method="post"
                as="button"
                class="mx-auto block text-sm"
            >
                Log out
            </Link>
        </form>
    </AuthLayout>
</template>
