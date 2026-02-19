<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { computed } from "vue";
import AppLogoMark from "@/components/svg/AppLogoMark.vue";

const page = usePage();
const appName = computed(() => page.props.name);
</script>

<template>
    <div class="relative mx-auto h-16 w-full border-b">
        <div class="flex h-full items-center justify-between mx-6">
            <div class="">
                <Link
                    :href="route('home')"
                    class="flex items-center gap-2 p-1 text-xl font-bold whitespace-nowrap focus:outline focus:outline-brand-outline"
                >
                    <AppLogoMark class="size-6" />
                    <span>
                        {{ appName }}
                    </span>
                </Link>
            </div>

            <div class="flex items-center gap-12">
                <Link
                    :href="route('about')"
                >
                    About
                </Link>
                <Link
                    v-if="!$page.props.auth.user"
                    :href="route('login')"
                >
                    Login
                </Link>
            </div>
        </div>
    </div>
</template>
