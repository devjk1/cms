import { useConferences } from "@/composables/conferences.js";
import { useJournals } from "@/composables/journals.js";
import { useLocations } from "@/composables/locations.js";
import { usePublishers } from "@/composables/publishers.js";
import { useSources } from "@/composables/sources.js";
import { useSourceStatuses } from "@/composables/sourceStatuses.js";
import { useSourceTypes } from "@/composables/sourceTypes.js";
import { generateKeyForListRendering } from "@/helpers.js";
import { computed, ref } from "vue";
const { defaultSource, setSource, resetSource } = useSources();
const { defaultSourceType, setSourceType, resetSourceType } = useSourceTypes();
const { defaultSourceStatuses, setSourceStatuses, resetSourceStatuses } = useSourceStatuses();
const { defaultPublisher, setPublisher, resetPublisher } = usePublishers();
const { defaultJournal, setJournal, resetJournal } = useJournals();
const { defaultLocation, setLocation, resetLocation } = useLocations();
const { defaultConference, setConference, resetConference } = useConferences();
export function useEditors(showDifferentCitationColors) {
    const editors = ref([]);
    const citations = ref([]);
    const deletedCitationNodes = ref([]);
    const citationPosition = ref(0);
    const wasCitationDeleted = ref(false);
    const editedEditorsCount = ref(0);
    const resetDeleteCitation = ref(false);
    const citationColor = "rgb(103 232 249)";
    const citationDuplicateColor = computed(() => {
        const duplicateColor = "rgb(190 242 100)";
        return showDifferentCitationColors.value ? duplicateColor : citationColor;
    });

    const initEditors = (loadedParts) => {
        loadedParts.forEach((part) => {
            addEditor(part.partType.name, part);
        });
    };
    const initCitations = (loadedCitations) => {
        loadedCitations.forEach((citation) => {
            addCitation(citation);
        });
    };
    const defaultEditor = () => {
        return {
            id: null,
            position: 0,
            type: "default",
            key: generateKeyForListRendering(),
            text: "",
        };
    };
    const defaultAuthor = () => {
        return {
            id: null,
            position: 0,
            key: generateKeyForListRendering(),
            last_name: "",
            first_name: "",
            middle_name: "",
        };
    };
    const defaultBookEditor = () => {
        return {
            id: null,
            position: 0,
            key: generateKeyForListRendering(),
            last_name: "",
            first_name: "",
            middle_name: "",
        };
    };
    const defaultCitation = () => {
        const defaultCitation = {
            id: null,
            position: citationPosition.value,
            showing: false,
            key: generateKeyForListRendering(),
            citation_chapter_title: "",
            citation_chapter: "",
            citation_section: "",
            citation_pp: "",
            citation_standard_number: "",
            citation_opener: "",
            citation_closer: "",
            accessed_date: "",
            accessed_url: "",
            archived_url: "",
            accessed_medium: "",
            authors: [defaultAuthor()],
            editors: [defaultBookEditor()],
        };

        return {
            ...defaultSource(),
            ...defaultSourceType(),
            ...defaultSourceStatuses(),
            ...defaultPublisher(),
            ...defaultJournal(),
            ...defaultLocation(),
            ...defaultConference(),
            ...defaultCitation,
        };
    };
    const defaultPartList = () => {
        return {
            id: null,
            position: 0,
            key: generateKeyForListRendering(),
            partListItems: [],
        };
    };
    const defaultPartListItem = () => {
        return {
            id: null,
            position: 0,
            key: generateKeyForListRendering(),
            text: "",
        };
    };
    const defaultAudio = () => {
        return {
            id: null,
            pivot_id: null,
            position: 0,
            name: "",
            file: null,
            // path: null,
            // content_type: null,
            // content_size: null,
            // is_uploaded: false,
            // upload_progress: 0,
            // upload_error: false,
            // signed_url: null,
            // signed_url_headers: null,
            key: generateKeyForListRendering(),
        };
    };
    const defaultPdf = () => {
        return {
            id: null,
            pivot_id: null,
            position: 0,
            name: "",
            file: null,
            // path: null,
            // content_type: null,
            // content_size: null,
            // is_uploaded: false,
            // upload_progress: 0,
            // upload_error: false,
            // signed_url: null,
            // signed_url_headers: null,
            key: generateKeyForListRendering(),
        };
    };
    const defaultImage = () => {
        return {
            id: null,
            pivot_id: null,
            position: 0,
            name: "",
            file: null,
            alt: "",
            legend: "",
            url: "",
            previewUrl: "",
            // path: null,
            // content_type: null,
            // content_size: null,
            // is_uploaded: false,
            // upload_progress: 0,
            // upload_error: false,
            // signed_url: null,
            // signed_url_headers: null,
            key: generateKeyForListRendering(),
        };
    };
    const defaultContact = () => {
        return {
            id: null,
            name: "",
            title: "",
            email: "",
            file: null,
        };
    };
    const setCitation = (citation, target) => {
        target.id = citation.id;
        target.position = citation.position;
        target.citation_chapter_title = citation.chapter_title;
        target.citation_chapter = citation.chapter;
        target.citation_section = citation.section;
        target.citation_pp = citation.pp;
        target.citation_standard_number = citation.standard_number;
        target.citation_opener = citation.opener;
        target.citation_closer = citation.closer;
        target.accessed_date = citation.accessed_date;
        target.accessed_url = citation.accessed_url;
        target.archived_url = citation.archived_url;
        target.accessed_medium = citation.accessed_medium;
        target.html_element_id = citation.html_element_id;
    };
    const addCitation = (citation = null) => {
        if (citation) {
            citations.value[citation.position] = defaultCitation();
            setCitation(citation, citations.value[citation.position]);

            resetSource(citations.value[citation.position]);
            resetSourceType(citations.value[citation.position]);
            resetSourceStatuses(citations.value[citation.position]);
            resetPublisher(citations.value[citation.position]);
            resetJournal(citations.value[citation.position]);
            resetLocation(citations.value[citation.position]);
            resetConference(citations.value[citation.position]);
            resetAuthors(citations.value[citation.position]);
            resetBookEditors(citations.value[citation.position]);

            setSource(citation.source, citations.value[citation.position]);
            setSourceType(citation.source.sourceType, citations.value[citation.position]);
            setSourceStatuses(citation.source.sourceStatuses, citations.value[citation.position]);
            setPublisher(citation.source.publisher, citations.value[citation.position]);
            setJournal(citation.source.journal, citations.value[citation.position]);
            setLocation(citation.source.location, citations.value[citation.position]);
            setConference(citation.source.conference, citations.value[citation.position]);
            setAuthors(citation.source.authors, citations.value[citation.position]);
            setBookEditors(citation.source.editors, citations.value[citation.position]);
        } else {
            citations.value[citationPosition.value] = defaultCitation();
        }
        resetCitationCount();
    };
    const setSourceFull = (source, target) => {
        setSource(source, target);
        setSourceType(source.sourceType, target);
        setSourceStatuses(source.sourceStatuses, target);
        setPublisher(source.publisher, target);
        setJournal(source.journal, target);
        setLocation(source.location, target);
        setConference(source.conference, target);
        setAuthors(source.authors, target);
        setBookEditors(source.editors, target);
    };
    const resetSourceFull = (target) => {
        resetSource(target);
        resetSourceType(target);
        resetSourceStatuses(target);
        resetPublisher(target);
        resetJournal(target);
        resetLocation(target);
        resetConference(target);
        resetAuthors(target);
        resetBookEditors(target);
        target.authors = [defaultAuthor()];
        target.editors = [defaultBookEditor()];
    };
    const addEditor = (type, existingEditor = null) => {
        const editor = defaultEditor();
        if (existingEditor) {
            editor.type = existingEditor.partType.name;
            editor.id = existingEditor.id;
            editor.position = existingEditor.position;
            editor.text = existingEditor.text;
        } else {
            editor.type = type;
            editor.position = editors.value.length;
        }
        editors.value[editor.position] = editor;

        if (editor.type === "list") {
            editor.partLists = [];
            if (existingEditor) {
                existingEditor.partLists.forEach((existingList) => {
                    addPartList(editor.position, existingList);
                });
            } else {
                addPartList(editor.position);
            }
        }
        if (editor.type === "audio") {
            editor.audios = [];
            if (existingEditor) {
                existingEditor.audios.forEach((existingAudio) => {
                    addAudio(editor.position, existingAudio);
                });
            } else {
                addAudio(editor.position);
            }
        }
        if (editor.type === "pdf") {
            editor.pdfs = [];
            if (existingEditor) {
                existingEditor.pdfs.forEach((existingPdf) => {
                    addPdf(editor.position, existingPdf);
                });
            } else {
                addPdf(editor.position);
            }
        }
        if (editor.type === "image") {
            editor.images = [];
            if (existingEditor) {
                existingEditor.images.forEach((existingImage) => {
                    addImage(editor.position, existingImage);
                });
            } else {
                addImage(editor.position);
            }
        }
        if (editor.type === "figure") {
            editor.images = [];
            if (existingEditor) {
                existingEditor.images.forEach((existingImage) => {
                    addImage(editor.position, existingImage);
                });
            } else {
                addImage(editor.position);
            }
        }
        if (editor.type === "contact") {
            editor.contact = defaultContact();
            if (existingEditor) {
                editor.contact.id = existingEditor.contact.id;
                editor.contact.name = existingEditor.contact.name;
                editor.contact.title = existingEditor.contact.title;
                editor.contact.email = existingEditor.contact.email;
            }
        }
    };
    const addEditorAtPosition = (editorType, currentEditorPosition) => {
        const newEditorPosition = currentEditorPosition + 1;
        editors.value.forEach((editor) => {
            if (editor.position > currentEditorPosition) editor.position++;
        });
        editors.value.splice(newEditorPosition, 0, defaultEditor());
        editors.value[newEditorPosition].type = editorType;
        editors.value[newEditorPosition].position = newEditorPosition;
        if (editorType === "list") {
            editors.value[newEditorPosition].partLists = [];
            addPartList(newEditorPosition);
        }
        if (editorType === "audio") {
            editors.value[newEditorPosition].audios = [];
            addAudio(newEditorPosition);
        }
        if (editorType === "pdf") {
            editors.value[newEditorPosition].pdfs = [];
            addPdf(newEditorPosition);
        }
        if (editorType === "image") {
            editors.value[newEditorPosition].images = [];
            addImage(newEditorPosition);
        }
        if (editorType === "figure") {
            editors.value[newEditorPosition].images = [];
            addImage(newEditorPosition);
        }
    };
    const addPartList = (editorPosition, existingPartList = null) => {
        const partListsLength = editors.value[editorPosition].partLists.length;
        if (partListsLength >= 12) return;
        if (existingPartList) {
            editors.value[editorPosition].partLists[existingPartList.position] = defaultPartList();
            editors.value[editorPosition].partLists[existingPartList.position].id = existingPartList.id;
            editors.value[editorPosition].partLists[existingPartList.position].position = existingPartList.position;
            existingPartList.partListItems.forEach((partListItem) => {
                addPartListItem(editorPosition, existingPartList.position, partListItem);
            });
        } else {
            editors.value[editorPosition].partLists[partListsLength] = defaultPartList();
            editors.value[editorPosition].partLists[partListsLength].position = partListsLength;
            editors.value[editorPosition].partLists[partListsLength].partListItems[0] = defaultPartListItem();
            editors.value[editorPosition].partLists[partListsLength].partListItems[0].position = 0;
        }
    };
    const addPartListItem = (editorPosition, partListPosition, existingPartListItem = null) => {
        const partListItemsLength = editors.value[editorPosition].partLists[partListPosition].partListItems.length;
        if (existingPartListItem) {
            editors.value[editorPosition].partLists[partListPosition].partListItems[existingPartListItem.position] = defaultPartListItem();
            editors.value[editorPosition].partLists[partListPosition].partListItems[existingPartListItem.position].id = existingPartListItem.id;
            editors.value[editorPosition].partLists[partListPosition].partListItems[existingPartListItem.position].position =
                existingPartListItem.position;
            editors.value[editorPosition].partLists[partListPosition].partListItems[existingPartListItem.position].text = existingPartListItem.text;
        } else {
            editors.value[editorPosition].partLists[partListPosition].partListItems[partListItemsLength] = defaultPartListItem();
            editors.value[editorPosition].partLists[partListPosition].partListItems[partListItemsLength].position = partListItemsLength;
        }
    };
    const listItemEmptyLength = 7;
    const partListColSpanWidth = (partListsLength) => {
        if (partListsLength < 4) return "col-span-4";
        if (partListsLength === 4) return "col-span-3";
        if (partListsLength <= 6) return "col-span-2";
        return "col-span-1";
    };
    const partListColSpan = (partListsLength) => {
        if (partListsLength < 4) return 4;
        if (partListsLength === 4) return 3;
        if (partListsLength <= 6) return 2;
        return 1;
    };
    const partListItemColStart = (partListPosition, colSpan) => {
        return partListPosition * colSpan + 1;
    };
    const partListItemColEnd = (colSpan, colStart) => {
        return colStart + colSpan;
    };
    const partListItemRowStart = (partListItemPosition) => {
        return partListItemPosition + 1;
    };
    const partListItemRowEnd = (partListItemPosition) => {
        return partListItemPosition + 2;
    };
    const partListItemStartEndStyle = (partListPosition, partListItemPosition, partListsLength) => {
        const colSpan = partListColSpan(partListsLength);
        const colStart = partListItemColStart(partListPosition, colSpan);
        const colEnd = partListItemColEnd(colSpan, colStart);
        const rowStart = partListItemRowStart(partListItemPosition);
        const rowEnd = partListItemRowEnd(partListItemPosition);

        return {
            gridColumnStart: colStart,
            gridColumnEnd: colEnd,
            gridRowStart: rowStart,
            gridRowEnd: rowEnd,
        };
    };
    // const addListChild = (editorPosition, child = null) => {
    //     if (child) {
    //         editors.value[editorPosition].children[child.position] = defaultList();
    //         editors.value[editorPosition].children[child.position].id = child.id;
    //         editors.value[editorPosition].children[child.position].position = child.position;
    //         editors.value[editorPosition].children[child.position].text = child.text;
    //     } else {
    //         const childrenLength = editors.value[editorPosition].children.length;
    //         editors.value[editorPosition].children[childrenLength] = defaultList();
    //         editors.value[editorPosition].children[childrenLength].position = childrenLength;
    //     }
    // };
    const addAudio = (editorPosition, audio = null) => {
        if (audio) {
            editors.value[editorPosition].audios[audio.position] = defaultAudio();
            editors.value[editorPosition].audios[audio.position].id = audio.id;
            editors.value[editorPosition].audios[audio.position].pivot_id = audio.pivot_id;
            editors.value[editorPosition].audios[audio.position].name = audio.name;
            editors.value[editorPosition].audios[audio.position].path = audio.path;
            editors.value[editorPosition].audios[audio.position].position = audio.position;
            editors.value[editorPosition].audios[audio.position].content_type = audio.content_type;
            editors.value[editorPosition].audios[audio.position].content_size = audio.content_size;
        } else {
            const audiosLength = editors.value[editorPosition].audios.length;
            editors.value[editorPosition].audios[audiosLength] = defaultAudio();
            editors.value[editorPosition].audios[audiosLength].position = audiosLength;
        }
    };
    const addPdf = (editorPosition, pdf = null) => {
        if (pdf) {
            editors.value[editorPosition].pdfs[pdf.position] = defaultPdf();
            editors.value[editorPosition].pdfs[pdf.position].id = pdf.id;
            editors.value[editorPosition].pdfs[pdf.position].pivot_id = pdf.pivot_id;
            editors.value[editorPosition].pdfs[pdf.position].name = pdf.name;
            editors.value[editorPosition].pdfs[pdf.position].path = pdf.path;
            editors.value[editorPosition].pdfs[pdf.position].position = pdf.position;
            editors.value[editorPosition].pdfs[pdf.position].content_type = pdf.content_type;
            editors.value[editorPosition].pdfs[pdf.position].content_size = pdf.content_size;
        } else {
            const pdfsLength = editors.value[editorPosition].pdfs.length;
            editors.value[editorPosition].pdfs[pdfsLength] = defaultPdf();
            editors.value[editorPosition].pdfs[pdfsLength].position = pdfsLength;
        }
    };
    const addImage = (editorPosition, image = null) => {
        if (image) {
            editors.value[editorPosition].images[image.position] = defaultImage();
            editors.value[editorPosition].images[image.position].id = image.id;
            editors.value[editorPosition].images[image.position].pivot_id = image.pivot_id;
            editors.value[editorPosition].images[image.position].name = image.name;
            editors.value[editorPosition].images[image.position].path = image.path;
            editors.value[editorPosition].images[image.position].alt = image.alt;
            editors.value[editorPosition].images[image.position].legend = image.legend;
            editors.value[editorPosition].images[image.position].position = image.position;
            editors.value[editorPosition].images[image.position].url = image.url;
        } else {
            const imagesLength = editors.value[editorPosition].images.length;
            editors.value[editorPosition].images[imagesLength] = defaultImage();
            editors.value[editorPosition].images[imagesLength].position = imagesLength;
        }
    };
    const deleteEditor = (editorPosition) => {
        editors.value.splice(editorPosition, 1);
        // reorder editors after editor is deleted
        editors.value.forEach((editor) => {
            if (editor.position > editorPosition) editor.position--;
        });
    };
    const deletePartList = (editorPosition, listPosition) => {
        const lists = editors.value[editorPosition].partLists;
        lists.forEach((list) => {
            if (list.position > listPosition) list.position--;
        });
        lists.splice(listPosition, 1);
    };
    const deletePartListItem = (editorPosition, listPosition, listItemPosition) => {
        const listItems = editors.value[editorPosition].partLists[listPosition].partListItems;
        listItems.forEach((listItem) => {
            if (listItem.position > listItemPosition) listItem.position--;
        });
        listItems.splice(listItemPosition, 1);
    };
    const deleteAudio = (editorPosition, audioPosition) => {
        editors.value[editorPosition].audios.forEach((audio) => {
            if (audio.position > audioPosition) audio.position--;
        });
        editors.value[editorPosition].audios.splice(audioPosition, 1);
    };
    const deletePdf = (editorPosition, pdfPosition) => {
        editors.value[editorPosition].pdfs.forEach((pdf) => {
            if (pdf.position > pdfPosition) pdf.position--;
        });
        editors.value[editorPosition].pdfs.splice(pdfPosition, 1);
    };
    const deleteImage = (editorPosition, imagePosition) => {
        editors.value[editorPosition].images.forEach((image) => {
            if (image.position > imagePosition) image.position--;
        });
        editors.value[editorPosition].images.splice(imagePosition, 1);
    };
    const deleteAuthor = (citationPosition, authorPosition) => {
        citations.value[citationPosition].authors.splice(authorPosition, 1);
        citations.value[citationPosition].authors.forEach((author) => {
            if (author.position > authorPosition) author.position--;
        });
    };
    const deleteBookEditor = (citationPosition, editorPosition) => {
        citations.value[citationPosition].editors.splice(editorPosition, 1);
        citations.value[citationPosition].editors.forEach((editor) => {
            if (editor.position > editorPosition) editor.position--;
        });
    };
    const authorToString = (lastName, firstName, middleName) => {
        let result = "";
        if (lastName) result += lastName;
        if (firstName) result += `, ${firstName}`;
        if (middleName) result += ` ${middleName}`;
        return result;
    };
    const bookEditorToString = (lastName, firstName, middleName) => {
        let result = "";
        if (lastName) result += lastName;
        if (firstName) result += `, ${firstName}`;
        if (middleName) result += ` ${middleName}`;
        return result;
    };
    const moveUpEditor = (editorPosition) => {
        if (editorPosition > 0) {
            let swappedEditor = editors.value[editorPosition - 1];
            editors.value[editorPosition].position = editorPosition - 1;
            editors.value[swappedEditor.position] = editors.value[editorPosition];
            editors.value[editorPosition] = swappedEditor;
            editors.value[editorPosition].position = editorPosition;
        }
    };
    const moveDownEditor = (editorPosition) => {
        if (editorPosition < editors.value.length - 1) {
            let swappedEditor = editors.value[editorPosition + 1];
            editors.value[editorPosition].position = editorPosition + 1;
            editors.value[swappedEditor.position] = editors.value[editorPosition];
            editors.value[editorPosition] = swappedEditor;
            editors.value[editorPosition].position = editorPosition;
        }
    };
    const moveUpChildEditor = (editorPosition, childPosition) => {
        const editor = editors.value[editorPosition];
        const types = {
            list: (editor) => editor.partLists,
            audio: (editor) => editor.audios,
            pdf: (editor) => editor.pdfs,
            image: (editor) => editor.images,
        };
        const editorChildren = types[editor.type](editor);
        if (childPosition > 0) {
            let swappedChild = editorChildren[childPosition - 1];
            editorChildren[childPosition].position = childPosition - 1;
            editorChildren[swappedChild.position] = editorChildren[childPosition];
            editorChildren[childPosition] = swappedChild;
            editorChildren[childPosition].position = childPosition;
        }
    };
    const moveDownChildEditor = (editorPosition, childPosition) => {
        const editor = editors.value[editorPosition];
        const types = {
            list: (editor) => editor.partLists,
            audio: (editor) => editor.audios,
            pdf: (editor) => editor.pdfs,
            image: (editor) => editor.images,
        };
        const editorChildren = types[editor.type](editor);
        if (childPosition < editorChildren.length - 1) {
            let swappedChild = editorChildren[childPosition + 1];
            editorChildren[childPosition].position = childPosition + 1;
            editorChildren[swappedChild.position] = editorChildren[childPosition];
            editorChildren[childPosition] = swappedChild;
            editorChildren[childPosition].position = childPosition;
        }
    };
    const moveUpListItemEditor = (editorPosition, listPosition, listItemPosition) => {
        const listItems = editors.value[editorPosition].partLists[listPosition].partListItems;
        if (listItemPosition > 0) {
            let swappedListItem = listItems[listItemPosition - 1];
            listItems[listItemPosition].position = listItemPosition - 1;
            listItems[swappedListItem.position] = listItems[listItemPosition];
            listItems[listItemPosition] = swappedListItem;
            listItems[listItemPosition].position = listItemPosition;
        }
    };
    const moveDownListItemEditor = (editorPosition, listPosition, listItemPosition) => {
        const listItems = editors.value[editorPosition].partLists[listPosition].partListItems;
        if (listItemPosition < listItems.length - 1) {
            let swappedListItem = listItems[listItemPosition + 1];
            listItems[listItemPosition].position = listItemPosition + 1;
            listItems[swappedListItem.position] = listItems[listItemPosition];
            listItems[listItemPosition] = swappedListItem;
            listItems[listItemPosition].position = listItemPosition;
        }
    };
    const moveUpAuthor = (citationPosition, authorPosition) => {
        if (authorPosition > 0) {
            let swappedAuthor = citations.value[citationPosition].authors[authorPosition - 1];
            citations.value[citationPosition].authors[authorPosition].position = authorPosition - 1;
            citations.value[citationPosition].authors[swappedAuthor.position] = citations.value[citationPosition].authors[authorPosition];
            citations.value[citationPosition].authors[authorPosition] = swappedAuthor;
            citations.value[citationPosition].authors[authorPosition].position = authorPosition;
        }
    };
    const moveDownAuthor = (citationPosition, authorPosition) => {
        if (authorPosition + 1 < citations.value[citationPosition].authors.length) {
            let swappedAuthor = citations.value[citationPosition].authors[authorPosition + 1];
            citations.value[citationPosition].authors[authorPosition].position = authorPosition + 1;
            citations.value[citationPosition].authors[swappedAuthor.position] = citations.value[citationPosition].authors[authorPosition];
            citations.value[citationPosition].authors[authorPosition] = swappedAuthor;
            citations.value[citationPosition].authors[authorPosition].position = authorPosition;
        }
    };
    const moveUpBookEditor = (citationPosition, editorPosition) => {
        if (editorPosition > 0) {
            let swappedBookEditor = citations.value[citationPosition].editors[editorPosition - 1];
            citations.value[citationPosition].editors[editorPosition].position = editorPosition - 1;
            citations.value[citationPosition].editors[swappedBookEditor.position] = citations.value[citationPosition].editors[editorPosition];
            citations.value[citationPosition].editors[editorPosition] = swappedBookEditor;
            citations.value[citationPosition].editors[editorPosition].position = editorPosition;
        }
    };
    const moveDownBookEditor = (citationPosition, editorPosition) => {
        if (editorPosition + 1 < citations.value[citationPosition].editors.length) {
            let swappedBookEditor = citations.value[citationPosition].editors[editorPosition + 1];
            citations.value[citationPosition].editors[editorPosition].position = editorPosition + 1;
            citations.value[citationPosition].editors[swappedBookEditor.position] = citations.value[citationPosition].editors[editorPosition];
            citations.value[citationPosition].editors[editorPosition] = swappedBookEditor;
            citations.value[citationPosition].editors[editorPosition].position = editorPosition;
        }
    };
    const resetCitationCount = () => {
        citationPosition.value = citations.value.length;
    };
    const requestEditorsToEditCitationNodes = () => {
        wasCitationDeleted.value = true;
    };
    const editCitationNode = (citationNode, oldCitationPosition) => {
        citationNode.setAttribute({
            href: `#citation-${oldCitationPosition}`,
            "data-position": oldCitationPosition - 1,
        });
        citationNode.content = `[${oldCitationPosition}]`;
    };
    const removeNullCitations = () => {
        citations.value = citations.value.filter((citation) => citation);
    };
    const resetCitationPositions = () => {
        citations.value.forEach((citation, index) => {
            citation.position = index;
        });
    };
    const deleteCitation = () => {
        deletedCitationNodes.value.forEach((deletedCitation) => {
            const position = deletedCitation.node.attrs["data-position"];
            citations.value.splice(position, 1, null);
        });
        removeNullCitations();

        resetCitationPositions();
        resetCitationCount();
        requestEditorsToEditCitationNodes();
    };
    const increaseEditedEditorsCount = () => {
        editedEditorsCount.value++;
    };
    const resetWasCitationDeleted = () => {
        wasCitationDeleted.value = false;
    };
    const resetEditedEditorsCount = () => {
        editedEditorsCount.value = 0;
    };
    const requestEditorsToResetAfterDeleteCitation = () => {
        resetDeleteCitation.value = true;
    };
    const resetResetDeleteCitation = () => {
        resetDeleteCitation.value = false;
    };
    const checkIfAllCitationNodesWereEdited = () => {
        if (editedEditorsCount.value >= editors.value.length) {
            resetDeletedCitationNodes();
            resetEditedEditorsCount();
            resetWasCitationDeleted();
            requestEditorsToResetAfterDeleteCitation();
        }
    };
    const addAuthor = (citationPosition, author = null) => {
        if (author) {
            citations.value[citationPosition].authors[author.position] = {
                id: author.id,
                position: author.position,
                key: generateKeyForListRendering(),
                last_name: author.last_name,
                first_name: author.first_name,
                middle_name: author.middle_name,
            };
        } else {
            const authorsSize = citations.value[citationPosition].authors.length;
            citations.value[citationPosition].authors[authorsSize] = defaultAuthor();
            citations.value[citationPosition].authors[authorsSize].position = authorsSize;
        }
    };
    const addBookEditor = (citationPosition, bookEditor = null) => {
        if (bookEditor) {
            citations.value[citationPosition].editors[bookEditor.position] = {
                id: bookEditor.id,
                position: bookEditor.position,
                key: generateKeyForListRendering(),
                last_name: bookEditor.last_name,
                first_name: bookEditor.first_name,
                middle_name: bookEditor.middle_name,
            };
        } else {
            const bookEditorsSize = citations.value[citationPosition].editors.length;
            citations.value[citationPosition].editors[bookEditorsSize] = defaultBookEditor();
            citations.value[citationPosition].editors[bookEditorsSize].position = bookEditorsSize;
        }
    };
    const setAuthor = (author, target) => {
        if (author) {
            resetAuthor(target);
            target.id = author.id;
            target.last_name = author.last_name;
            target.first_name = author.first_name;
            target.middle_name = author.middle_name;
        }
    };
    const resetAuthor = (target) => {
        target.id = null;
        target.last_name = "";
        target.first_name = "";
        target.middle_name = "";
    };
    const setAuthors = (authors, target) => {
        if (authors.length) {
            authors.forEach((author) => {
                target.authors[author.position] = defaultAuthor();
                target.authors[author.position].id = author.id;
                target.authors[author.position].position = author.position;
                target.authors[author.position].last_name = author.last_name;
                target.authors[author.position].first_name = author.first_name;
                target.authors[author.position].middle_name = author.middle_name;
            });
        }
    };
    const resetAuthors = (target) => {
        target.authors = [];
    };
    const setBookEditor = (editor, target) => {
        if (editor) {
            resetBookEditor(target);
            target.id = editor.id;
            target.last_name = editor.last_name;
            target.first_name = editor.first_name;
            target.middle_name = editor.middle_name;
        }
    };
    const resetBookEditor = (target) => {
        target.id = null;
        target.last_name = "";
        target.first_name = "";
        target.middle_name = "";
    };
    const setBookEditors = (editors, target) => {
        if (editors.length) {
            editors.forEach((bookEditor) => {
                target.editors[bookEditor.position] = defaultBookEditor();
                target.editors[bookEditor.position].id = bookEditor.id;
                target.editors[bookEditor.position].position = bookEditor.position;
                target.editors[bookEditor.position].last_name = bookEditor.last_name;
                target.editors[bookEditor.position].first_name = bookEditor.first_name;
                target.editors[bookEditor.position].middle_name = bookEditor.middle_name;
            });
        }
    };
    const resetBookEditors = (target) => {
        target.editors = [];
    };
    const setAudio = (editorPosition, audioPosition, audio) => {
        editors.value[editorPosition].audios[audioPosition].id = audio.id;
        editors.value[editorPosition].audios[audioPosition].name = audio.name;
        editors.value[editorPosition].audios[audioPosition].path = audio.path;
    };
    const setPdf = (editorPosition, pdfPosition, pdf) => {
        editors.value[editorPosition].pdfs[pdfPosition].id = pdf.id;
        editors.value[editorPosition].pdfs[pdfPosition].name = pdf.name;
        editors.value[editorPosition].pdfs[pdfPosition].path = pdf.path;
    };
    const setImage = (editorPosition, imagePosition, image) => {
        editors.value[editorPosition].images[imagePosition].id = image.id;
        editors.value[editorPosition].images[imagePosition].name = image.name;
        editors.value[editorPosition].images[imagePosition].path = image.path;
        editors.value[editorPosition].images[imagePosition].alt = image.alt;
    };
    const toggleIsSubmittedForPublication = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_submitted_for_publication) {
            resetPublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_submitted_for_publication = true;
        } else {
            resetPublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_submitted_for_publication = false;
        }
    };
    const toggleIsToBePublished = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_to_be_published) {
            resetPublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_to_be_published = true;
        } else {
            resetPublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_to_be_published = false;
        }
    };
    const toggleIsEarlyAccess = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_early_access) {
            resetPublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_early_access = true;
        } else {
            resetPublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_early_access = false;
        }
    };
    const toggleIsMasters = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_masters) {
            resetHigherEdDegreeStatus(citationPosition);
            citations.value[citationPosition].status_is_masters = true;
        } else {
            resetHigherEdDegreeStatus(citationPosition);
            citations.value[citationPosition].status_is_masters = false;
        }
    };
    const toggleIsPhd = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_phd) {
            resetHigherEdDegreeStatus(citationPosition);
            citations.value[citationPosition].status_is_phd = true;
        } else {
            resetHigherEdDegreeStatus(citationPosition);
            citations.value[citationPosition].status_is_phd = false;
        }
    };
    const toggleIsThesis = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_thesis) {
            resetHigherEdPaperStatus(citationPosition);
            citations.value[citationPosition].status_is_thesis = true;
        } else {
            resetHigherEdPaperStatus(citationPosition);
            citations.value[citationPosition].status_is_thesis = false;
        }
    };
    const toggleIsDissertation = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_dissertation) {
            resetHigherEdPaperStatus(citationPosition);
            citations.value[citationPosition].status_is_dissertation = true;
        } else {
            resetHigherEdPaperStatus(citationPosition);
            citations.value[citationPosition].status_is_dissertation = false;
        }
    };
    const toggleIsUnpublished = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_unpublished) {
            resetUnpublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_unpublished = true;
        } else {
            resetUnpublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_unpublished = false;
        }
    };
    const toggleIsPrivateCommunication = (citationPosition) => {
        if (!citations.value[citationPosition].status_is_private_communication) {
            resetUnpublishedStatus(citationPosition);
            if (!citations.value[citationPosition].source_title) {
                citations.value[citationPosition].source_title = "private communication";
            }
            citations.value[citationPosition].status_is_private_communication = true;
        } else {
            resetUnpublishedStatus(citationPosition);
            citations.value[citationPosition].status_is_private_communication = false;
        }
    };
    const resetAudio = (editorPosition, audioPosition) => {
        editors.value[editorPosition].audios[audioPosition] = defaultAudio();
        editors.value[editorPosition].audios[audioPosition].position = audioPosition;
    };
    const resetPdf = (editorPosition, pdfPosition) => {
        editors.value[editorPosition].pdfs[pdfPosition] = defaultPdf();
        editors.value[editorPosition].pdfs[pdfPosition].position = pdfPosition;
    };
    const resetImage = (editorPosition, imagePosition) => {
        editors.value[editorPosition].images[imagePosition] = defaultImage();
        editors.value[editorPosition].images[imagePosition].position = imagePosition;
    };
    const resetPublishedStatus = (citationPosition) => {
        citations.value[citationPosition].status_is_submitted_for_publication = false;
        citations.value[citationPosition].status_is_to_be_published = false;
        citations.value[citationPosition].status_is_early_access = false;
    };
    const resetHigherEdDegreeStatus = (citationPosition) => {
        citations.value[citationPosition].status_is_masters = false;
        citations.value[citationPosition].status_is_phd = false;
    };
    const resetHigherEdPaperStatus = (citationPosition) => {
        citations.value[citationPosition].status_is_thesis = false;
        citations.value[citationPosition].status_is_dissertation = false;
    };
    const resetUnpublishedStatus = (citationPosition) => {
        if (
            citations.value[citationPosition].status_is_private_communication &&
            citations.value[citationPosition].source_title === "private communication"
        ) {
            citations.value[citationPosition].source_title = "";
        }
        citations.value[citationPosition].status_is_unpublished = false;
        citations.value[citationPosition].status_is_private_communication = false;
    };
    const showCitation = (citationPosition) => {
        citations.value[citationPosition].showing = true;
    };
    const hideCitations = () => {
        citations.value.forEach((citation) => {
            citation.showing = false;
        });
    };
    // const getSignedURLs = async () => {
    //     // TODO: processed sequentially and waiting
    //     for (let editor of editors.value) {
    //         if (editor.type === "audio") {
    //             for (let audio of editor.audios) {
    //                 if (!audio.is_uploaded && !audio.id) {
    //                     try {
    //                         const signedURLResponse = await axios.post(
    //                             route("signed-url", {
    //                                 editor_type: "audio",
    //                                 content_type: audio.file.type,
    //                                 content_size: audio.file.size,
    //                             }),
    //                         );
    //                         audio.path = signedURLResponse.data.key;
    //                         audio.signed_url = signedURLResponse.data.url;
    //                         audio.signed_url_headers = signedURLResponse.data.headers;
    //                     } catch (error) {
    //                         console.log(error);
    //                     }
    //                 }
    //             }
    //         } else if (editor.type === "pdf") {
    //             for (let pdf of editor.pdfs) {
    //                 if (!pdf.is_uploaded && !pdf.id) {
    //                     try {
    //                         const signedURLResponse = await axios.post(
    //                             route("signed-url", {
    //                                 editor_type: "pdf",
    //                                 content_type: pdf.file.type,
    //                                 content_size: pdf.file.size,
    //                             }),
    //                         );
    //                         pdf.path = signedURLResponse.data.key;
    //                         pdf.signed_url = signedURLResponse.data.url;
    //                         pdf.signed_url_headers = signedURLResponse.data.headers;
    //                     } catch (error) {
    //                         console.log(error);
    //                     }
    //                 }
    //             }
    //         } else if (editor.type === "image") {
    //             for (let image of editor.images) {
    //                 if (!image.is_uploaded && !image.id) {
    //                     try {
    //                         const signedURLResponse = await axios.post(
    //                             route("signed-url", {
    //                                 editor_type: "image",
    //                                 content_type: image.file.type,
    //                                 content_size: image.file.size,
    //                             }),
    //                         );
    //                         image.path = signedURLResponse.data.key;
    //                         image.signed_url = signedURLResponse.data.url;
    //                         image.signed_url_headers = signedURLResponse.data.headers;
    //                     } catch (error) {
    //                         console.log(error);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // };
    // const uploadFiles = async () => {
    //     // TODO: processed sequentially and waiting
    //     for (let editor of editors.value) {
    //         if (editor.type === "audio") {
    //             for (let audio of editor.audios) {
    //                 if (!audio.is_uploaded && !audio.id) {
    //                     try {
    //                         audio.upload_error = false;
    //                         const uploadResponse = await axios.put(audio.signed_url, audio.file, {
    //                             headers: audio.signed_url_headers,
    //                             onUploadProgress: (progress) => {
    //                                 audio.upload_progress = Math.round((progress.loaded * 100) / progress.total);
    //                                 console.log(
    //                                     `editor ${editor.position} audio ${audio.position} ` + Math.round((progress.loaded * 100) / progress.total),
    //                                 );
    //                             },
    //                         });
    //                         audio.is_uploaded = true;
    //                         audio.content_type = audio.file.type;
    //                         audio.content_size = audio.file.size;
    //                         audio.file = null;
    //                     } catch (error) {
    //                         audio.upload_error = true;
    //                         audio.is_uploaded = false;
    //                         console.log(error);
    //                     }
    //                 }
    //             }
    //         } else if (editor.type === "pdf") {
    //             for (let pdf of editor.pdfs) {
    //                 if (!pdf.is_uploaded && !pdf.id) {
    //                     try {
    //                         pdf.upload_error = false;
    //                         const uploadResponse = await axios.put(pdf.signed_url, pdf.file, {
    //                             headers: pdf.signed_url_headers,
    //                             onUploadProgress: (progress) => {
    //                                 pdf.upload_progress = Math.round((progress.loaded * 100) / progress.total);
    //                                 console.log(
    //                                     `editor ${editor.position} pdf ${pdf.position} ` + Math.round((progress.loaded * 100) / progress.total),
    //                                 );
    //                             },
    //                         });
    //                         pdf.is_uploaded = true;
    //                         pdf.content_type = pdf.file.type;
    //                         pdf.content_size = pdf.file.size;
    //                         pdf.file = null;
    //                     } catch (error) {
    //                         pdf.upload_error = true;
    //                         pdf.is_uploaded = false;
    //                         console.log(error);
    //                     }
    //                 }
    //             }
    //         } else if (editor.type === "image") {
    //             for (let image of editor.images) {
    //                 if (!image.is_uploaded && !image.id) {
    //                     try {
    //                         image.upload_error = false;
    //                         const uploadResponse = await axios.put(image.signed_url, image.file, {
    //                             headers: image.signed_url_headers,
    //                             onUploadProgress: (progress) => {
    //                                 image.upload_progress = Math.round((progress.loaded * 100) / progress.total);
    //                                 console.log(
    //                                     `editor ${editor.position} image ${image.position} ` + Math.round((progress.loaded * 100) / progress.total),
    //                                 );
    //                             },
    //                         });
    //                         image.is_uploaded = true;
    //                         image.content_type = image.file.type;
    //                         image.content_size = image.file.size;
    //                         image.file = null;
    //                     } catch (error) {
    //                         image.upload_error = true;
    //                         image.is_uploaded = false;
    //                         console.log(error);
    //                     }
    //                 }
    //             }
    //         }
    //     }
    // };
    // const resetSignedURLs = () => {
    //     for (let editor of editors.value) {
    //         if (editor.type === "audio") {
    //             for (let audio of editor.audios) {
    //                 audio.signed_url = null;
    //                 audio.signed_url_headers = null;
    //             }
    //         } else if (editor.type === "pdf") {
    //             for (let pdf of editor.pdfs) {
    //                 pdf.signed_url = null;
    //                 pdf.signed_url_headers = null;
    //             }
    //         } else if (editor.type === "image") {
    //             for (let image of editor.images) {
    //                 image.signed_url = null;
    //                 image.signed_url_headers = null;
    //             }
    //         }
    //     }
    // };
    // const setIsUploading = () => {
    //     isUploading.value = true;
    // };
    // const resetIsUploading = () => {
    //     isUploading.value = false;
    // };
    const setDeletedCitationNodes = (deletedCitationNodesKeyedByPosition) => {
        deletedCitationNodes.value = deletedCitationNodesKeyedByPosition;
    };
    const resetDeletedCitationNodes = () => {
        deletedCitationNodes.value = [];
    };
    const setImageForPreview = (image, file) => {
        image.file = file;
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.addEventListener("load", () => {
            image.previewUrl = reader.result;
        });
    };

    return {
        editors,
        citations,
        citationPosition,
        citationColor,
        citationDuplicateColor,
        wasCitationDeleted,
        resetDeleteCitation,
        deletedCitationNodes,
        listItemEmptyLength,
        initEditors,
        initCitations,
        defaultAuthor,
        defaultBookEditor,
        addEditor,
        addEditorAtPosition,
        addPartList,
        addPartListItem,
        partListColSpanWidth,
        partListItemStartEndStyle,
        addAudio,
        addPdf,
        addImage,
        addAuthor,
        addBookEditor,
        deleteEditor,
        deletePartList,
        deletePartListItem,
        deleteAudio,
        deletePdf,
        deleteImage,
        deleteAuthor,
        deleteBookEditor,
        authorToString,
        bookEditorToString,
        moveUpEditor,
        moveDownEditor,
        moveUpChildEditor,
        moveDownChildEditor,
        moveUpListItemEditor,
        moveDownListItemEditor,
        moveUpAuthor,
        moveDownAuthor,
        moveUpBookEditor,
        moveDownBookEditor,
        addCitation,
        deleteCitation,
        increaseEditedEditorsCount,
        requestEditorsToEditCitationNodes,
        checkIfAllCitationNodesWereEdited,
        resetResetDeleteCitation,
        setAuthor,
        setAuthors,
        setBookEditor,
        setBookEditors,
        setAudio,
        setPdf,
        setImage,
        toggleIsSubmittedForPublication,
        toggleIsToBePublished,
        toggleIsEarlyAccess,
        toggleIsMasters,
        toggleIsPhd,
        toggleIsThesis,
        toggleIsDissertation,
        toggleIsUnpublished,
        toggleIsPrivateCommunication,
        resetAuthor,
        resetBookEditor,
        resetAudio,
        resetPdf,
        resetImage,
        showCitation,
        hideCitations,
        setDeletedCitationNodes,
        resetDeletedCitationNodes,
        setSourceFull,
        resetSourceFull,
        setImageForPreview,
    };
}
