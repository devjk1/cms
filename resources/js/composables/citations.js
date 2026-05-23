import { rankNumber } from "@/helpers.js";
import { useSourceTypes } from "@/composables/sourceTypes.js";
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

export function useCitations() {
    const defaultCitation = () => {
        return {
            all: "",
            authorSection: "",
            datasetPublishedDateSection: "",
            beforeChapterSection: "",
            chapterSection: "",
            afterChapterSection: "",
            govtDocJournalSection: "",
            beforeSourceSection: "",
            sourceSection: "",
            afterSourceSection: "",
            sourceExtendedSection: "",
            sourceStatusSection: "",
            journalSection: "",
            journalDetailsSection: "",
            journalStatusSection: "",
            beforeConferenceSection: "",
            conferenceSection: "",
            conferenceDetailsSection: "",
            editorSection: "",
            locationSection: "",
            beforePublisherSection: "",
            publisherSection: "",
            afterPublisherSection: "",
            publishedDateSection: "",
            conferenceDateSection: "",
            citationDetailsSection: "",
            // onlineSection: "",
            beforeAccessedUrlSection: "",
            // archivedSection: "",
            beforeArchivedUrlSection: "",
            accessedUrl: "",
            archivedUrl: "",
            endSection: "",
        };
    };
    const getCitation = (citation, sourceTypeId) => {
        const citations = {
            [bookSourceTypeId]: (citation) => getBookCitation(citation),
            [conferencePresentationSourceTypeId]: (citation) => getConferencePresentationCitation(citation),
            [conferenceProceedingsSourceTypeId]: (citation) => getConferenceProceedingsCitation(citation),
        };
        return citations[sourceTypeId](citation);
    };
    const getBookCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors);
        if (result.authorSection && citation.chapter_title) {
            result.chapterSection = `, "${citation.chapter_title},"`;
            result.beforeSourceSection = ` in `;
            result.sourceSection = `${citation.source.name}`
        } else if (!result.authorSection && citation.chapter_title) {
            result.chapterSection = `"${citation.chapter_title},"`;
            result.beforeSourceSection = ` in `;
            result.sourceSection = `${citation.source.name}`
        } else if (result.authorSection && !citation.chapter_title) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `${citation.source.name}`
        } else if (!result.authorSection && !citation.chapter_title) {
            result.sourceSection = `${citation.source.name}`
        }
        result.sourceExtendedSection = sourceExtendedSection(citation);
        result.locationSection = locationSection(citation);
        if (citation.source.publisher) {
            if (citation.source.location) {
                result.beforePublisherSection += `: `;
            } else {
                result.beforePublisherSection += `. `;
            }
            result.publisherSection += `${citation.source.publisher.name}`;
        }
        if (citation.source.published_date) {
            result.publishedDateSection += `, ${citation.source.published_date}`;
        }
        result.citationDetailsSection = citationDetailsSection(citation);
        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;

        result.all =
            result.authorSection +
            result.chapterSection +
            result.beforeSourceSection +
            result.sourceSection +
            result.sourceExtendedSection +
            result.editorSection +
            result.locationSection +
            result.beforePublisherSection +
            result.publisherSection +
            result.publishedDateSection +
            result.citationDetailsSection +
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;
        console.log(citation)
        console.log(result)
        console.log(result.all)

        return result;
    };
    const getConferencePresentationCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `"${citation.source.name},"`;
        } else {
            result.sourceSection = `"${citation.source.name},"`;
        }
        result.beforeConferenceSection = ` in `;
        result.conferenceSection = `${citation.source.conference.name}`;
        result.sourceExtendedSection = sourceExtendedSection(citation);
        if (citation.source.conference_date) {
            result.conferenceDateSection = `, ${citation.source.conference_date}`;
        }

        result.all =
            result.authorSection +
            result.beforeSourceSection +
            result.sourceSection +
            result.beforeConferenceSection +
            result.conferenceSection +
            result.sourceExtendedSection +
            result.conferenceDateSection
        ;
        console.log(citation)
        console.log(result)
        console.log(result.all)

        return result;
    };
    const getConferenceProceedingsCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `"${citation.source.name},"`;
        } else {
            result.sourceSection = `"${citation.source.name},"`;
        }
        if (citation.source.conference.name.toLowerCase().startsWith("the ")) {
            result.beforeConferenceSection = ` presented at `;
            result.conferenceSection = `${citation.source.conference.name}`;
        } else {
            result.beforeConferenceSection = ` presented at the `;
            result.conferenceSection = `${citation.source.conference.name}`;
        }
        result.sourceExtendedSection = sourceExtendedSection(citation);
        if (citation.source.conference_date) {
            result.conferenceDateSection = `, ${citation.source.conference_date}`;
        }

        result.all =
            result.authorSection +
            result.beforeSourceSection +
            result.sourceSection +
            result.beforeConferenceSection +
            result.conferenceSection +
            result.sourceExtendedSection +
            result.conferenceDateSection
        ;
        console.log(citation)
        console.log(result)
        console.log(result.all)

        return result;
    };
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
    const authorSection = (authors) => {
        let result = "";
        if (authors.length > 0) {
            const etAlMaxLength = 6;
            for (let i = 0; i < authors.length; i++) {
                const author = authors[i];
                const lastAuthor = authors.length - 1;
                const secondLastAuthor = authors.length - 2;

                if (author.first_name) {
                    result += initialName(author.first_name);
                    result += ". ";
                }
                if (author.middle_name) {
                    result += initialName(author.middle_name);
                    result += ". ";
                }
                result += capitalizeName(author.last_name);
                if (authors.length >= etAlMaxLength) {
                    result += " et al., ";
                    return result;
                }
                if (i !== lastAuthor && authors.length > 2) {
                    result += ", ";
                }
                if (i === secondLastAuthor) {
                    result += " and ";
                }
            }
        }
        return result;
    };
    const editorSection = (editors) => {
        let result = "";
        if (editors.length > 0) {
            result += ", ";
            for (let i = 0; i < editors.length; i++) {
                const editor = editors[i];
                const lastEditor = editors.length - 1;
                const secondLastEditor = editors.length - 2;
                if (editor.first_name) {
                    result += initialName(editor.first_name);
                    result += ". ";
                }
                if (editor.middle_name) {
                    result += initialName(editor.middle_name);
                    result += ". ";
                }
                result += capitalizeName(editor.last_name);
                if (i !== lastEditor && editors.length > 2) {
                    result += ", ";
                }
                if (i === secondLastEditor) {
                    result += " and ";
                }
            }
            result += ", ";
            if (editors.length > 1) {
                result += "Eds.";
            } else {
                result += "Ed.";
            }
        }
        return result;
    };
    const sourceExtendedSection = (citation) => {
        let result = "";
        if (citation.source.series_title) {
            result += ` (${citation.source.series_title})`;
        }
        if (citation.source.series) {
            result += `, ${citation.source.series}${rankNumber(citation.source.series)} Series`;
        }
        if (citation.source.volume_title) {
            result += `, ${citation.source.volume_title}`;
        }
        if (citation.source.volume) {
            result += `, vol. ${citation.source.volume}`;
        }
        result += editorSection(citation.source.editors);
        if (citation.source.edition) {
            result += `, ${citation.source.edition}${rankNumber(citation.source.edition)} ed.`;
        }
        if (citation.source.translator) {
            result += `, trans. ${citation.source.translator}`;
        }
        return result;
    };
    const locationSection = (citation) => {
        let result = "";
        if (citation.source.location) {
            result += ", ";
            if (citation.source.location.city) {
                result += `${citation.source.location.city.name}, `;
            }
            if (citation.source.location.state) {
                result += `${citation.source.location.state.name}, `;
            }
            if (citation.source.location.country) {
                result += `${citation.source.location.country.name}`;
            }
        }
        return result;
    };
    const citationDetailsSection = (citation) => {
        let result = "";
        if (citation.opener) {
            result += `, ${citation.opener}`;
        }
        if (citation.chapter) {
            result += `, ch. ${citation.chapter}`;
        }
        if (citation.section) {
            result += `, sec. ${citation.section}`;
        }
        if (citation.pp) {
            result += `, pp. ${citation.pp}`;
        }
        if (citation.source.article_number) {
            result += `, Art. no. ${citation.source.article_number}`;
        }
        if (citation.standard_number) {
            result += `, ${citation.standard_number}`;
        }
        if (citation.closer) {
            result += ` ${citation.closer}`;
        }
        if (citation.source.doi) {
            result += `, doi: ${citation.source.doi}`;
        }
        if (citation.source.paper_number) {
            result += `, ${citation.source.paper_number}`;
        }
        if (citation.source.arxiv_number) {
            result += `, arXiv: ${citation.source.arxiv_number}`;
        }
        return result;
    };
    const beforeAccessedUrlSection = (citation) => {
        let result = "";
        if (citation.accessed_date) {
            result += ` Accessed: ${citation.accessed_date}.`;
        }
        if (citation.accessed_url) {
            if (citation.accessed_medium) {
                result += ` [${citation.accessed_medium}].`;
            } else {
                result += ` [Online].`;
            }
            result += ` Available: `;
        }
        return result;
    };
    const beforeArchivedUrlSection = (citation) => {
        let result = "";
        if (citation.archived_url) {
            result += ` Archived: `;
        }
        return result;
    };
    const endSection = (result) => {
        const lastCharacter = result.all.slice(-1);
        if (lastCharacter !== ".") {
            return ".";
        }
        return "";
    };

    // some sections maybe not only have one solution like author/editorSection
    // check other sections for punctuation between sections e.g. citation.authorSection, citation.sourceSection, etc.
    return {
        getCitation,
    };
}
