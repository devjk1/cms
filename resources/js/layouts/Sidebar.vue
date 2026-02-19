<script setup>
import { router } from "@inertiajs/vue3";
import SidebarLink from "@/layouts/SidebarLink.vue";
import LogoutMark from "@/components/svg/LogoutMark.vue";

const logout = () => {
    router.post(route("logout"));
};
</script>

<template>
    <div class="flex flex-col gap-y-12 p-1 overflow-y-auto mb-12">
        <div class="flex flex-col">
            <SidebarLink :href="route('pages.create')">
                Create Page
            </SidebarLink>
            <SidebarLink :href="route('pages.index')">
                Pages
            </SidebarLink>
            <SidebarLink :href="route('sources.index')">
                Sources
            </SidebarLink>
            <SidebarLink :href="route('authors.index')">
                Authors
            </SidebarLink>
            <SidebarLink :href="route('conferences.index')">
                Conferences
            </SidebarLink>
            <SidebarLink :href="route('editors.index')">
                Editors
            </SidebarLink>
            <SidebarLink :href="route('journals.index')">
                Journals
            </SidebarLink>
            <SidebarLink :href="route('locations.index')">
                Locations
            </SidebarLink>
            <SidebarLink :href="route('publishers.index')">
                Publishers
            </SidebarLink>
            <SidebarLink :href="route('tags.index')">
                Tags
            </SidebarLink>
        </div>

        <div class="flex flex-col">
            <SidebarLink :href="route('control-panel')">
                Control Panel
            </SidebarLink>
            <SidebarLink :href="route('about.create')">
                Edit About Page
            </SidebarLink>
            <SidebarLink :href="route('csvs.index')">
                Csvs
            </SidebarLink>
            <SidebarLink :href="route('import-transactions.index')">
                Imports
            </SidebarLink>
        </div>

        <div class="flex flex-col">
            <form
                v-if="$page.props.auth.user"
                @submit.prevent="logout"
            >
                <button
                    type="submit"
                    class="flex items-center w-full gap-2 px-6 py-2 cursor-pointer hover:bg-brand-hover focus:outline focus:outline-brand-outline"
                >
                    <span class="text-lg tracking-widest">Logout</span>
                    <LogoutMark class="size-5" />
                </button>
            </form>
        </div>
    </div>
</template>
