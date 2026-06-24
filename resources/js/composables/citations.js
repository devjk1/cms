import { rankNumber } from "@/helpers.js";
import { useSourceTypes } from "@/composables/sourceTypes.js";
import {
    dissertationSourceStatusId,
    earlyAccessSourceStatusId,
    mastersSourceStatusId,
    phdSourceStatusId,
    submittedForPublicationSourceStatusId,
    thesisSourceStatusId,
    toBePublishedSourceStatusId
} from "@/sourceStatuses.js";
const {
    bookSourceTypeId,
    conferencePresentationSourceTypeId,
    conferenceProceedingsSourceTypeId,
    courseSourceTypeId,
    datasetSourceTypeId,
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
    govtDocSourceTypeId,
    unpublishedSourceTypeId,
    websiteSourceTypeId,
} = useSourceTypes();

export function useCitations() {
    const defaultCitation = () => {
        return {
            all: "",
            authorSection: "",
            chapterSection: "",
            beforeSourceSection: "",
            sourceSection: "",
            languageSection: "",
            afterSourceSection: "",
            sourceExtendedSection: "",
            thesisSection: "",
            journalSection: "",
            beforeConferenceSection: "",
            conferenceSection: "",
            editorSection: "",
            locationSection: "",
            publisherSection: "",
            publishedDateSection: "",
            conferenceDateSection: "",
            citationDetailsSection: "",
            beforeAccessedUrlSection: "",
            beforeArchivedUrlSection: "",
            accessedUrl: "",
            archivedUrl: "",
            endSection: "",
        };
    };
    const getCitation = (citation, sourceTypeId) => {
        const citations = {
            [bookSourceTypeId]:                     (citation) => getBookCitation(citation),
            [conferencePresentationSourceTypeId]:   (citation) => getConferencePresentationCitation(citation),
            [conferenceProceedingsSourceTypeId]:    (citation) => getConferenceProceedingsCitation(citation),
            [courseSourceTypeId]:                   (citation) => getCourseCitation(citation),
            [datasetSourceTypeId]:                  (citation) => getDatasetCitation(citation),
            [handbookSourceTypeId]:                 (citation) => getHandbookCitation(citation),
            [lectureSourceTypeId]:                  (citation) => getLectureCitation(citation),
            [legalSourceTypeId]:                    (citation) => getLegalCitation(citation),
            [newsSourceTypeId]:                     (citation) => getNewsCitation(citation),
            [onlineVideoSourceTypeId]:              (citation) => getOnlineVideoCitation(citation),
            [patentSourceTypeId]:                   (citation) => getPatentCitation(citation),
            [periodicalSourceTypeId]:               (citation) => getPeriodicalCitation(citation),
            [reportSourceTypeId]:                   (citation) => getReportCitation(citation),
            [softwareSourceTypeId]:                 (citation) => getSoftwareCitation(citation),
            [standardSourceTypeId]:                 (citation) => getStandardCitation(citation),
            [thesisSourceTypeId]:                   (citation) => getThesisCitation(citation),
            [govtDocSourceTypeId]:                  (citation) => getGovtDocCitation(citation),
            [unpublishedSourceTypeId]:              (citation) => getUnpublishedCitation(citation),
            [websiteSourceTypeId]:                  (citation) => getWebsiteCitation(citation),
        };
        return citations[sourceTypeId](citation);
    };
    const getBookCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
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
        result.all +=
            result.chapterSection +
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.languageSection = languageSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getConferencePresentationCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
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
        result.all +=
            result.beforeSourceSection +
            result.sourceSection +
            result.beforeConferenceSection +
            result.conferenceSection
        ;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.conferenceDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getConferenceProceedingsCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `"${citation.source.name},"`;
        } else {
            result.sourceSection = `"${citation.source.name},"`;
        }
        result.beforeConferenceSection = ` in `;
        result.conferenceSection = `${citation.source.conference.name}`;
        result.all +=
            result.beforeSourceSection +
            result.sourceSection +
            result.beforeConferenceSection +
            result.conferenceSection
        ;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.conferenceDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getCourseCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `${citation.source.name}`;
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;

        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getDatasetCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection && citation.source.published_date) {
            result.beforeSourceSection = `, ${citation.source.published_date}, `;
        } else if (!result.authorSection && citation.source.published_date) {
            result.beforeSourceSection = `${citation.source.published_date}, `;
        }
        result.sourceSection = `"${citation.source.name},"`;
        if (citation.source.publisher) {
            result.publisherSection = ` distributed by ${citation.source.publisher.name}`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection +
            result.publisherSection
        ;
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getHandbookCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `${citation.source.name}`;
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getLectureCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `${citation.source.name}`;
        } else {
            result.sourceSection = `${citation.source.name}`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getLegalCitation = (citation) => {
        const result = defaultCitation();
        if (citation.chapter_title) {
            result.chapterSection = `${citation.chapter_title}`;
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `${citation.source.name}`;
        result.all +=
            result.chapterSection +
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.all +=
            result.endSection
        ;

        return result;
    };
    const getNewsCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `"${citation.source.name},"`;
        } else {
            result.sourceSection = `"${citation.source.name},"`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getOnlineVideoCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `${citation.source.name}`;
        } else {
            result.sourceSection = `${citation.source.name}`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getPatentCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `"${citation.source.name},"`;
        } else {
            result.sourceSection = `"${citation.source.name},"`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.languageSection = languageSection(citation, result);
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getPeriodicalCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `"${citation.source.name},"`;
        if (citation.source.journal && citation.source.journal.name) {
            result.journalSection = ` ${citation.source.journal.name}`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection +
            result.journalSection
        ;
        result.languageSection = languageSection(citation, result);
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getReportCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection && citation.chapter_title) {
            result.chapterSection = `, "${citation.chapter_title},"`;
            result.beforeSourceSection = ` in `;
            result.sourceSection = `"${citation.source.name},"`
        } else if (!result.authorSection && citation.chapter_title) {
            result.chapterSection = `"${citation.chapter_title},"`;
            result.beforeSourceSection = ` in `;
            result.sourceSection = `"${citation.source.name},"`
        } else if (result.authorSection && !citation.chapter_title) {
            result.beforeSourceSection = `, `;
            result.sourceSection = `"${citation.source.name},"`
        } else if (!result.authorSection && !citation.chapter_title) {
            result.sourceSection = `"${citation.source.name},"`
        }
        result.all +=
            result.chapterSection +
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getSoftwareCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `${citation.source.name}`;
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getStandardCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `${citation.source.name}`
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getThesisCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        result.sourceSection = `"${citation.source.name},"`
        result.all +=
            result.beforeSourceSection +
            result.sourceSection
        ;
        result.thesisSection = thesisSection(citation, result);
        result.locationSection = locationSection(citation, result);
        result.publisherSection = publisherSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getGovtDocCitation = (citation) => {
        const result = defaultCitation();
        if (citation.source.journal) {
            result.journalSection = `${citation.source.journal.name}. `;
        }
        if (citation.source.published_date) {
            result.publishedDateSection = `(${citation.source.published_date}). `;
        }
        result.sourceSection = `${citation.source.name}`;
        result.all +=
            result.journalSection +
            result.publishedDateSection +
            result.sourceSection
        ;

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getUnpublishedCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            result.beforeSourceSection = `, `;
        }
        if (citation.source.sourceStatuses.some((status) => status.name === "private communication")) {
            if (citation.source.name === "private communication") {
                result.sourceSection = `${citation.source.name}`;
            } else {
                result.sourceSection = `"${citation.source.name},"`;
                result.afterSourceSection = ` private communication`;
            }
        } else if (citation.source.sourceStatuses.some((status) => status.name === "unpublished")) {
            result.sourceSection = `"${citation.source.name},"`;
            result.afterSourceSection = ` unpublished`;
        } else {
            result.sourceSection = `"${citation.source.name},"`;
        }
        result.all +=
            result.beforeSourceSection +
            result.sourceSection +
            result.afterSourceSection
        ;
        let lastCharacter = result.all.slice(-1);
        if (lastCharacter === '"') {
            if (citation.source.journal && citation.source.journal.name) {
                result.journalSection = ` ${citation.source.journal.name}`;
            }
        } else {
            if (citation.source.journal && citation.source.journal.name) {
                result.journalSection = `, ${citation.source.journal.name}`;
            }
        }
        result.all += result.journalSection;
        result.sourceExtendedSection = sourceExtendedSection(citation, result);
        result.publishedDateSection = publishedDateSection(citation, result);
        result.citationDetailsSection = citationDetailsSection(citation, result);

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const getWebsiteCitation = (citation) => {
        const result = defaultCitation();
        result.authorSection = authorSection(citation.source.authors, result);
        if (result.authorSection) {
            if (citation.chapter_title) {
                result.chapterSection = `, "${citation.chapter_title},"`;
                result.beforeSourceSection = ` `;
            } else {
                result.beforeSourceSection = `, `;
            }
        } else {
            if (citation.chapter_title) {
                result.chapterSection = `"${citation.chapter_title},"`;
                result.beforeSourceSection = ` `;
            }
        }
        result.sourceSection = `${citation.source.name}`;
        result.all +=
            result.chapterSection +
            result.beforeSourceSection +
            result.sourceSection
        ;

        result.endSection = endSection(result);
        result.beforeAccessedUrlSection = beforeAccessedUrlSection(citation);
        if (citation.accessed_url) result.accessedUrl = citation.accessed_url;
        result.beforeArchivedUrlSection = beforeArchivedUrlSection(citation);
        if (citation.archived_url) result.archivedUrl = citation.archived_url;
        result.all +=
            result.endSection +
            result.beforeAccessedUrlSection +
            result.accessedUrl +
            result.beforeArchivedUrlSection +
            result.archivedUrl
        ;

        return result;
    };
    const addCitationSection = (attribute, attributeType, result) => {
        let res;
        const lastCharacter = result.all.slice(-1);
        const prefixes = {
            "volume": "vol. ",
            "issue_number": "no. ",
            "chapter": "ch. ",
            "section": "sec. ",
            "pp": "pp. ",
            "article_number": "Art. no. ",
            "doi": "doi: ",
            "arxiv_number": "arXiv: ",
        };
        if (attribute) {
            if (lastCharacter === '"') {
                if (attributeType === "series_title") {
                    res = ` (${attribute})`;
                } else if (attributeType === "series") {
                    res = ` ${attribute}${rankNumber(attribute)} Series`;
                } else if (attributeType === "translator") {
                    res = ` (Trans.: ${attribute})`;
                } else if (attributeType === "edition") {
                    res = ` ${attribute}${rankNumber(attribute)} ed.`;
                } else if (attributeType in prefixes) {
                    res = ` ${prefixes[attributeType]}${attribute}`;
                } else {
                    res = ` ${attribute}`;
                }
            } else if (lastCharacter !== '"') {
                if (attributeType === "series_title") {
                    res = ` (${attribute})`;
                } else if (attributeType === "series") {
                    res = `, ${attribute}${rankNumber(attribute)} Series`;
                } else if (attributeType === "translator") {
                    res = `, (Trans.: ${attribute})`;
                } else if (attributeType === "edition") {
                    res = `, ${attribute}${rankNumber(attribute)} ed.`;
                } else if (attributeType in prefixes) {
                    res = `, ${prefixes[attributeType]}${attribute}`;
                } else {
                    res = `, ${attribute}`;
                }
            }
            result.all += res;
            return res;
        }
        return "";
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
    const authorSection = (authors, result) => {
        let res = "";
        if (authors.length > 0) {
            const etAlMaxLength = 6;
            for (let i = 0; i < authors.length; i++) {
                const author = authors[i];
                const lastAuthor = authors.length - 1;
                const secondLastAuthor = authors.length - 2;

                if (author.first_name) {
                    res += initialName(author.first_name);
                    res += ". ";
                }
                if (author.middle_name) {
                    res += initialName(author.middle_name);
                    res += ". ";
                }
                res += capitalizeName(author.last_name);
                if (authors.length >= etAlMaxLength) {
                    res += " et al.";
                    result.all += res;
                    return res;
                }
                if (i !== lastAuthor && authors.length > 2) {
                    res += ",";
                }
                if (i !== lastAuthor) {
                    res += " ";
                }
                if (i === secondLastAuthor) {
                    res += "and ";
                }
            }
        }
        result.all += res;
        return res;
    };
    const editorSection = (editors, result) => {
        let res = "";
        if (editors.length > 0) {
            const lastCharacter = result.all.slice(-1);
            if (lastCharacter === '"') {
                res += " ";
            } else {
                res += ", ";
            }
            for (let i = 0; i < editors.length; i++) {
                const editor = editors[i];
                const lastEditor = editors.length - 1;
                const secondLastEditor = editors.length - 2;
                if (editor.first_name) {
                    res += initialName(editor.first_name);
                    res += ". ";
                }
                if (editor.middle_name) {
                    res += initialName(editor.middle_name);
                    res += ". ";
                }
                res += capitalizeName(editor.last_name);
                if (i !== lastEditor && editors.length > 2) {
                    res += ",";
                }
                if (i !== lastEditor) {
                    res += " ";
                }
                if (i === secondLastEditor) {
                    res += "and ";
                }
            }
            res += ", ";
            if (editors.length > 1) {
                res += "Eds.";
            } else {
                res += "Ed.";
            }
            result.all += res;
            return res;
        }
        return "";
    };
    const sourceExtendedSection = (citation, result) => {
        let res = "";
        res += addCitationSection(citation.source.series_title, "series_title", result);
        res += addCitationSection(citation.source.series, "series", result);
        res += addCitationSection(citation.source.volume_title, "volume_title", result);
        res += addCitationSection(citation.source.volume, "volume", result);
        if (citation.source.conference) {
            res += addCitationSection(citation.source.conference.volume, "volume", result);
            res += addCitationSection(citation.source.conference.issue_number, "issue_number", result);
        }
        if (citation.source.journal) {
            res += addCitationSection(citation.source.journal.volume, "volume", result);
            res += addCitationSection(citation.source.journal.issue_number, "issue_number", result);
        }
        res += addCitationSection(citation.source.patent_number, "patent_number", result);
        res += addCitationSection(citation.standard_number, "standard_number", result);
        res += editorSection(citation.source.editors, result);
        res += addCitationSection(citation.source.edition, "edition", result);
        citation.source.sourceStatuses.forEach((sourceStatus) => {
            if (sourceStatus.id === submittedForPublicationSourceStatusId) {
                res += addCitationSection("submitted for publication", "submitted_for_publication", result);
            } else if (sourceStatus.id === toBePublishedSourceStatusId) {
                res += addCitationSection("to be published", "to_be_published", result);
            } else if (sourceStatus.id === earlyAccessSourceStatusId) {
                res += addCitationSection("early access", "early_access", result);
            }
        });
        return res;
    };
    const thesisSection = (citation, result) => {
        let res = "";
        citation.source.sourceStatuses.forEach((sourceStatus) => {
            if (sourceStatus.id === mastersSourceStatusId) {
                res += ` M.S.`;
            } else if (sourceStatus.id === phdSourceStatusId) {
                res += ` Ph.D.`;
            }
            if (sourceStatus.id === thesisSourceStatusId) {
                res += ` thesis`;
            } else if (sourceStatus.id === dissertationSourceStatusId) {
                res += ` dissertation`;
            }
        });
        result.all += res;
        return res;
    };
    const locationSection = (citation, result) => {
        let res = "";
        if (citation.source.location) {
            const lastCharacter = result.all.slice(-1);
            if (lastCharacter === '"') {
                res += ` `;
            } else {
                res += `, `;
            }
            if (citation.source.location.city) {
                res += `${citation.source.location.city.name}, `;
            }
            if (citation.source.location.state) {
                res += `${citation.source.location.state.name}, `;
            }
            if (citation.source.location.country) {
                res += `${citation.source.location.country.name}`;
            }
            result.all += res;
            return res;
        }
        return "";
    };
    const publisherSection = (citation, result) => {
        let res = "";
        if (citation.source.publisher) {
            const lastCharacter = result.all.slice(-1);
            if (citation.source.location) {
                res += `: ${citation.source.publisher.name}`;
            } else if (lastCharacter === '"') {
                res += ` ${citation.source.publisher.name}`;
            } else {
                res += `, ${citation.source.publisher.name}`;
            }
            result.all += res;
            return res;
        }
        return "";
    };
    const publishedDateSection = (citation, result) => {
        let res = "";
        if (citation.source.published_date || citation.source.conference_date) {
            const lastCharacter = result.all.slice(-1);
            if (lastCharacter === '"') {
                res += ` ${citation.source.published_date || ""}${citation.source.conference_date || ""}`;
            } else {
                res += `, ${citation.source.published_date || ""}${citation.source.conference_date || ""}`;
            }
            result.all += res;
            return res;
        }
        return "";
    };
    const languageSection = (citation, result) => {
        let res = "";
        if (citation.source.language) {
            res += ` (in ${citation.source.language})`;
        }
        result.all += res;
        return res;
    };
    const citationDetailsSection = (citation, result) => {
        let res = "";
        res += addCitationSection(citation.opener, "opener", result);
        res += addCitationSection(citation.chapter, "chapter", result);
        res += addCitationSection(citation.section, "section", result);
        res += addCitationSection(citation.pp, "pp", result);
        res += addCitationSection(citation.source.article_number, "article_number", result);
        res += addCitationSection(citation.source.report_number, "report_number", result);
        res += addCitationSection(citation.closer, "closer", result);
        res += addCitationSection(citation.source.doi, "doi", result);
        res += addCitationSection(citation.source.paper_number, "paper_number", result);
        res += addCitationSection(citation.source.arxiv_number, "arxiv_number", result);
        res += addCitationSection(citation.source.translator, "translator", result);
        return res;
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
        const lastTwoCharacters = result.all.slice(-2);
        if (lastTwoCharacters === ',"') {
            // if citation ends in ," replace with ."
            result.sourceSection = result.sourceSection.slice(0, -2);
            result.sourceSection += `."`;
            return "";
        }
        const lastCharacter = result.all.slice(-1);
        if (lastCharacter === ".") {
            return "";
        }
        return ".";
    };

    return {
        getCitation,
    };
}
