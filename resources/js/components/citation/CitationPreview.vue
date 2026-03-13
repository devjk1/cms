<script setup>
import { computed } from "vue";
import { useSourceTypes } from "@/composables/sourceTypes.js";
import { rankNumber } from "@/helpers.js";

const {
    bookSourceTypeId,
    conferencePresentationSourceTypeId,
    conferenceProceedingsSourceTypeId,
    datasetSourceTypeId,
    govtDocSourceTypeId,
    handbookSourceTypeId,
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

const props = defineProps({
    citation: {
        type: Object,
        required: true,
    },
});
const sourceTypeId = computed(() => props.citation.source_type_id ?? 0);
const sourceSectionStyle = computed(() => ({
    italic: [
        bookSourceTypeId,
        handbookSourceTypeId,
        legalSourceTypeId,
        onlineVideoSourceTypeId,
        softwareSourceTypeId,
        standardSourceTypeId,
        govtDocSourceTypeId,
    ].includes(sourceTypeId.value),
}));
const journalSectionStyle = computed(() => ({
    italic: [periodicalSourceTypeId].includes(sourceTypeId.value),
}));
const conferenceSectionStyle = computed(() => ({
    italic: [conferenceProceedingsSourceTypeId].includes(sourceTypeId.value),
}));
const publisherSectionStyle = computed(() => ({
    italic: [newsSourceTypeId].includes(sourceTypeId.value),
}));

const citationNumber = computed(() => {
    return `[${props.citation.position + 1}]`;
});
const authorSection = computed(() => {
    let result = "";
    const authorsLength = props.citation.authors.length;
    if (authorsLength > 0) {
        const etAlMaxLength = 6;
        for (let i = 0; i < authorsLength; i++) {
            const author = props.citation.authors[i];
            const lastAuthor = authorsLength - 1;
            const secondLastAuthor = authorsLength - 2;

            if (author.first_name) {
                result += initialName(author.first_name);
                result += ". ";
            }
            if (author.middle_name) {
                result += initialName(author.middle_name);
                result += ". ";
            }
            result += capitalizeName(author.last_name);
            if (authorsLength >= etAlMaxLength) {
                result += " et al., ";
                return result;
            }
            if (i !== lastAuthor && authorsLength > 2) {
                result += ", ";
            }
            if (i === secondLastAuthor) {
                result += " and ";
            }
        }
        result += ", ";
    }
    return result;
});
const datasetPublishedDateSection = computed(() => {
    let result = "";
    if (sourceTypeId.value === datasetSourceTypeId) {
        result += props.citation.published_date;
        result += ", ";
    }
    return result;
});
const beforeChapterSection = computed(() => {
    if (props.citation.citation_chapter_title) {
        if ([bookSourceTypeId, reportSourceTypeId, websiteSourceTypeId].includes(sourceTypeId.value)) {
            return `"`;
        }
    }
});
const chapterSection = computed(() => {
    if (props.citation.citation_chapter_title) {
        return props.citation.citation_chapter_title;
    }
});
const afterChapterSection = computed(() => {
    if (props.citation.citation_chapter_title) {
        if ([bookSourceTypeId, reportSourceTypeId].includes(sourceTypeId.value)) {
            return `," in `;
        } else if (sourceTypeId.value === legalSourceTypeId) {
            return `, `;
        } else if (sourceTypeId.value === websiteSourceTypeId) {
            return `," `;
        } else {
            return " ";
        }
    }
});
const govtDocJournalSection = computed(() => {
    let result = "";
    if (sourceTypeId.value === govtDocSourceTypeId && props.citation.journal_title) {
        result += props.citation.journal_title;
        result += ". ";
        if (props.citation.published_date) {
            result += `(${props.citation.published_date})`;
            result += ". ";
        }
    }
    return result;
});
const beforeSourceSection = computed(() => {
    if (
        [
            conferencePresentationSourceTypeId,
            conferenceProceedingsSourceTypeId,
            datasetSourceTypeId,
            newsSourceTypeId,
            patentSourceTypeId,
            periodicalSourceTypeId,
            reportSourceTypeId,
            thesisSourceTypeId,
        ].includes(sourceTypeId.value)
    ) {
        return `"`;
    } else if (sourceTypeId.value === unpublishedSourceTypeId) {
        if (props.citation.status_is_private_communication) {
            if (props.citation.source_title && props.citation.source_title !== "private communication") {
                return `"`;
            }
        } else {
            return `"`;
        }
    }
});
const sourceSection = computed(() => {
    return props.citation.source_title;
});
const afterSourceSection = computed(() => {
    let result = "";
    if (
        [
            conferencePresentationSourceTypeId,
            conferenceProceedingsSourceTypeId,
            datasetSourceTypeId,
            newsSourceTypeId,
            patentSourceTypeId,
            periodicalSourceTypeId,
            reportSourceTypeId,
            thesisSourceTypeId,
        ].includes(sourceTypeId.value)
    ) {
        result += `,"`;
    } else if (sourceTypeId.value === unpublishedSourceTypeId) {
        if (props.citation.status_is_private_communication) {
            if (props.citation.source_title && props.citation.source_title !== "private communication") {
                return `,"`;
            }
        } else {
            return `,"`;
        }
    }

    if (sourceTypeId.value === conferencePresentationSourceTypeId) {
        result += " presented at the ";
    } else if (sourceTypeId.value === conferenceProceedingsSourceTypeId) {
        result += " in ";
    }
    return result;
});
const sourceVolumeSection = computed(() => {
    let result = "";
    if (props.citation.source_volume_title) {
        result += ", ";
        result += props.citation.source.volume_title;
    }
    if (props.citation.source_series_title) {
        result += " ";
        result += "(";
        result += props.citation.source_series_title;
        result += ")";
    }
    if (props.citation.source_patent_number) {
        result += " ";
        result += props.citation.source_patent_number;
    }
    if (props.citation.source_series) {
        result += ", ";
        result += props.citation.source_series;
        result += rankNumber(props.citation.source_series);
        result += " Series";
    }
    if (props.citation.source_volume) {
        result += ", ";
        result += "vol. ";
        result += props.citation.source_volume;
    }
    if (props.citation.source_edition) {
        result += ", ";
        result += props.citation.source_edition;
        result += rankNumber(props.citation.source_edition);
        result += " ed.";
    }
    if (props.citation.source_translator) {
        result += ", ";
        result += `trans. ${props.citation.source_translator}`;
    }
    return result;
});
const sourceStatusSection = computed(() => {
    let result = "";
    if ([thesisSourceTypeId, unpublishedSourceTypeId].includes(sourceTypeId.value)) {
        if (props.citation.status_is_masters) {
            result += " ";
            result += "M.S.";
        } else if (props.citation.status_is_phd) {
            result += " ";
            result += "Ph.D.";
        }
        if (props.citation.status_is_thesis) {
            result += " ";
            result += "thesis";
        } else if (props.citation.status_is_dissertation) {
            result += " ";
            result += "dissertation";
        }
        if (props.citation.status_is_unpublished) {
            result += " ";
            result += "unpublished";
        } else if (props.citation.status_is_private_communication && props.citation.source_title !== "private communication") {
            result += " ";
            result += "private communication";
        }
    }
    return result;
});
const journalSection = computed(() => {
    let result = "";
    if (sourceTypeId.value === govtDocSourceTypeId) {
        return result;
    } else if (props.citation.journal_title) {
        result += " ";
        result += props.citation.journal_title;
    }
    return result;
});
const journalDetailsSection = computed(() => {
    let result = "";
    if (props.citation.journal_volume) {
        result += ", ";
        result += "vol. ";
        result += props.citation.journal_volume;
    }
    if (props.citation.journal_issue_number) {
        result += ", ";
        result += "no. ";
        result += props.citation.journal_issue_number;
    }
    return result;
});
const journalStatusSection = computed(() => {
    let result = "";
    if (sourceTypeId.value === periodicalSourceTypeId) {
        if (props.citation.status_is_submitted_for_publication) {
            result += " ";
            result += "submitted for publication";
        } else if (props.citation.status_is_to_be_published) {
            result += ", ";
            result += "to be published";
        } else if (props.citation.status_is_early_access) {
            result += ", ";
            result += "early access";
        }
    }
    return result;
});
const conferenceSection = computed(() => {
    let result = "";
    if ([conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(sourceTypeId.value)) {
        result += props.citation.conference;
    }
    return result;
});
const conferenceDetailsSection = computed(() => {
    let result = "";
    if (props.citation.conference_volume) {
        result += ", ";
        result += "vol. ";
        result += props.citation.conference_volume;
    }
    if (props.citation.conference_issue_number) {
        result += ", ";
        result += "no. ";
        result += props.citation.conference_issue_number;
    }
    return result;
});
const editorSection = computed(() => {
    let result = "";
    const editorsLength = props.citation.editors.length;
    if (editorsLength > 0) {
        result += ", ";
        for (let i = 0; i < editorsLength; i++) {
            const editor = props.citation.editors[i];
            const lastEditor = editorsLength - 1;
            const secondLastEditor = editorsLength - 2;
            if (editor.first_name) {
                result += initialName(editor.first_name);
                result += ". ";
            }
            if (editor.middle_name) {
                result += initialName(editor.middle_name);
                result += ". ";
            }
            result += capitalizeName(editor.last_name);
            if (i !== lastEditor && editorsLength > 2) {
                result += ", ";
            }
            if (i === secondLastEditor) {
                result += " and ";
            }
        }
        result += ", ";
        if (editorsLength > 1) {
            result += "Eds.";
        } else {
            result += "Ed.";
        }
    }
    return result;
});
const locationSection = computed(() => {
    let result = "";
    if (sourceTypeId.value === reportSourceTypeId) {
        result += " ";
    } else {
        result += ", ";
    }
    if (props.citation.location_city) {
        result += props.citation.location_city;
        result += ", ";
    }
    if (props.citation.location_state) {
        result += props.citation.location_state;
        result += ", ";
    }
    if (props.citation.location_country) {
        result += props.citation.location_country;
    }
    return result;
});
const beforePublisherSection = computed(() => {
    let result = "";
    if (props.citation.publisher) {
        if (sourceTypeId.value === datasetSourceTypeId) {
            result += " distributed by ";
        } else if (props.citation.location_country) {
            result += ": ";
        } else if ([newsSourceTypeId, reportSourceTypeId].includes(sourceTypeId.value)) {
            result += " ";
        } else {
            result += ", ";
        }
    }
    return result;
});
const publisherSection = computed(() => {
    let result = "";
    if (props.citation.publisher) {
        result += props.citation.publisher;
    }
    return result;
});
const afterPublisherSection = computed(() => {
    let result = "";
    if (props.citation.source_language) {
        result += ` (in ${props.citation.source_language})`;
    }
    return result;
});
const publishedDateSection = computed(() => {
    let result = "";
    if (props.citation.published_date) {
        if ([datasetSourceTypeId, govtDocSourceTypeId].includes(sourceTypeId.value)) {
            return result;
        } else if (sourceTypeId.value === reportSourceTypeId && !props.citation.publisher && !props.citation.location_country) {
            result += " ";
            result += props.citation.published_date;
        } else if (sourceTypeId.value === unpublishedSourceTypeId) {
            if (props.citation.status_is_private_communication) {
                if (props.citation.source_title && props.citation.source_title !== "private communication") {
                    result += " ";
                    result += props.citation.published_date;
                } else {
                    result += ", ";
                    result += props.citation.published_date;
                }
            } else {
                result += " ";
                result += props.citation.published_date;
            }
        } else {
            result += ", ";
            result += props.citation.published_date;
        }
    }
    return result;
});
const conferenceDateSection = computed(() => {
    if (props.citation.conference_date) {
        return `, ${props.citation.conference_date}`;
    }
});
const citationDetailsSection = computed(() => {
    let result = "";
    if (props.citation.citation_opener) {
        result += ", ";
        result += props.citation.citation_opener;
    }
    if (props.citation.citation_chapter) {
        result += ", ";
        result += "ch. ";
        result += props.citation.citation_chapter;
    }
    if (props.citation.citation_section) {
        result += ", ";
        result += "sec. ";
        result += props.citation.citation_section;
    }
    if (props.citation.citation_pp) {
        result += ", ";
        result += "pp. ";
        result += props.citation.citation_pp;
    }
    if (props.citation.source_article_number) {
        result += ", ";
        result += "Art. no. ";
        result += props.citation.source_article_number;
    }
    if (props.citation.citation_standard_number) {
        result += ", ";
        result += props.citation.citation_standard_number;
    }
    if (props.citation.citation_closer) {
        result += " ";
        result += props.citation.citation_closer;
    }
    if (props.citation.source_doi) {
        result += ", ";
        result += "doi: ";
        result += props.citation.source_doi;
    }
    if (props.citation.source_paper_number) {
        result += ", ";
        result += props.citation.source_paper_number;
    }
    if (props.citation.source_arxiv_number) {
        result += ", arXiv:";
        result += props.citation.source_arxiv_number;
    }
    return result;
});
const endSection = computed(() => {
    let result = "";
    if (sourceTypeId.value === datasetSourceTypeId) {
        return result;
    }
    return ".";
});
const onlineSection = computed(() => {
    let result = "";
    if (props.citation.accessed_date) {
        result += " ";
        result += "Accessed: ";
        result += props.citation.accessed_date;
        result += ". ";
    }
    if (props.citation.accessed_url) {
        if (props.citation.accessed_medium) {
            result += ` [${props.citation.accessed_medium}].`;
        } else {
            result += ` [Online].`;
        }
        result += ` Available: `;
    }
    return result;
});
const archivedSection = computed(() => {
    let result = "";
    if (props.citation.archived_url) {
        result += ` Archived: `;
    }
    return result;
});
const initialName = (name) => {
    // if middle name begins with -
    if (name.length > 1 && name.substring(0, 1) === "-") {
        return "-" + name.toUpperCase().substring(1, 2);
    }
    return name.toUpperCase().substring(0, 1);
};
const capitalizeName = (name) => {
    const firstLetter = name.charAt(0);
    const remainingLetters = name.slice(1);

    return firstLetter.toUpperCase() + remainingLetters;
};
</script>

<template>
    <div class="col-span-1">
        {{ citationNumber }}
    </div>
    <div class="col-span-11">
        <span>{{ authorSection }}</span>
        <span>{{ datasetPublishedDateSection }}</span>
        <span>{{ beforeChapterSection }}</span>
        <span>{{ chapterSection }}</span>
        <span>{{ afterChapterSection }}</span>
        <span>{{ govtDocJournalSection }}</span>
        <span :class="sourceSectionStyle">{{ beforeSourceSection }}</span>
        <span :class="sourceSectionStyle">{{ sourceSection }}</span>
        <span :class="sourceSectionStyle">{{ afterSourceSection }}</span>
        <span>{{ sourceVolumeSection }}</span>
        <span>{{ sourceStatusSection }}</span>
        <span :class="journalSectionStyle">{{ journalSection }}</span>
        <span>{{ journalDetailsSection }}</span>
        <span>{{ journalStatusSection }}</span>
        <span :class="conferenceSectionStyle">{{ conferenceSection }}</span>
        <span>{{ conferenceDetailsSection }}</span>
        <span>{{ editorSection }}</span>
        <span>{{ locationSection }}</span>
        <span>{{ beforePublisherSection }}</span>
        <span :class="publisherSectionStyle">{{ publisherSection }}</span>
        <span>{{ afterPublisherSection }}</span>
        <span>{{ publishedDateSection }}</span>
        <span>{{ conferenceDateSection }}</span>
        <span>{{ citationDetailsSection }}</span>
        <span>{{ endSection }}</span>
        <span>{{ onlineSection }}</span>
        <button
            v-if="props.citation.accessed_url"
            type="button"
            class="underline cursor-pointer"
        >
            {{ props.citation.accessed_url }}
        </button>
        <span>{{ archivedSection }}</span>
        <button
            v-if="props.citation.archived_url"
            type="button"
            class="underline cursor-pointer"
        >
            {{ props.citation.archived_url }}
        </button>
    </div>
</template>
