<script setup>
import AudioPlayer from "@/components/audio/AudioPlayer.vue";
import Citation from "@/components/citation/Citation.vue";
import DownloadMark from "@/components/svg/DownloadMark.vue";
import { useEditors } from "@/composables/editors.js";
import FooterSection from "@/layouts/FooterSection.vue";
import MainSection from "@/layouts/MainSection.vue";
import { Head, useForm } from "@inertiajs/vue3";
import { computed, ref, toRef } from "vue";
import FooterLink from "@/components/footer/FooterLink.vue";
import FooterButtonAccent from "@/components/footer/FooterButtonAccent.vue";
import Image from "@/components/image/Image.vue";
import ModalBackground from "@/components/modal/ModalBackground.vue";
import { useModals } from "@/composables/modals.js";
import ModalImage from "@/components/modal/ModalImage.vue";
import Modal from "@/components/modal/Modal.vue";
import ModalWithButtons from "@/components/modal/ModalWithButtons.vue";
import ModalText from "@/components/modal/ModalText.vue";
import ModalButton from "@/components/modal/ModalButton.vue";
import ModalLink from "@/components/modal/ModalLink.vue";

const { listItemEmptyLength, partListItemStartEndStyle } = useEditors();
const { showingModal, showingModal2, showModal, showModal2, hideModal, hideModal2 } = useModals();

const { citationColor, citationDuplicateColor } = useEditors(toRef(() => props.showDifferentCitationColors));
const props = defineProps({
    page: {
        type: Object,
        required: true,
    },
    showDifferentCitationColors: {
        type: Boolean,
        required: true,
    },
});
const formPublishPage = useForm({});
const formUnpublishPage = useForm({});
const submitPublishPageForm = () => {
    formPublishPage.patch(route("publish.pages", props.page.data));
};
const submitUnpublishPageForm = () => {
    formUnpublishPage.patch(route("unpublish.pages", props.page.data));
};

const published = computed(() => {
    return props.page.data.published_at ? "Published on " : "[Unpublished]";
});
const published_at = computed(() => {
    return props.page.data.published_at ? props.page.data.published_at : "";
});
// An empty list item = <p></p>
const showingImage = ref(null);
const showImage = (imageId) => {
    showingImage.value = imageId;
    showModal();
};
const externalLink = ref("");
const showNavigateToExternalLink = (href) => {
    externalLink.value = href;
    showModal2();
};
const hideNavigateToExternalLink = () => {
    externalLink.value = "";
    hideModal2();
};
</script>

<style>
.citation-color {
    color: v-bind("citationColor");
}
.citation-duplicate-color {
    color: v-bind("citationDuplicateColor");
}
</style>

<template>
    <Head>
        <title>{{ page.data.name }}</title>
        <meta
            v-if="page.data.seo"
            name="description"
            :content="page.data.seo"
        />
    </Head>

    <MainSection>
        <div class="grid grid-flow-row grid-cols-12 gap-4 font-serif tracking-widest mx-auto max-w-7xl">
            <div class="col-span-12 mb-6">
                <h1 class="text-3xl">
                    {{ page.data.name }}
                </h1>
                <div class="mt-2 italic">
                    {{ `written by ${page.data.user.name}` }}
                </div>
                <div class="mt-1 italic">
                    {{ `${published} ${published_at}` }}
                </div>
                <div class="mt-4 flex items-center gap-1">
                    <span v-if="page.data.tags.length" class="mr-4">Tags:</span>
                    <template v-for="tag in page.data.tags" :key="tag.id">
                        <span class="rounded bg-brand px-2">{{ tag.name }}</span>
                    </template>
                </div>
            </div>

            <template v-for="part in page.data.parts" :key="part.id">
                <template v-if="part.partType.name === 'default'">
                    <div class="col-span-12">
                        <div
                            v-html="part.text"
                            class="editor"
                        ></div>
                    </div>
                </template>

                <template v-else-if="part.partType.name === 'list'">
                    <div class="editor col-span-12">
                        <ul class="grid grid-cols-12 gap-4">
                            <template v-for="list in part.partLists" :key="list.id">
                                <template v-for="listItem in list.partListItems" :key="listItem.id">
                                    <li
                                        v-if="listItem.text && listItem.text.length > listItemEmptyLength"
                                        v-html="listItem.text"
                                        :style="partListItemStartEndStyle(list.position, listItem.position, part.partLists.length)"
                                    ></li>
                                </template>
                            </template>
                        </ul>
                    </div>
                </template>

                <template v-else-if="part.partType.name === 'audio'">
                    <div class="col-span-12 grid grid-cols-12 gap-2">
                        <template v-for="audio in part.audios" :key="audio.id">
                            <div class="col-span-12 -mb-2">
                                {{ audio.name }}
                            </div>
                            <div
                                v-if="$page.props.auth.roles.includes('Super Admin') || $page.props.auth.roles.includes('Admin')"
                                class="col-span-8"
                            >
                                <AudioPlayer
                                    :title="audio.name"
                                    :path="route('download.audios', { id: audio.id })"
                                />
                            </div>
                            <div class="col-span-4 self-center">
                                <a
                                    v-if="audio.path"
                                    :href="route('download.audios', { id: audio.id })"
                                >
                                    <DownloadMark class="size-7" />
                                </a>
                                <DownloadMark
                                    v-else
                                    class="size-7"
                                />
                            </div>
                        </template>
                    </div>
                </template>

                <template v-else-if="part.partType.name === 'pdf'">
                    <div class="col-span-12 grid grid-cols-12 gap-2">
                        <template v-for="pdf in part.pdfs" :key="pdf.id">
                            <div class="col-span-12 -mb-2">
                                {{ pdf.name }}
                            </div>
                            <div class="col-span-4 self-center">
                                <a
                                    v-if="pdf.path"
                                    :href="route('download.pdfs', { id: pdf.id })"
                                >
                                    <DownloadMark class="size-7" />
                                </a>
                                <DownloadMark
                                    v-else
                                    class="size-7"
                                />
                            </div>
                        </template>
                    </div>
                </template>

                <template v-else-if="part.partType.name === 'image'">
                    <div class="col-span-12 grid grid-cols-12 gap-2">
                        <template v-for="image in part.images" :key="image.id">
<!--                            <div class="col-span-12 -mb-2">-->
<!--                                {{ image.name }}-->
<!--                            </div>-->
<!--                            <div class="col-span-4 self-center">-->
<!--                                <a-->
<!--                                    v-if="image.path"-->
<!--                                    :href="route('download.images', { id: image.id })"-->
<!--                                >-->
<!--                                    <DownloadMark class="size-7" />-->
<!--                                </a>-->
<!--                                <DownloadMark-->
<!--                                    v-else-->
<!--                                    class="size-7"-->
<!--                                />-->
<!--                            </div>-->
                            <div class="col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-3">
                                <div
                                    :title="image.name"
                                    class="truncate cursor-default"
                                >
                                    {{ image.name }}
                                </div>
                                <Image
                                    @click="showImage(image.id)"
                                    :alt="image.alt"
                                    :src="image.url"
                                    :title="image.name"
                                />
                                <ModalImage
                                    v-show="showingModal && image.id === showingImage"
                                    @click="hideModal"
                                    :alt="image.alt"
                                    :src="image.url"
                                />
                            </div>
                        </template>
                    </div>
                </template>

                <template v-else-if="part.partType.name === 'figure'">
                    <div class="col-span-12 grid grid-cols-12 gap-2">
                        <template v-for="image in part.images" :key="image.key">
                            <div class="col-span-12 justify-self-center">
                                <div
                                    :title="image.name"
                                    class="truncate cursor-default"
                                >
                                    {{ image.name }}
                                </div>
                            </div>
                            <div class="col-span-12 justify-self-center">
                                <Image
                                    @click="showImage(image.id)"
                                    :alt="image.alt"
                                    :src="image.url"
                                    :title="image.name"
                                    size="lg"
                                />
                                <ModalImage
                                    v-show="showingModal && image.id === showingImage"
                                    @click="hideModal"
                                    :alt="image.alt"
                                    :src="image.url"
                                />
                            </div>
                            <div class="col-span-12 justify-self-center">
                                <div
                                    v-html="image.legend"
                                    class="editor"
                                ></div>
                            </div>
                        </template>
                    </div>
                </template>
            </template>

            <div class="col-span-12 mt-6 grid grid-cols-12 font-mono">
                <template v-for="citation in page.data.citations" :key="citation.id">
                    <Citation
                        :citation="citation"
                        @navigate-to-external-link="showNavigateToExternalLink($event)"
                    />
                </template>
            </div>
        </div>

        <ModalBackground
            v-show="showingModal"
            @click="hideModal"
        />
        <Modal
            v-show="showingModal2"
            @cancel="hideNavigateToExternalLink"
        >
            <ModalWithButtons>
                <ModalText>Are you sure you want to navigate away to</ModalText>
                <ModalText class="tracking-widest font-semibold">{{ externalLink }}</ModalText>
                <template #buttons>
                    <ModalButton
                        @click="hideNavigateToExternalLink"
                        status="cancel"
                    >
                        Cancel
                    </ModalButton>
                    <ModalLink
                        target="_blank"
                        rel="noopener noreferrer"
                        :href="externalLink"
                    >
                        Confirm
                    </ModalLink>
                </template>
            </ModalWithButtons>
        </Modal>
    </MainSection>

    <FooterSection v-if="$page.props.auth.roles.length">
        <div class="flex items-end justify-between">
            <FooterLink
                :href="route('pages.edit', page.data)"
            >
                Edit
            </FooterLink>
            <template v-if="!page.data.published_at">
                <form @submit.prevent="submitPublishPageForm">
                    <FooterButtonAccent
                        type="submit"
                        :disabled="formPublishPage.processing || formUnpublishPage.processing"
                        class="px-16"
                    >
                        Publish
                    </FooterButtonAccent>
                </form>
            </template>
            <template v-if="page.data.published_at">
                <form @submit.prevent="submitUnpublishPageForm">
                    <FooterButtonAccent
                        type="submit"
                        :disabled="formPublishPage.processing || formUnpublishPage.processing"
                        class="px-16"
                    >
                        Unpublish
                    </FooterButtonAccent>
                </form>
            </template>
        </div>
    </FooterSection>
</template>
