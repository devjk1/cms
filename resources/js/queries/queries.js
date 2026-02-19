import axios from "axios";

const searchSources = async (search) => {
    // TODO handle error, topbar error notification
    const response = await axios.get(route("search.sources", { search: search }));
    return response.data.data;
};
const searchAuthors = async (search) => {
    const response = await axios.get(route("search.authors", { search: search }));
    return response.data.data;
};
const searchEditors = async (search) => {
    const response = await axios.get(route("search.editors", { search: search }));
    return response.data.data;
};
const searchPublishers = async (search) => {
    const response = await axios.get(route("search.publishers", { search: search }));
    return response.data.data;
};
const searchConferences = async (search) => {
    const response = await axios.get(route("search.conferences", { search: search }));
    return response.data.data;
};
const searchJournals = async (search) => {
    const response = await axios.get(route("search.journals", { search: search }));
    return response.data.data;
};
const searchAudios = async (search) => {
    const response = await axios.get(route("search.audios", { search: search }));
    return response.data.data;
};
const searchPdfs = async (search) => {
    const response = await axios.get(route("search.pdfs", { search: search }));
    return response.data.data;
};
const searchImages = async (search) => {
    const response = await axios.get(route("search.images", { search: search }));
    return response.data.data;
};
const searchLocations = async (search) => {
    const response = await axios.get(route("search.locations", { search: search }));
    return response.data.data;
};
const searchStates = async (search) => {
    const response = await axios.get(route("search.states", { search: search }));
    return response.data.data;
};
const searchCountries = async (search) => {
    const response = await axios.get(route("search.countries", { search: search }));
    return response.data.data;
};
const searchTags = async (search) => {
    const response = await axios.get(route("search.tags", { search: search }));
    return response.data.data;
};

export {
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
};
