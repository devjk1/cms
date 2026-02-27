<script setup>
import { LoaderCircle } from "lucide-vue-next";
import { useConferences } from "@/composables/conferences.js";
import { useJournals } from "@/composables/journals.js";
import { useSources } from "@/composables/sources.js";
import {
    searchAudios,
    searchAuthors,
    searchConferences,
    searchCountries,
    searchEditors,
    searchImages,
    searchJournals,
    searchLocations,
    searchPdfs,
    searchPublishers,
    searchSources,
    searchStates,
    searchTags,
} from "@/queries/queries.js";
import { computed, ref } from "vue";
import XMark from "@/components/svg/XMark.vue";
import InputBase from "@/components/input/InputBase.vue";
import ButtonOption from "@/components/button/ButtonOption.vue";
import debounce from "lodash-es/debounce";
const { sourceExtraDetails } = useSources();
const { conferenceExtraDetails } = useConferences();
const { journalExtraDetails } = useJournals();
// TODO selecting a source does not update $event.target.value, stale search results
const props = defineProps({
    authorPosition: {
        type: Number,
        required: false,
    },
    editorPosition: {
        type: Number,
        required: false,
    },
    audioPosition: {
        type: Number,
        required: false,
    },
    pdfPosition: {
        type: Number,
        required: false,
    },
    imagePosition: {
        type: Number,
        required: false,
    },
    type: {
        type: String,
        required: false,
    },
    id: {
        type: String,
        required: true,
    },
    resetButton: {
        type: Boolean,
        required: false,
    },
    placeholder: {
        type: String,
        required: false,
    },
    disabled: {
        type: [Boolean, Number],
        required: false,
    },
    debounceDelay: {
        type: Number,
        required: false,
        default: 0,
    },
});
const emit = defineEmits([
    "setSource",
    "setTag",
    "setAuthor",
    "setBookEditor",
    "setPublisher",
    "setConference",
    "setJournal",
    "setAudio",
    "setPdf",
    "setImage",
    "setLocation",
    "setState",
    "setCountry",
]);

const model = defineModel();
const data = ref([]);
const showingData = ref(false);
const loading = ref(false);
const setModel = (name) => model.value = name;
const searchInputDropdownId = computed(() => {
    return `${props.id}-dropdown`;
});
const setData = async (search) => {
    if (search) {
        try {
            if (props.type === "sources") {
                loading.value = true;
                data.value = await searchSources(search);
                loading.value = false;
            }
            else if (props.type === "tags") {
                loading.value = true;
                data.value = await searchTags(search);
                loading.value = false;
            }
            else if (props.type === "authors") {
                loading.value = true;
                data.value = await searchAuthors(search);
                loading.value = false;
            }
            else if (props.type === "editors") {
                loading.value = true;
                data.value = await searchEditors(search);
                loading.value = false;
            }
            else if (props.type === "publishers") {
                loading.value = true;
                data.value = await searchPublishers(search);
                loading.value = false;
            }
            else if (props.type === "conferences") {
                loading.value = true;
                data.value = await searchConferences(search);
                loading.value = false;
            }
            else if (props.type === "journals") {
                loading.value = true;
                data.value = await searchJournals(search);
                loading.value = false;
            }
            else if (props.type === "audios") {
                loading.value = true;
                data.value = await searchAudios(search);
                loading.value = false;
            }
            else if (props.type === "pdfs") {
                loading.value = true;
                data.value = await searchPdfs(search);
                loading.value = false;
            }
            else if (props.type === "images") {
                loading.value = true;
                data.value = await searchImages(search);
                loading.value = false;
            }
            else if (props.type === "locations") {
                loading.value = true;
                data.value = await searchLocations(search);
                loading.value = false;
            }
            else if (props.type === "states") {
                loading.value = true;
                data.value = await searchStates(search);
                loading.value = false;
            }
            else if (props.type === "countries") {
                loading.value = true;
                data.value = await searchCountries(search);
                loading.value = false;
            }
            showingData.value = true;
        } catch (error) {
            // console.log(error);
        }
    } else {
        data.value = [];
        showingData.value = false;
    }
};
const setAuthor = (author) => {
    emit("setAuthor", author);
    hideData();
};
const setBookEditor = (editor) => {
    emit("setBookEditor", editor);
    hideData();
};
const setTag = (tag) => {
    setModel(tag.name);
    emit("setTag", tag);
    hideData();
};
const setPublisher = (publisher) => {
    emit("setPublisher", publisher);
    hideData();
};
const setConference = (conference) => {
    emit("setConference", conference);
    hideData();
};
const setJournal = (journal) => {
    emit("setJournal", journal);
    hideData();
};
const setSource = (source) => {
    emit("setSource", source);
    hideData();
};
const setAudio = (editorPosition, audioPosition, audio) => {
    emit("setAudio", editorPosition, audioPosition, audio);
    hideData();
};
const setPdf = (editorPosition, pdfPosition, pdf) => {
    emit("setPdf", editorPosition, pdfPosition, pdf);
    hideData();
};
const setImage = (editorPosition, imagePosition, image) => {
    emit("setImage", editorPosition, imagePosition, image);
    hideData();
};
const setLocation = (location) => {
    emit("setLocation", location);
    hideData();
};
const setState = (state) => {
    emit("setState", state);
    hideData();
};
const setCountry = (country) => {
    emit("setCountry", country);
    hideData();
};
const hideData = () => {
    showingData.value = false;
};
const showData = () => {
    showingData.value = true;
};
const nameLabel = (person) => {
    let label = person.last_name;
    if (person.first_name) label = `${label}, ${person.first_name}`;
    if (person.middle_name) label = `${label} ${person.middle_name}`;
    return label;
};
const searchLocationsLabel = (location) => {
    let result = "";
    if (location.city) {
        result += location.city.name;
        result += ", ";
    }
    if (location.state) {
        result += location.state.name;
        result += ", ";
    }
    result += location.country.name;
    return result;
};
const searchStatesLabel = (state) => {
    return state.name;
};
const searchCountriesLabel = (country) => {
    return country.name;
};
const onInput = debounce((data) => {
    setData(data)
}, props.debounceDelay);
</script>

<template>
    <div class="relative">
        <InputBase
            v-model="model"
            @input="onInput($event.target.value)"
            @focus="showData"
            :id="id"
            :disabled="!!disabled"
            :placeholder="placeholder"
            :class="[!!disabled ? 'bg-brand-disabled' : '']"
        />
        <button
            v-show="resetButton && !loading"
            @click="setTag('')"
            :disabled="disabled"
            class="absolute inset-y-0 right-0 mr-1 cursor-pointer"
        >
            <XMark class="size-4" />
        </button>
        <LoaderCircle
            v-show="loading"
            class="absolute inset-y-0 right-0 mr-1 mt-1 cursor-pointer h-5 w-5 animate-spin"
        />

        <div
            v-show="showingData"
            v-clickout="{ except: [id], handle: hideData }"
            :id="searchInputDropdownId"
            class="absolute z-50 w-full"
        >
            <template v-if="type === 'audios'">
                <ButtonOption
                    v-for="audio in data"
                    :key="audio.id"
                    @click="setAudio(editorPosition, audioPosition, audio)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ audio.name }}
                </ButtonOption>
            </template>
            <template v-if="type === 'authors'">
                <ButtonOption
                    v-for="author in data"
                    :key="author.id"
                    @click="setAuthor(author)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ nameLabel(author) }}
                </ButtonOption>
            </template>
            <template v-if="type === 'editors'">
                <ButtonOption
                    v-for="editor in data"
                    :key="editor.id"
                    @click="setBookEditor(editor)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ nameLabel(editor) }}
                </ButtonOption>
            </template>
            <template v-if="type === 'tags'">
                <ButtonOption
                    v-for="tag in data"
                    :key="tag.id"
                    @click="setTag(tag)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ tag.name }}
                </ButtonOption>
            </template>
            <template v-if="type === 'pdfs'">
                <ButtonOption
                    v-for="pdf in data"
                    :key="pdf.id"
                    @click="setPdf(editorPosition, pdfPosition, pdf)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ pdf.name }}
                </ButtonOption>
            </template>
            <template v-if="type === 'images'">
                <ButtonOption
                    v-for="image in data"
                    :key="image.id"
                    @click="setImage(editorPosition, imagePosition, image)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ image.name }}
                </ButtonOption>
            </template>
            <template v-if="type === 'publishers'">
                <ButtonOption
                    v-for="publisher in data"
                    :key="publisher.id"
                    @click="setPublisher(publisher)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ publisher.name }}
                </ButtonOption>
            </template>
            <template v-if="type === 'conferences'">
                <ButtonOption
                    v-for="conference in data"
                    :key="conference.id"
                    @click="setConference(conference)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ conference.name }}
                    <span class="ml-2 italic">{{ conferenceExtraDetails(conference) }}</span>
                </ButtonOption>
            </template>
            <template v-if="type === 'journals'">
                <ButtonOption
                    v-for="journal in data"
                    :key="journal.id"
                    @click="setJournal(journal)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ journal.name }}
                    <span class="ml-2 italic">{{ journalExtraDetails(journal) }}</span>
                </ButtonOption>
            </template>
            <template v-if="type === 'sources'">
                <ButtonOption
                    v-for="source in data"
                    :key="source.id"
                    @click="setSource(source)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ source.name }}
                    <span class="ml-2 italic">{{ sourceExtraDetails(source) }}</span>
                </ButtonOption>
            </template>
            <template v-if="type === 'locations'">
                <ButtonOption
                    v-for="location in data"
                    :key="location.id"
                    @click="setLocation(location)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ searchLocationsLabel(location) }}
                </ButtonOption>
            </template>
            <template v-if="type === 'states'">
                <ButtonOption
                    v-for="state in data"
                    :key="state.id"
                    @click="setState(state)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ searchStatesLabel(state) }}
                </ButtonOption>
            </template>
            <template v-if="type === 'countries'">
                <ButtonOption
                    v-for="country in data"
                    :key="country.id"
                    @click="setCountry(country)"
                    type="button"
                    :disabled="disabled"
                >
                    {{ searchCountriesLabel(country) }}
                </ButtonOption>
            </template>
        </div>
    </div>
</template>
