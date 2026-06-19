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
            beforeChapterSection: "",
            chapterSection: "",
            afterChapterSection: "",
            govtDocJournalSection: "",
            beforeSourceSection: "",
            sourceSection: "",
            languageSection: "",
            afterSourceSection: "",
            sourceExtendedSection: "",
            thesisSection: "",
            journalSection: "",
            journalDetailsSection: "",
            journalStatusSection: "",
            beforeConferenceSection: "",
            conferenceSection: "",
            conferenceDetailsSection: "",
            editorSection: "",
            locationSection: "",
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
        // result.all += result.publishedDateSection;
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
        console.log(citation)
        console.log(result)
        console.log(result.all)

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
        // if (citation.source.conference_date) {
        //     result.conferenceDateSection = `, ${citation.source.conference_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)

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
        // if (citation.source.conference_date) {
        //     result.conferenceDateSection = `, ${citation.source.conference_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)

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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
        result.citationDetailsSection = citationDetailsSection(citation, result);
        result.endSection = endSection(result);
        result.all +=
            result.endSection
        ;
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (result.publisherSection) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // } else {
        //     result.publishedDateSection = ` ${citation.source.published_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.published_date) {
        //     result.publishedDateSection = `, ${citation.source.published_date}`;
        // }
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // lastCharacter = result.all.slice(-1);
        // if (citation.source.published_date) {
        //     if (lastCharacter === '"') {
        //         result.publishedDateSection = ` ${citation.source.published_date}`;
        //     } else {
        //         result.publishedDateSection = `, ${citation.source.published_date}`;
        //     }
        // }
        // result.all += result.publishedDateSection;
        result.citationDetailsSection = citationDetailsSection(citation, result);
        // const paperNumberSection = addCitationSection(citation.source.paper_number, "paperNumber", result);
        // result.citationDetailsSection += paperNumberSection;
        // result.all += paperNumberSection;
        // const arxivNumberSection = addCitationSection(citation.source.arxiv_number, "arxivNumber", result);
        // result.citationDetailsSection += arxivNumberSection;
        // result.all += arxivNumberSection;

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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        console.log(citation)
        console.log(result)
        console.log(result.all)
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
        // if (citation.source.series_title) {
        //     res += ` (${citation.source.series_title})`;
        // }
        res += addCitationSection(citation.source.series, "series", result);
        // if (citation.source.series) {
        //     res += `, ${citation.source.series}${rankNumber(citation.source.series)} Series`;
        // }
        res += addCitationSection(citation.source.volume_title, "volume_title", result);
        // if (citation.source.volume_title) {
        //     res += `, ${citation.source.volume_title}`;
        // }
        res += addCitationSection(citation.source.volume, "volume", result);
        // if (citation.source.volume) {
        //     res += `, vol. ${citation.source.volume}`;
        // }
        if (citation.source.conference) {
            res += addCitationSection(citation.source.conference.volume, "volume", result);
            res += addCitationSection(citation.source.conference.issue_number, "issue_number", result);
        }
        // if (citation.source.conference && citation.source.conference.volume) {
        //     res += `, vol. ${citation.source.conference.volume}`;
        // }
        if (citation.source.journal) {
            res += addCitationSection(citation.source.journal.volume, "volume", result);
            res += addCitationSection(citation.source.journal.issue_number, "issue_number", result);
        }
        // if (citation.source.journal && citation.source.journal.volume) {
        //     res += `, vol. ${citation.source.journal.volume}`;
        // }
        // if (citation.source.conference && citation.source.conference.issue_number) {
        //     res += `, no. ${citation.source.conference.issue_number}`;
        // }
        // if (citation.source.journal && citation.source.journal.issue_number) {
        //     res += `, no. ${citation.source.journal.issue_number}`;
        // }
        res += addCitationSection(citation.source.patent_number, "patent_number", result);
        // if (citation.source.patent_number) {
        //     res += ` ${citation.source.patent_number}`;
        // }
        res += addCitationSection(citation.standard_number, "standard_number", result);
        // if (citation.standard_number) {
        //     res += `, ${citation.standard_number}`;
        // }
        res += editorSection(citation.source.editors, result);
        res += addCitationSection(citation.source.edition, "edition", result);
        citation.source.sourceStatuses.forEach((sourceStatus) => {
            if (sourceStatus.id === submittedForPublicationSourceStatusId) {
                res += addCitationSection("submitted for publication", "submitted_for_publication", result);
                // citation.source.journal && citation.source.journal.name
                //     ? result += `, submitted for publication`
                //     : result += ` submitted for publication`;
            } else if (sourceStatus.id === toBePublishedSourceStatusId) {
                res += addCitationSection("to be published", "to_be_published", result);
                // citation.source.journal && citation.source.journal.name
                //     ? result += `, to be published`
                //     : result += ` to be published`;
            } else if (sourceStatus.id === earlyAccessSourceStatusId) {
                res += addCitationSection("early access", "early_access", result);
                // citation.source.journal && citation.source.journal.name
                //     ? result += `, early access`
                //     : result += ` early access`;
            }
        });
        // if (citation.source.edition) {
        //     res += `, ${citation.source.edition}${rankNumber(citation.source.edition)} ed.`;
        // }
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
            // [reportSourceTypeId].includes(citation.source.sourceType.id)
            //     ? res += " "
            //     : res += ", ";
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
            // if (citation.source.location) {
            //     res += `: `;
            // } else if ([newsSourceTypeId, reportSourceTypeId].includes(citation.source.sourceType.id)) {
            //     res += " ";
            // } else {
            //     res += `, `;
            // }
            // res += `${citation.source.publisher.name}`;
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
            // if ([reportSourceTypeId].includes(citation.source.sourceType.id)) {
            //     if (!citation.source.location && !citation.source.publisher) {
            //         res += ` ${citation.source.published_date}`;
            //     } else {
            //         res += `, ${citation.source.published_date}`
            //     }
            // } else {
            //     res += `, ${citation.source.published_date}`
            // }
        }
        return "";
    };
    const languageSection = (citation, result) => {
        let res = "";
        if (citation.source.language) {
            res += ` (in ${citation.source.language})`;
            // if (citation.source.sourceType.id === bookSourceTypeId) {
            //     res += ` (in ${citation.source.language})`;
            // } else {
            //     res += ` (in ${citation.source.language}),`;
            // }
        }
        result.all += res;
        return res;
    };
    const citationDetailsSection = (citation, result) => {
        let res = "";
        res += addCitationSection(citation.opener, "opener", result);
        // if (citation.opener) {
        //     result += `, ${citation.opener}`;
        // }
        res += addCitationSection(citation.chapter, "chapter", result);
        // if (citation.chapter) {
        //     result += `, ch. ${citation.chapter}`;
        // }
        res += addCitationSection(citation.section, "section", result);
        // if (citation.section) {
        //     result += `, sec. ${citation.section}`;
        // }
        res += addCitationSection(citation.pp, "pp", result);
        // if (citation.pp) {
        //     result += `, pp. ${citation.pp}`;
        // }
        res += addCitationSection(citation.source.article_number, "article_number", result);
        // if (citation.source.article_number) {
        //     result += `, Art. no. ${citation.source.article_number}`;
        // }
        res += addCitationSection(citation.source.report_number, "report_number", result);
        // if (citation.source.report_number) {
        //     result += `, ${citation.source.report_number}`;
        // }
        res += addCitationSection(citation.closer, "closer", result);
        // if (citation.closer) {
        //     result += ` ${citation.closer}`;
        // }
        // if (citation.source.doi) {
        //     result += `, doi: ${citation.source.doi}`;
        // }
        res += addCitationSection(citation.source.doi, "doi", result);
        res += addCitationSection(citation.source.paper_number, "paper_number", result);
        // if (citation.source.paper_number) {
        //     result += `, ${citation.source.paper_number}`;
        // }
        res += addCitationSection(citation.source.arxiv_number, "arxiv_number", result);
        // if (citation.source.arxiv_number) {
        //     result += `, arXiv: ${citation.source.arxiv_number}`;
        // }
        res += addCitationSection(citation.source.translator, "translator", result);
        // if (citation.source.translator) {
        //     result += ` (Trans.: ${citation.source.translator})`;
        // }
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
        // source type checks and previous parts checks (publisher, location, etc)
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
        // if (lastCharacter === '"') {
        //     return "";
        // }
        return ".";
    };

    // some sections maybe not only have one solution like author/editorSection
    // check other sections for punctuation between sections e.g. citation.authorSection, citation.sourceSection, etc.
    return {
        getCitation,
    };
}
