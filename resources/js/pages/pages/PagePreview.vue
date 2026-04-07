<script setup>
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import DownloadMark from "@/components/svg/DownloadMark.vue";
import Image from "@/components/image/Image.vue";
import AudioPlayer from "@/components/audio/AudioPlayer.vue";
import { useEditors } from "@/composables/editors.js";
import CitationPreview from "@/components/citation/CitationPreview.vue";

const { listItemEmptyLength, partListItemStartEndStyle } = useEditors();

const props = defineProps({
    name: {
        type: String,
    },
    editors: {
        type: Array,
        required: true,
    },
    citations: {
        type: Array,
        required: true,
    },
    tags: {
        type: Array,
        required: true,
    },
});
const page = usePage();
const user = computed(() => page.props.auth.user.data.name);
</script>

<template>
    <div class="grid grid-flow-row grid-cols-12 gap-4 font-serif tracking-widest mx-auto max-w-7xl">
        <div class="col-span-12 mb-6">
            <h1 class="text-3xl">
                {{ name }}
            </h1>
            <div class="mt-2 italic">
                written by {{ user }}
            </div>
            <div class="mt-1 italic">
                Published on ...
            </div>
            <div class="mt-4 flex items-center gap-1">
                <span v-if="tags.length" class="mr-4">Tags:</span>
                <template v-for="tag in tags" :key="tag.id">
                    <span class="rounded bg-brand px-2">{{ tag.name }}</span>
                </template>
            </div>
        </div>

        <template v-for="part in editors" :key="part.key">
            <template v-if="part.type === 'default'">
                <div class="col-span-12">
                    <div
                        v-html="part.text"
                        class="editor"
                    ></div>
                </div>
            </template>

            <template v-else-if="part.type === 'list'">
                <div class="editor col-span-12">
                    <ul class="grid grid-cols-12 gap-4">
                        <template v-for="list in part.partLists" :key="list.key">
                            <template v-for="listItem in list.partListItems" :key="listItem.key">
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

            <template v-else-if="part.type === 'audio'">
                <div class="col-span-12 grid grid-cols-12 gap-2">
                    <template v-for="audio in part.audios" :key="audio.key">
                        <div class="col-span-12 -mb-2">
                            <span>{{ audio.name }}</span>
                            <DownloadMark class="size-7 inline ml-2" />
                        </div>
                        <div class="col-span-12">
                            <AudioPlayer
                                :title="audio.name"
                            />
                        </div>
                    </template>
                </div>
            </template>

            <template v-else-if="part.type === 'pdf'">
                <div class="col-span-12 grid grid-cols-12 gap-2">
                    <template v-for="pdf in part.pdfs" :key="pdf.key">
                        <div class="col-span-12 justify-self-center">
                            <span>{{ pdf.name }}</span>
                            <DownloadMark class="size-7 inline ml-2" />
                        </div>
                        <div class="col-span-12 justify-self-center">
                            <object type="application/pdf"
                                    width="425px"
                                    height="580px"
                                    class="outline outline-brand-border"
                            />
                        </div>
                    </template>
                </div>
            </template>

            <template v-else-if="part.type === 'image'">
                <div class="col-span-12 grid grid-cols-12 gap-2">
                    <template v-for="image in part.images" :key="image.key">
                        <div class="col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-2">
                            <div
                                :title="image.name"
                                class="truncate cursor-default"
                            >
                                {{ image.name }}
                            </div>
                            <Image
                                :alt="image.alt"
                                :src="image.url ? image.url : image.previewUrl"
                                :title="image.name"
                                class="outline outline-brand-border"
                            />
                        </div>
                    </template>
                </div>
            </template>

            <template v-else-if="part.type === 'figure'">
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
                                :alt="image.alt"
                                :src="image.url ? image.url : image.previewUrl"
                                :title="image.name"
                                size="lg"
                                class="outline outline-brand-border"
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
            <template v-for="citation in citations" :key="citation.id">
                <CitationPreview
                    :citation="citation"
                />
            </template>
        </div>
    </div>
</template>
