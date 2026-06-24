<script setup>
import { useSourceTypes } from "@/composables/sourceTypes.js";
import { computed } from "vue";
import { useCitations } from "@/composables/citations.js";
import CitationExternalLinkButton from "@/components/citation/CitationExternalLinkButton.vue";

const {
    bookSourceTypeId,
    conferencePresentationSourceTypeId,
    conferenceProceedingsSourceTypeId,
    courseSourceTypeId,
    datasetSourceTypeId,
    govtDocSourceTypeId,
    handbookSourceTypeId,
    lectureSourceTypeId,
    legalSourceTypeId,
    newsSourceTypeId,
    onlineVideoSourceTypeId,
    patentSourceTypeId,
    periodicalSourceTypeId,
    reportSourceTypeId,
    softwareSourceTypeId,
    standardSourceTypeId,
    thesisSourceTypeId,
    unpublishedSourceTypeId,
    websiteSourceTypeId,
} = useSourceTypes();
const { getCitation } = useCitations();
const props = defineProps({
    citation: {
        type: Object,
        required: true,
    },
});
const emit = defineEmits([
    "navigateToExternalLink",
]);
const navigateToExternalLink = (href) => {
    emit("navigateToExternalLink", href);
};
const sourceTypeId = props.citation.source.sourceType.id;
const citationData = getCitation(props.citation, sourceTypeId);

const afterSourceSection = citationData.afterSourceSection;
const authorSection = citationData.authorSection;
const beforeConferenceSection = citationData.beforeConferenceSection;
const beforeSourceSection = citationData.beforeSourceSection;
const chapterSection = citationData.chapterSection;
const citationDetailsSection = citationData.citationDetailsSection;
const conferenceDateSection = citationData.conferenceDateSection;
const conferenceSection = citationData.conferenceSection;
const journalSection = citationData.journalSection;
const languageSection = citationData.languageSection;
const locationSection = citationData.locationSection;
const publishedDateSection = citationData.publishedDateSection;
const publisherSection = citationData.publisherSection;
const sourceExtendedSection = citationData.sourceExtendedSection;
const sourceSection = citationData.sourceSection;
const thesisSection = citationData.thesisSection;

const endSection = citationData.endSection;
const beforeAccessedUrlSection = citationData.beforeAccessedUrlSection;
const accessedUrl = citationData.accessedUrl;
const beforeArchivedUrlSection = citationData.beforeArchivedUrlSection;
const archivedUrl = citationData.archivedUrl;

const sourceSectionStyle = computed(() => ({
    italic: [
        bookSourceTypeId,
        handbookSourceTypeId,
        legalSourceTypeId,
        onlineVideoSourceTypeId,
        softwareSourceTypeId,
        standardSourceTypeId,
        govtDocSourceTypeId,
    ].includes(sourceTypeId),
}));
const journalSectionStyle = computed(() => ({
    italic: [periodicalSourceTypeId].includes(sourceTypeId),
}));
const conferenceSectionStyle = computed(() => ({
    italic: [conferenceProceedingsSourceTypeId].includes(sourceTypeId),
}));
const publisherSectionStyle = computed(() => ({
    italic: [newsSourceTypeId].includes(sourceTypeId),
}));
const citationNumber = computed(() => {
    return `[${props.citation.position + 1}]`;
});
</script>

<template>
    <div class="col-span-1">
        {{ citationNumber }}
    </div>
    <div class="col-span-11">
        <template v-if="[bookSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ chapterSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ languageSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[conferencePresentationSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ beforeConferenceSection }}</span>
            <span :class="conferenceSectionStyle">{{ conferenceSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ conferenceDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[conferenceProceedingsSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ beforeConferenceSection }}</span>
            <span :class="conferenceSectionStyle">{{ conferenceSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ conferenceDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[courseSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[datasetSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[handbookSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[lectureSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[legalSourceTypeId].includes(sourceTypeId)">
            <span>{{ chapterSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
        </template>
        <template v-if="[newsSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[onlineVideoSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[patentSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ languageSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[periodicalSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span :class="journalSectionStyle">{{ journalSection }}</span>
            <span>{{ languageSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[reportSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ chapterSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[softwareSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[standardSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[thesisSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ thesisSection }}</span>
            <span>{{ locationSection }}</span>
            <span :class="publisherSectionStyle">{{ publisherSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[govtDocSourceTypeId].includes(sourceTypeId)">
            <span :class="journalSectionStyle">{{ journalSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[unpublishedSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ afterSourceSection }}</span>
            <span :class="journalSectionStyle">{{ journalSection }}</span>
            <span>{{ sourceExtendedSection }}</span>
            <span>{{ publishedDateSection }}</span>
            <span>{{ citationDetailsSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
        <template v-if="[websiteSourceTypeId].includes(sourceTypeId)">
            <span>{{ authorSection }}</span>
            <span>{{ chapterSection }}</span>
            <span>{{ beforeSourceSection }}</span>
            <span :class="sourceSectionStyle">{{ sourceSection }}</span>
            <span>{{ endSection }}</span>
            <span>{{ beforeAccessedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="accessedUrl"
                @click="navigateToExternalLink(accessedUrl)"
            >
                {{ accessedUrl }}
            </CitationExternalLinkButton>
            <span>{{ beforeArchivedUrlSection }}</span>
            <CitationExternalLinkButton
                v-if="archivedUrl"
                @click="navigateToExternalLink(archivedUrl)"
            >
                {{ archivedUrl }}
            </CitationExternalLinkButton>
        </template>
    </div>
</template>
