export function useSourceStatuses() {
    const mastersSourceStatusId = 1;
    const phdSourceStatusId = 2;
    const thesisSourceStatusId = 3;
    const dissertationSourceStatusId = 4;
    const submittedForPublicationSourceStatusId = 5;
    const toBePublishedSourceStatusId = 6;
    const earlyAccessSourceStatusId = 7;
    const unpublishedSourceStatusId = 8;
    const privateCommunicationSourceStatusId = 9;
    const defaultSourceStatuses = () => {
        return {
            status_is_masters: false,
            status_is_phd: false,
            status_is_thesis: false,
            status_is_dissertation: false,
            status_is_submitted_for_publication: false,
            status_is_to_be_published: false,
            status_is_early_access: false,
            status_is_unpublished: false,
            status_is_private_communication: false,
        };
    };
    const setSourceStatuses = (sourceStatuses, target) => {
        if (sourceStatuses.length) {
            sourceStatuses.forEach((sourceStatus) => {
                if (sourceStatus.name === "masters") target.status_is_masters = true;
                if (sourceStatus.name === "phd") target.status_is_phd = true;
                if (sourceStatus.name === "thesis") target.status_is_thesis = true;
                if (sourceStatus.name === "dissertation") target.status_is_dissertation = true;
                if (sourceStatus.name === "submitted for publication") target.status_is_submitted_for_publication = true;
                if (sourceStatus.name === "to be published") target.status_is_to_be_published = true;
                if (sourceStatus.name === "early access") target.status_is_early_access = true;
                if (sourceStatus.name === "unpublished") target.status_is_unpublished = true;
                if (sourceStatus.name === "private communication") target.status_is_private_communication = true;
            });
        }
    };
    const resetSourceStatuses = (target) => {
        target.status_is_masters = false;
        target.status_is_phd = false;
        target.status_is_thesis = false;
        target.status_is_dissertation = false;
        target.status_is_submitted_for_publication = false;
        target.status_is_to_be_published = false;
        target.status_is_early_access = false;
        target.status_is_unpublished = false;
        target.status_is_private_communication = false;
    };
    const toggleIsMasters = (target) => {
        if (target.status_is_masters) {
            resetMastersPhd(target);
            target.status_is_masters = false;
        } else {
            resetMastersPhd(target);
            target.status_is_masters = true;
        }
    };
    const toggleIsPhd = (target) => {
        if (target.status_is_phd) {
            resetMastersPhd(target);
            target.status_is_phd = false;
        } else {
            resetMastersPhd(target);
            target.status_is_phd = true;
        }
    };
    const toggleIsThesis = (target) => {
        if (target.status_is_thesis) {
            resetThesisDissertation(target);
            target.status_is_thesis = false;
        } else {
            resetThesisDissertation(target);
            target.status_is_thesis = true;
        }
    };
    const toggleIsDissertation = (target) => {
        if (target.status_is_dissertation) {
            resetThesisDissertation(target);
            target.status_is_dissertation = false;
        } else {
            resetThesisDissertation(target);
            target.status_is_dissertation = true;
        }
    };
    const toggleIsSubmittedForPublication = (target) => {
        if (target.status_is_submitted_for_publication) {
            resetPublishingStatus(target);
            target.status_is_submitted_for_publication = false;
        } else {
            resetPublishingStatus(target);
            target.status_is_submitted_for_publication = true;
        }
    };
    const toggleIsToBePublished = (target) => {
        if (target.status_is_to_be_published) {
            resetPublishingStatus(target);
            target.status_is_to_be_published = false;
        } else {
            resetPublishingStatus(target);
            target.status_is_to_be_published = true;
        }
    };
    const toggleIsEarlyAccess = (target) => {
        if (target.status_is_early_access) {
            resetPublishingStatus(target);
            target.status_is_early_access = false;
        } else {
            resetPublishingStatus(target);
            target.status_is_early_access = true;
        }
    };
    const toggleIsUnpublished = (target) => {
        if (target.status_is_unpublished) {
            resetUnpublishedStatus(target);
            target.status_is_unpublished = false;
        } else {
            resetUnpublishedStatus(target);
            target.status_is_unpublished = true;
        }
    };
    const toggleIsPrivateCommunication = (target) => {
        if (target.status_is_private_communication) {
            resetUnpublishedStatus(target);
            target.status_is_private_communication = false;
        } else {
            resetUnpublishedStatus(target);
            target.status_is_private_communication = true;
        }
    };
    const resetMastersPhd = (target) => {
        target.status_is_masters = false;
        target.status_is_phd = false;
    };
    const resetThesisDissertation = (target) => {
        target.status_is_thesis = false;
        target.status_is_dissertation = false;
    };
    const resetPublishingStatus = (target) => {
        target.status_is_submitted_for_publication = false;
        target.status_is_to_be_published = false;
        target.status_is_early_access = false;
    };
    const resetUnpublishedStatus = (target) => {
        target.status_is_unpublished = false;
        target.status_is_private_communication = false;
    };
    return {
        mastersSourceStatusId,
        phdSourceStatusId,
        thesisSourceStatusId,
        dissertationSourceStatusId,
        submittedForPublicationSourceStatusId,
        toBePublishedSourceStatusId,
        earlyAccessSourceStatusId,
        unpublishedSourceStatusId,
        privateCommunicationSourceStatusId,
        defaultSourceStatuses,
        setSourceStatuses,
        resetSourceStatuses,
        toggleIsMasters,
        toggleIsPhd,
        toggleIsThesis,
        toggleIsDissertation,
        toggleIsSubmittedForPublication,
        toggleIsToBePublished,
        toggleIsEarlyAccess,
        toggleIsUnpublished,
        toggleIsPrivateCommunication,
    };
}
