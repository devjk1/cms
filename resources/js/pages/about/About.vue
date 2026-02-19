<script setup>
import { Head } from "@inertiajs/vue3";
import MainSection from "@/layouts/MainSection.vue";
import PageHeader from "@/components/PageHeader.vue";
import Image from "@/components/image/Image.vue";

const props = defineProps({
    about: {
        type: [Object, null],
        required: true,
    },
});
</script>

<template>
    <Head>
        <title>About</title>
    </Head>

    <MainSection>
        <div class="grid grid-flow-row grid-cols-12 gap-4 font-serif tracking-widest mx-auto max-w-7xl">
            <template v-if="about">
                <PageHeader class="col-span-12">
                    <div>
                        {{ about.data.name }}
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
            </template>

            <template v-else>
                <PageHeader class="col-span-12">
                    <div class="font-normal">
                        Page under Construction
                    </div>
                </PageHeader>
            </template>
        </div>
    </MainSection>
</template>
