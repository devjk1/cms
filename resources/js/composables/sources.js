import { generateKeyForListRendering, rankNumber } from "@/helpers.js";

export function useSources() {
    const defaultSource = () => {
        return {
            key: generateKeyForListRendering(),
            position: null,
            source_is_disabled: true,
            source_id: null,
            source_title: "",
            published_date: "",
            conference_date: "",
            source_volume: "",
            source_volume_title: "",
            source_series: "",
            source_series_title: "",
            source_edition: "",
            source_doi: "",
            source_paper_number: "",
            source_patent_number: "",
            source_article_number: "",
            source_report_number: "",
            source_arxiv_number: "",
            source_translator: "",
            source_language: "",
        };
    };
    const setSource = (source, target) => {
        if (source) {
            target.source_id = source.id;
            target.source_title = source.name;
            target.published_date = source.published_date;
            target.conference_date = source.conference_date;
            target.source_volume = source.volume;
            target.source_volume_title = source.volume_title;
            target.source_series = source.series;
            target.source_series_title = source.series_title;
            target.source_edition = source.edition;
            target.source_doi = source.doi;
            target.source_paper_number = source.paper_number;
            target.source_patent_number = source.patent_number;
            target.source_article_number = source.article_number;
            target.source_report_number = source.report_number;
            target.source_arxiv_number = source.arxiv_number;
            target.source_translator = source.translator;
            target.source_language = source.language;
        }
    };
    const resetSource = (target) => {
        target.source_id = null;
        target.source_title = "";
        target.published_date = "";
        target.conference_date = "";
        target.source_volume = "";
        target.source_volume_title = "";
        target.source_series = "";
        target.source_series_title = "";
        target.source_edition = "";
        target.source_doi = "";
        target.source_paper_number = "";
        target.source_patent_number = "";
        target.source_article_number = "";
        target.source_report_number = "";
        target.source_arxiv_number = "";
        target.source_translator = "";
        target.source_language = "";
    };
    const sourceExtraDetails = (source) => {
        let result = "";
        let series = source.series ? `${source.series}${rankNumber(source.series)} Series` : "";
        let volume = source.volume ? `vol. ${source.volume}` : "";
        let edition = source.edition ? `${source.edition}${rankNumber(source.edition)} ed.` : "";
        result += series;
        result += result && volume ? ", " + volume : volume;
        result += result && edition ? ", " + edition : edition;
        return result;
    };
    const sourceToString = (name, series, volume, edition) => {
        let result = "";
        if (name) result += name;
        if (series) result += `, ${series}${rankNumber(series)} Series`;
        if (volume) result += `, vol. ${volume}`;
        if (edition) result += `, ${edition}${rankNumber(edition)} ed.`;
        return result;
    };
    return {
        defaultSource,
        setSource,
        resetSource,
        sourceExtraDetails,
        sourceToString,
    };
}
