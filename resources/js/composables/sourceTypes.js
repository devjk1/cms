export function useSourceTypes() {
    const bookSourceTypeId = 1;
    const conferencePresentationSourceTypeId = 2;
    const conferenceProceedingsSourceTypeId = 3;
    const courseSourceTypeId = 4;
    const datasetSourceTypeId = 5;
    const handbookSourceTypeId = 6;
    const lectureSourceTypeId = 7;
    const legalSourceTypeId = 8;
    const newsSourceTypeId = 9;
    const onlineVideoSourceTypeId = 10;
    const patentSourceTypeId = 11;
    const periodicalSourceTypeId = 12;
    const reportSourceTypeId = 13;
    const softwareSourceTypeId = 14;
    const standardSourceTypeId = 15;
    const thesisSourceTypeId = 16;
    const govtDocSourceTypeId = 17;
    const unpublishedSourceTypeId = 18;
    const websiteSourceTypeId = 19;

    const defaultSourceType = () => {
        return {
            source_type_id: null,
            source_type: "",
        };
    };
    const setSourceType = (sourceType, target) => {
        if (sourceType) {
            target.source_type_id = sourceType.id;
            target.source_type = sourceType.name;
        }
    };
    const resetSourceType = (target) => {
        target.source_type_id = null;
        target.source_type = "";
    };

    return {
        bookSourceTypeId,
        conferenceProceedingsSourceTypeId,
        conferencePresentationSourceTypeId,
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
        defaultSourceType,
        setSourceType,
        resetSourceType,
    };
}
