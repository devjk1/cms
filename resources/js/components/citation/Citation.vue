<script setup>
import { useSourceTypes } from "@/composables/sourceTypes.js";
import { rankNumber } from "@/helpers.js";
import {
    dissertationSourceStatusId,
    earlyAccessSourceStatusId,
    mastersSourceStatusId,
    phdSourceStatusId,
    privateCommunicationSourceStatusId,
    submittedForPublicationSourceStatusId,
    thesisSourceStatusId,
    toBePublishedSourceStatusId,
    unpublishedSourceStatusId,
} from "@/sourceStatuses.js";
import { computed } from "vue";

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
const emit = defineEmits([
    "navigateToExternalLink",
]);
const navigateToExternalLink = (href) => {
    emit("navigateToExternalLink", href);
};
const sourceTypeId = props.citation.source.sourceType.id;

const authorSection = computed(() => {
    let result = "";
    const authorsLength = props.citation.source.authors.length;
    if (authorsLength > 0) {
        const etAlMaxLength = 6;
        for (let i = 0; i < authorsLength; i++) {
            const author = props.citation.source.authors[i];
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
    if (sourceTypeId === datasetSourceTypeId) {
        result += props.citation.source.published_date;
        result += ", ";
    }
    return result;
});
const beforeChapterSection = computed(() => {
    if (props.citation.chapter_title) {
        if ([bookSourceTypeId, reportSourceTypeId, websiteSourceTypeId].includes(sourceTypeId)) {
            return `"`;
        }
    }
});
const chapterSection = computed(() => {
    if (props.citation.chapter_title) {
        return props.citation.chapter_title;
    }
});
const afterChapterSection = computed(() => {
    if (props.citation.chapter_title) {
        if ([bookSourceTypeId, reportSourceTypeId].includes(sourceTypeId)) {
            return `," in `;
        } else if (sourceTypeId === legalSourceTypeId) {
            return `, `;
        } else if (sourceTypeId === websiteSourceTypeId) {
            return `," `;
        } else {
            return " ";
        }
    }
});
const govtDocJournalSection = computed(() => {
    let result = "";
    if (sourceTypeId === govtDocSourceTypeId && props.citation.source.journal) {
        result += props.citation.source.journal.name;
        result += ". ";
        if (props.citation.source.published_date) {
            result += `(${props.citation.source.published_date})`;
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
        ].includes(sourceTypeId)
    ) {
        return `"`;
    } else if (sourceTypeId === unpublishedSourceTypeId) {
        const sourceStatuses = props.citation.source.sourceStatuses;
        if (sourceStatuses.length && sourceStatuses.some((status) => status.id === privateCommunicationSourceStatusId)) {
            if (props.citation.source.name !== "private communication") {
                return `"`;
            }
        } else {
            return `"`;
        }
    }
});
const sourceSection = computed(() => {
    if (sourceTypeId === unpublishedSourceTypeId) {
        const sourceStatuses = props.citation.source.sourceStatuses;
        if (sourceStatuses.length && sourceStatuses.some((status) => status.id === privateCommunicationSourceStatusId)) {
            if (props.citation.source.name === "private communication") {
                return "";
            }
        }
    }
    return props.citation.source.name;
    // let result = "";
    // if (
    //     [
    //         conferencePresentationSourceTypeId,
    //         conferenceProceedingsSourceTypeId,
    //         datasetSourceTypeId,
    //         newsSourceTypeId,
    //         patentSourceTypeId,
    //         periodicalSourceTypeId,
    //         reportSourceTypeId,
    //         thesisSourceTypeId,
    //     ].includes(sourceTypeId)
    // ) {
    //     result += `"${props.citation.source.name},"`;
    // } else if (unpublishedSourceTypeId === sourceTypeId) {
    //     const sourceStatuses = props.citation.source.sourceStatuses;
    //     if (sourceStatuses.length && sourceStatuses.some((status) => status.id === privateCommunicationSourceStatusId)) {
    //         if (props.citation.source.name !== "private communication") {
    //             result += `"${props.citation.source.name},"`;
    //         }
    //     } else {
    //         result += `"${props.citation.source.name},"`;
    //     }
    // } else {
    //     result += `${props.citation.source.name}`;
    // }
    // return result;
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
        ].includes(sourceTypeId)
    ) {
        result += `,"`;
    } else if (sourceTypeId === unpublishedSourceTypeId) {
        const sourceStatuses = props.citation.source.sourceStatuses;
        if (sourceStatuses.length && sourceStatuses.some((status) => status.id === privateCommunicationSourceStatusId)) {
            if (props.citation.source.name !== "private communication") {
                result += `,"`;
            }
        } else {
            result += `,"`;
        }
    }

    if (sourceTypeId === conferencePresentationSourceTypeId) {
        result += " presented at the ";
    } else if (sourceTypeId === conferenceProceedingsSourceTypeId) {
        result += " in ";
    }
    return result;
});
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
const sourceStatusSection = computed(() => {
    let result = "";
    if ([thesisSourceTypeId, unpublishedSourceTypeId].includes(sourceTypeId)) {
        props.citation.source.sourceStatuses.forEach((sourceStatus) => {
            if (sourceStatus.id === mastersSourceStatusId) {
                result += " ";
                result += "M.S.";
            } else if (sourceStatus.id === phdSourceStatusId) {
                result += " ";
                result += "Ph.D.";
            }
            if (sourceStatus.id === thesisSourceStatusId) {
                result += " ";
                result += "thesis";
            } else if (sourceStatus.id === dissertationSourceStatusId) {
                result += " ";
                result += "dissertation";
            }
            if (sourceStatus.id === unpublishedSourceStatusId) {
                result += " ";
                result += "unpublished";
            } else if (sourceStatus.id === privateCommunicationSourceStatusId) {
                result += " ";
                result += "private communication";
            }
        });
    }
    return result;
});
const journalSection = computed(() => {
    let result = "";
    if (sourceTypeId === govtDocSourceTypeId) {
        return result;
    } else if (props.citation.source.journal) {
        result += " ";
        result += props.citation.source.journal.name;
    }
    return result;
});
const journalStatusSection = computed(() => {
    let result = "";
    if (sourceTypeId === periodicalSourceTypeId) {
        props.citation.source.sourceStatuses.forEach((sourceStatus) => {
            if (sourceStatus.id === submittedForPublicationSourceStatusId) {
                result += " ";
                result += "submitted for publication";
            } else if (sourceStatus.id === toBePublishedSourceStatusId) {
                result += ", ";
                result += "to be published";
            } else if (sourceStatus.id === earlyAccessSourceStatusId) {
                result += ", ";
                result += "early access";
            }
        });
    }

    return result;
});
const journalDetailsSection = computed(() => {
    let result = "";
    if (props.citation.source.journal) {
        if (props.citation.source.journal.volume) {
            result += ", ";
            result += "vol. ";
            result += props.citation.source.journal.volume;
        }
        if (props.citation.source.journal.issue_number) {
            result += ", ";
            result += "no. ";
            result += props.citation.source.journal.issue_number;
        }
    }
    return result;
});
const journalSectionStyle = computed(() => ({
    italic: [periodicalSourceTypeId].includes(sourceTypeId),
}));
const conferenceSection = computed(() => {
    let result = "";
    if ([conferencePresentationSourceTypeId, conferenceProceedingsSourceTypeId].includes(sourceTypeId)) {
        result += props.citation.source.conference.name;
    }
    return result;
});
const conferenceDetailsSection = computed(() => {
    let result = "";
    if (props.citation.source.conference) {
        if (props.citation.source.conference.volume) {
            result += ", ";
            result += "vol. ";
            result += props.citation.source.conference.volume;
        }
        if (props.citation.source.conference.issue_number) {
            result += ", ";
            result += "no. ";
            result += props.citation.source.conference.issue_number;
        }
    }
    return result;
});
const conferenceSectionStyle = computed(() => ({
    italic: [conferenceProceedingsSourceTypeId].includes(sourceTypeId),
}));
const sourceVolumeSection = computed(() => {
    let result = "";
    if (props.citation.source.volume_title) {
        result += ", ";
        result += props.citation.source.volume_title;
    }
    if (props.citation.source.series_title) {
        result += " ";
        result += "(";
        result += props.citation.source.series_title;
        result += ")";
    }
    if (props.citation.source.patent_number) {
        result += " ";
        result += props.citation.source.patent_number;
    }
    if (props.citation.source.series) {
        result += ", ";
        result += props.citation.source.series;
        result += rankNumber(props.citation.source.series);
        result += " Series";
    }
    if (props.citation.source.volume) {
        result += ", ";
        result += "vol. ";
        result += props.citation.source.volume;
    }
    if (props.citation.source.edition) {
        result += ", ";
        result += props.citation.source.edition;
        result += rankNumber(props.citation.source.edition);
        result += " ed.";
    }
    if (props.citation.source.translator) {
        result += ", ";
        result += `trans. ${props.citation.source.translator}`;
    }
    return result;
});
const editorSection = computed(() => {
    let result = "";
    const editorsLength = props.citation.source.editors.length;
    if (editorsLength > 0) {
        result += ", ";
        for (let i = 0; i < editorsLength; i++) {
            const editor = props.citation.source.editors[i];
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
    if (props.citation.source.location) {
        if (sourceTypeId === reportSourceTypeId) {
            result += " ";
        } else {
            result += ", ";
        }
        if (props.citation.source.location.city) {
            result += props.citation.source.location.city.name;
            result += ", ";
        }
        if (props.citation.source.location.state) {
            result += props.citation.source.location.state.name;
            result += ", ";
        }
        if (props.citation.source.location.country) {
            result += props.citation.source.location.country.name;
        }
    }
    return result;
});
const beforePublisherSection = computed(() => {
    let result = "";
    if (props.citation.source.publisher) {
        if (sourceTypeId === datasetSourceTypeId) {
            result += " distributed by ";
        } else if (props.citation.source.location) {
            result += ": ";
        } else if ([newsSourceTypeId, reportSourceTypeId].includes(sourceTypeId)) {
            result += " ";
        } else {
            result += ", ";
        }
    }

    return result;
});
const publisherSection = computed(() => {
    let result = "";
    if (props.citation.source.publisher) {
        result += props.citation.source.publisher.name;
    }
    return result;
});
const publisherSectionStyle = computed(() => ({
    italic: [newsSourceTypeId].includes(sourceTypeId),
}));
const afterPublisherSection = computed(() => {
    let result = "";
    if (props.citation.source.language) {
        result += ` (in ${props.citation.source.language})`;
    }
    return result;
});
const publishedDateSection = computed(() => {
    let result = "";
    if (props.citation.source.published_date) {
        if ([datasetSourceTypeId, govtDocSourceTypeId].includes(sourceTypeId)) {
            return result;
        } else if (sourceTypeId === reportSourceTypeId && !props.citation.source.publisher && !props.citation.source.location) {
            result += " ";
            result += props.citation.source.published_date;
        } else if (sourceTypeId === unpublishedSourceTypeId) {
            const sourceStatuses = props.citation.source.sourceStatuses;
            if (sourceStatuses.length && sourceStatuses.some((status) => status.id === privateCommunicationSourceStatusId)) {
                if (props.citation.source.name !== "private communication") {
                    result += " ";
                    result += props.citation.source.published_date;
                } else {
                    result += ", ";
                    result += props.citation.source.published_date;
                }
            } else {
                result += " ";
                result += props.citation.source.published_date;
            }
        } else {
            result += ", ";
            result += props.citation.source.published_date;
        }
    }
    return result;
});
const conferenceDateSection = computed(() => {
    if (props.citation.source.conference_date) {
        return `, ${props.citation.source.conference_date}`;
    }
});
const citationDetailsSection = computed(() => {
    let result = "";
    if (props.citation.opener) {
        result += ", ";
        result += props.citation.opener;
    }
    if (props.citation.chapter) {
        result += ", ";
        result += "ch. ";
        result += props.citation.chapter;
    }
    if (props.citation.section) {
        result += ", ";
        result += "sec. ";
        result += props.citation.section;
    }
    if (props.citation.pp) {
        result += ", ";
        result += "pp. ";
        result += props.citation.pp;
    }
    if (props.citation.source.article_number) {
        result += ", ";
        result += "Art. no. ";
        result += props.citation.source.article_number;
    }
    if (props.citation.standard_number) {
        result += ", ";
        result += props.citation.standard_number;
    }
    if (props.citation.closer) {
        result += " ";
        result += props.citation.closer;
    }
    if (props.citation.source.doi) {
        result += ", ";
        result += "doi: ";
        result += props.citation.source.doi;
    }
    if (props.citation.source.paper_number) {
        result += ", ";
        result += props.citation.source.paper_number;
    }
    if (props.citation.source.arxiv_number) {
        result += ", arXiv:";
        result += props.citation.source.arxiv_number;
    }
    return result;
});
const endSection = computed(() => {
    let result = "";
    if (sourceTypeId === datasetSourceTypeId) {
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
const citationNumber = computed(() => {
    return `[${props.citation.position + 1}]`;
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
            v-if="citation.accessed_url"
            @click="navigateToExternalLink(citation.accessed_url)"
            type="button"
            class="underline cursor-pointer"
        >
            {{ citation.accessed_url }}
        </button>
        <span>{{ archivedSection }}</span>
        <button
            v-if="citation.archived_url"
            @click="navigateToExternalLink(citation.archived_url)"
            type="button"
            class="underline cursor-pointer"
        >
            {{ citation.archived_url }}
        </button>
    </div>
</template>
