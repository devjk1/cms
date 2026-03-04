<script setup>
import CitationDuplicateInput from "@/components/citation/CitationDuplicateInput.vue";
import BoldMark from "@/components/svg/BoldMark.vue";
import BulletlistMark from "@/components/svg/BulletlistMark.vue";
import CitationDuplicateMark from "@/components/svg/CitationDuplicateMark.vue";
import CitationMark from "@/components/svg/CitationMark.vue";
import H1Mark from "@/components/svg/H1Mark.vue";
import H2Mark from "@/components/svg/H2Mark.vue";
import H3Mark from "@/components/svg/H3Mark.vue";
import ItalicMark from "@/components/svg/ItalicMark.vue";
import NumberedlistMark from "@/components/svg/NumberedlistMark.vue";
import QuotationMark from "@/components/svg/QuotationMark.vue";
import UnderlineMark from "@/components/svg/UnderlineMark.vue";
import { findChildren } from "@tiptap/core";
import { Blockquote } from "@tiptap/extension-blockquote";
import { Bold } from "@tiptap/extension-bold";
import { Document } from "@tiptap/extension-document";
import { Heading } from "@tiptap/extension-heading";
import { Italic } from "@tiptap/extension-italic";
import { Paragraph } from "@tiptap/extension-paragraph";
import { Text } from "@tiptap/extension-text";
import { Underline } from "@tiptap/extension-underline";
import { Plugin, PluginKey } from "@tiptap/pm/state";
import { EditorContent, Node, useEditor } from "@tiptap/vue-3";
import { BulletList, OrderedList, ListItem } from "@tiptap/extension-list";
import { computed, ref, watch } from "vue";
import FormButtonControl from "@/components/form/FormButtonControl.vue";

const props = defineProps({
    modelValue: {
        type: String,
    },
    citationPosition: {
        type: Number,
        required: true,
    },
    wasCitationDeleted: {
        type: Boolean,
        required: true,
    },
    type: {
        type: String,
        required: false,
        default: "default",
    },
    listId: {
        type: Number,
        required: false,
    },
    resetDeleteCitation: {
        type: Boolean,
        required: true,
    },
    deletedCitationNodes: {
        type: Array,
        required: true,
    },
});
const emit = defineEmits([
    "update:modelValue",
    "addCitation",
    "deleteCitation",
    "increaseEditedEditorsCount",
    "requestEditorsToEditCitationNodes",
    "checkIfAllCitationNodesWereEdited",
    "resetResetDeleteCitation",
    "setDeletedCitationNodes",
]);
const requestedEditorsToEditCitationNodes = ref(false);
const setRequestedEditorsToEditCitationNodes = () => {
    requestedEditorsToEditCitationNodes.value = true;
};
const resetRequestedEditorsToEditCitationNodes = () => {
    requestedEditorsToEditCitationNodes.value = false;
};
const citationDuplicateNumber = ref(1);
const listTypeClasses = computed(() => {
    return props.type === "listItem" ? "justify-between w-full" : "ml-8";
});
const isListType = computed(() => {
    return props.type === "listItem";
});
const citationColorClass = "citation-color";
const citationDuplicateColorClass = "citation-duplicate-color";

watch(
    () => props.wasCitationDeleted,
    () => {
        const { state, view } = editor.value;
        const { doc, tr } = state;

        if (props.wasCitationDeleted && !requestedEditorsToEditCitationNodes.value) {
            const currentCitationNodes = getAllCitationNodes(doc);

            const transaction = editCitationNodesInEditor(currentCitationNodes, props.deletedCitationNodes, tr);
            view.dispatch(transaction);

            emit("increaseEditedEditorsCount");
        }
        emit("checkIfAllCitationNodesWereEdited");
    },
);
watch(
    () => props.resetDeleteCitation,
    () => {
        if (props.resetDeleteCitation) {
            resetRequestedEditorsToEditCitationNodes();
            emit("resetResetDeleteCitation");
        }
    },
);
const editCitationNodesInEditor = (currentCitationNodes, deletedCitationNodesKeyedByPosition, tr) => {
    currentCitationNodes.forEach((currentCitationNode) => {
        let decrementCount = 0;
        let duplicateDeleted = false;

        // TODO: fix this
        deletedCitationNodesKeyedByPosition.forEach((deletedCitationNode) => {
            if (
                currentCitationNode.node.attrs["data-duplicate"] &&
                currentCitationNode.node.attrs["data-position"] === deletedCitationNode.node.attrs["data-position"]
            ) {
                duplicateDeleted = true;
                deleteCitationNodeInEditor(currentCitationNode, tr);
            } else if (currentCitationNode.node.attrs["data-position"] > deletedCitationNode.node.attrs["data-position"]) {
                decrementCount++;
            }
        });
        if (decrementCount > 0 && !duplicateDeleted) {
            replaceCitationNodeInEditor(currentCitationNode, decrementCount, tr);
        }
    });

    return tr;
};
const replaceCitationNodeInEditor = (replacedNode, decrementCount, tr) => {
    const { schema } = editor.value;
    const newPosition = replacedNode.node.attrs["data-position"] - decrementCount;
    const colorClass = replacedNode.node.attrs["data-duplicate"] ? citationDuplicateColorClass : citationColorClass;

    tr.replaceWith(
        tr.mapping.map(replacedNode.pos),
        tr.mapping.map(replacedNode.pos + 1),
        schema.nodes.citation.create({
            class: colorClass,
            href: `#citation-${newPosition + 1}`,
            "data-position": newPosition,
            "data-type": "citation",
            "data-duplicate": replacedNode.node.attrs["data-duplicate"],
            "data-label": newPosition + 1,
        }),
    );
};
const deleteCitationNodeInEditor = (replacedNode, tr) => {
    tr.replace(tr.mapping.map(replacedNode.pos), tr.mapping.map(replacedNode.pos + 1));
};
const getAllCitationNodes = (doc) => {
    return findChildren(doc, (node) => {
        return node.type.name === CitationNode.name;
    });
};
const getAllCitationNodesWithoutDuplicates = (doc) => {
    return findChildren(doc, (node) => {
        return node.type.name === CitationNode.name && !node.attrs["data-duplicate"];
    });
};
const getCitationNodesKeyedByPosition = (citationNodes) => {
    const citationNodesKeyedByPosition = [];
    citationNodes.forEach((citationNode) => {
        const position = citationNode.node.attrs["data-position"];
        citationNodesKeyedByPosition[position] = citationNode;
    });

    return citationNodesKeyedByPosition;
};
const getDeletedCitationNodesKeyedByPosition = (oldCitationNodes, newCitationNodes) => {
    const deletedCitationNodesKeyedByPosition = [];
    for (let i = 0; i < oldCitationNodes.length; i++) {
        if (oldCitationNodes[i] !== undefined && newCitationNodes[i] === undefined) {
            const position = oldCitationNodes[i].node.attrs["data-position"];
            deletedCitationNodesKeyedByPosition[position] = oldCitationNodes[i];
        }
    }

    return deletedCitationNodesKeyedByPosition;
};
const isNewList = computed(() => {
    return !props.listId;
});

// TODO: in editor, IF cursor placed before citation node, THEN type, citation node becomes text only, no node
const CitationNode = Node.create({
    name: "citation",
    inline: true,
    group: "inline",
    // disallow all marks
    marks: "",
    atom: true,
    selectable: false,
    defining: true,

    addAttributes() {
        return {
            class: {
                default: citationColorClass,
            },
            href: {
                default: null,
            },
            "data-position": {
                default: null,
            },
            "data-duplicate": {
                default: false,
            },
            "data-type": {
                default: null,
            },
            "data-label": {
                default: -1,
            },
        };
    },
    renderHTML({ HTMLAttributes }) {
        return ["a", HTMLAttributes, `[${String(HTMLAttributes["data-label"])}]`];
    },
    parseHTML() {
        return [
            {
                tag: "a",
                getAttrs: (element) => {
                    // TODO: add class
                    if (!element.hasAttribute("class")) return false;
                    if (!element.hasAttribute("href")) return false;
                    if (element.getAttribute("data-type") !== "citation") return false;
                    if (!element.hasAttribute("data-position")) return false;
                    if (!element.hasAttribute("data-duplicate")) return false;
                    if (!element.hasAttribute("data-label")) return false;
                },
            },
        ];
    },
    addCommands() {
        return {
            addCitationNode:
                (attributes) =>
                ({ commands }) => {
                    // props.citationCount begins at 0 (index)
                    // attributes.citationCount begins at 1 (display)
                    attributes["href"] = `#citation-${props.citationPosition + 1}`;
                    attributes["data-position"] = props.citationPosition;
                    attributes["data-type"] = "citation";
                    attributes["data-duplicate"] = false;
                    attributes["data-label"] = props.citationPosition + 1;
                    // only insert Citation Node if there is no selection
                    const { state } = editor.value;
                    const isSelection = state.selection.$from.pos === state.selection.$to.pos;
                    if (isSelection) {
                        emit("addCitation");
                        return commands.insertContent({
                            type: "citation",
                            attrs: {
                                class: attributes.class,
                                href: attributes.href,
                                "data-position": attributes["data-position"],
                                "data-type": attributes["data-type"],
                                "data-duplicate": attributes["data-duplicate"],
                                "data-label": attributes["data-label"],
                            },
                        });
                    }
                },
            addCitationDuplicate:
                (attributes) =>
                ({ commands }) => {
                    if (citationDuplicateNumber.value > 0 && citationDuplicateNumber.value <= props.citationPosition) {
                        const position = citationDuplicateNumber.value - 1;
                        attributes["class"] = citationDuplicateColorClass;
                        attributes["href"] = `#citation-${position + 1}`;
                        attributes["data-position"] = position;
                        attributes["data-type"] = "citation";
                        attributes["data-duplicate"] = true;
                        attributes["data-label"] = position + 1;
                        // only insert Duplicate Citation Node if there is no selection
                        const { state } = editor.value;
                        const isSelection = state.selection.$from.pos === state.selection.$to.pos;
                        if (isSelection) {
                            return commands.insertContent({
                                type: "citation",
                                attrs: {
                                    class: attributes.class,
                                    href: attributes.href,
                                    "data-position": attributes["data-position"],
                                    "data-type": attributes["data-type"],
                                    "data-duplicate": attributes["data-duplicate"],
                                    "data-label": attributes["data-label"],
                                },
                            });
                        }
                    }
                },
        };
    },
    addProseMirrorPlugins() {
        return [
            new Plugin({
                key: new PluginKey(this.name),
                appendTransaction(transactions, oldState, newState) {
                    const oldCitationNodes = getAllCitationNodesWithoutDuplicates(oldState.doc);
                    const newCitationNodes = getAllCitationNodesWithoutDuplicates(newState.doc);

                    if (oldCitationNodes.length > newCitationNodes.length) {
                        const oldCitationNodesKeyedByPosition = getCitationNodesKeyedByPosition(oldCitationNodes);
                        const newCitationNodesKeyedByPosition = getCitationNodesKeyedByPosition(newCitationNodes);

                        const deletedCitationNodesKeyedByPosition = getDeletedCitationNodesKeyedByPosition(
                            oldCitationNodesKeyedByPosition,
                            newCitationNodesKeyedByPosition,
                        );

                        setRequestedEditorsToEditCitationNodes();
                        emit("setDeletedCitationNodes", deletedCitationNodesKeyedByPosition);
                        emit("deleteCitation");

                        emit("increaseEditedEditorsCount");
                        return editCitationNodesInEditor(getAllCitationNodes(newState.doc), deletedCitationNodesKeyedByPosition, newState.tr);
                    }
                },
            }),
        ];
    },
});
const editor = useEditor({
    content: props.modelValue,
    onUpdate: ({ editor }) => {
        emit("update:modelValue", editor.getHTML());
    },
    extensions: [Document, Paragraph, Text, Bold, Italic, Underline, Heading, ListItem, BulletList, OrderedList, Blockquote, CitationNode],
    editorProps: {
        attributes: {
            class: props.type === "listItem"
                ? "editor max-w-none px-2 rounded-sm border border-brand-outline focus:outline focus:outline-brand-outline"
                : "editor max-w-none px-2 min-h-19 rounded-sm border border-brand-outline focus:outline focus:outline-brand-outline",
        },
    },
});
</script>

<template>
    <div class="flex flex-col">
        <section
            v-if="editor"
            class="flex items-center h-7"
        >
            <div class="flex flex-wrap items-center">
                <FormButtonControl
                    v-if="type === 'default' || type === 'legend'"
                    @click="editor.chain().focus().toggleBold().run()"
                    title="Bold"
                    :disabled="!editor.can().chain().focus().toggleBold().run()"
                    :class="{ 'bg-brand-active': editor.isActive('bold') }"
                    class="p-1"
                >
                    <BoldMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default' || type === 'legend'"
                    @click="editor.chain().focus().toggleItalic().run()"
                    title="Italic"
                    :disabled="!editor.can().chain().focus().toggleItalic().run()"
                    :class="{ 'bg-brand-active': editor.isActive('italic') }"
                    class="p-1"
                >
                    <ItalicMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default' || type === 'legend'"
                    @click="editor.chain().focus().toggleUnderline().run()"
                    title="Underline"
                    :disabled="!editor.can().chain().focus().toggleUnderline().run()"
                    :class="{ 'bg-brand-active': editor.isActive('underline') }"
                    class="p-1"
                >
                    <UnderlineMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default'"
                    @click="editor.chain().focus().toggleHeading({ level: 1 }).run()"
                    title="Heading 1"
                    :class="{ 'bg-brand-active': editor.isActive('heading', { level: 1 }) }"
                    class="p-1"
                >
                    <H1Mark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default'"
                    @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"
                    title="Heading 2"
                    :class="{ 'bg-brand-active': editor.isActive('heading', { level: 2 }) }"
                    class="p-1"
                >
                    <H2Mark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default'"
                    @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"
                    title="Heading 3"
                    :class="{ 'bg-brand-active': editor.isActive('heading', { level: 3 }) }"
                    class="p-1"
                >
                    <H3Mark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default'"
                    @click="editor.chain().focus().toggleBulletList().run()"
                    title="Bullet List"
                    :class="{ 'bg-brand-active': editor.isActive('bulletList') }"
                    class="p-1"
                >
                    <BulletlistMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default'"
                    @click="editor.chain().focus().toggleOrderedList().run()"
                    title="Numbered List"
                    :class="{ 'bg-brand-active': editor.isActive('orderedList') }"
                    class="p-1"
                >
                    <NumberedlistMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    v-if="type === 'default'"
                    @click="editor.chain().focus().toggleBlockquote().run()"
                    title="Blockquote"
                    :class="{ 'bg-brand-active': editor.isActive('blockquote') }"
                    class="p-1"
                >
                    <QuotationMark class="size-4" />
                </FormButtonControl>
            </div>

            <div
                class="flex flex-row flex-wrap items-center"
                :class="listTypeClasses"
            >
                <div class="flex items-center">
                    <CitationDuplicateInput
                        v-model="citationDuplicateNumber"
                        title="Citation Number to be duplicated"
                    />
                    <FormButtonControl
                        @click="editor.commands.addCitationDuplicate"
                        title="Add Duplicate Citation"
                        :class="[isListType ? '' : 'ml-1 p-1']"
                    >
                        <CitationDuplicateMark class="size-4" />
                    </FormButtonControl>
                    <FormButtonControl
                        @click="editor.commands.addCitationNode"
                        title="Add Citation"
                        :class="[isListType ? '' : 'ml-2 p-1']"
                    >
                        <CitationMark class="size-4" />
                    </FormButtonControl>
                </div>
                <div class="flex items-center">
                    <slot />
                </div>
            </div>
        </section>

        <EditorContent :editor="editor" />
    </div>
</template>
