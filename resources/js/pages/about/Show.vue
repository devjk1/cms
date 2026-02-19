<script setup>
import { Head, useForm } from "@inertiajs/vue3";
import MainSection from "@/layouts/MainSection.vue";
import PageHeader from "@/components/PageHeader.vue";
import Image from "@/components/image/Image.vue";
import FooterSection from "@/layouts/FooterSection.vue";
import FooterLink from "@/components/footer/FooterLink.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";

const props = defineProps({
    about: {
        type: [Object, null],
        required: true,
    },
});
const formPublishAbout = useForm({});
const formUnpublishAbout = useForm({});
const submitPublishAboutForm = () => {
    formPublishAbout.patch(route("publish.about", props.about.data));
};
const submitUnpublishAboutForm = () => {
    formUnpublishAbout.patch(route("unpublish.about", props.about.data));
};
</script>

<template>
    <Head>
        <title>About Show</title>
    </Head>

    <MainSection>
        <div class="grid grid-flow-row grid-cols-12 gap-4 font-serif tracking-widest mx-auto max-w-7xl">
            <PageHeader class="col-span-12">
                <div>
                    {{ about.data.name }} (Preview)
                </div>
                <div class="mt-1 text-base font-normal">
                    {{ about.data.published_at ?? "Unpublished" }}
                </div>
            </PageHeader>

            <template v-for="part in about.data.parts" :key="part.id">
                <template v-if="part.partType.name === 'default'">
                    <div class="col-span-12">
                        <div
                            v-html="part.text"
                            class="prose max-w-none indent-12"
                        ></div>
                    </div>
                </template>

                <template v-if="part.partType.name === 'contact'">
                    <div class="col-span-12">
                        <Image
                            :src="part.contact.url"
                            :title="part.contact.name"
                            :alt="part.contact.alt"
                        />
                        <div class="mt-1">
                            {{ part.contact.name }}
                        </div>
                        <div class="mt-1">
                            {{ part.contact.title }}
                        </div>
                        <div class="mt-1">
                            {{ part.contact.email }}
                        </div>
                        <div
                            v-html="part.text"
                            class="prose max-w-none mt-4"
                        ></div>
                    </div>
                </template>
            </template>
        </div>
    </MainSection>

    <FooterSection>
        <div class="flex items-end justify-between">
            <FooterLink
                :href="route('about.edit', about.data)"
            >
                Edit
            </FooterLink>

            <template v-if="!about.data.published_at">
                <form @submit.prevent="submitPublishAboutForm">
                    <FooterButtonAccent
                        type="submit"
                        :disabled="formPublishAbout.processing || formUnpublishAbout.processing"
                        class="px-16"
                    >
                        Publish
                    </FooterButtonAccent>
                </form>
            </template>
            <template v-if="about.data.published_at">
                <form @submit.prevent="submitUnpublishAboutForm">
                    <FooterButtonAccent
                        type="submit"
                        :disabled="formPublishAbout.processing || formUnpublishAbout.processing"
                        class="px-16"
                    >
                        Unpublish
                    </FooterButtonAccent>
                </form>
            </template>
        </div>
    </FooterSection>
</template>
