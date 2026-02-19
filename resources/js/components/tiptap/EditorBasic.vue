<script setup>
import BoldMark from "@/components/svg/BoldMark.vue";
import BulletlistMark from "@/components/svg/BulletlistMark.vue";
import H1Mark from "@/components/svg/H1Mark.vue";
import H2Mark from "@/components/svg/H2Mark.vue";
import H3Mark from "@/components/svg/H3Mark.vue";
import ItalicMark from "@/components/svg/ItalicMark.vue";
import NumberedlistMark from "@/components/svg/NumberedlistMark.vue";
import QuotationMark from "@/components/svg/QuotationMark.vue";
import UnderlineMark from "@/components/svg/UnderlineMark.vue";
import { Blockquote } from "@tiptap/extension-blockquote";
import { Bold } from "@tiptap/extension-bold";
import { BulletList } from "@tiptap/extension-bullet-list";
import { Document } from "@tiptap/extension-document";
import { Heading } from "@tiptap/extension-heading";
import { Italic } from "@tiptap/extension-italic";
import { ListItem } from "@tiptap/extension-list-item";
import { OrderedList } from "@tiptap/extension-ordered-list";
import { Paragraph } from "@tiptap/extension-paragraph";
import { Text } from "@tiptap/extension-text";
import { Underline } from "@tiptap/extension-underline";
import { EditorContent, useEditor } from "@tiptap/vue-3";
import FormButtonControl from "@/components/form/FormButtonControl.vue";

const props = defineProps({
    modelValue: {
        type: String,
    },
    name: {
        type: String,
        required: false,
    },
});
const emit = defineEmits([
    "update:modelValue",
]);

const editor = useEditor({
    content: props.modelValue,
    onUpdate: ({ editor }) => {
        emit("update:modelValue", editor.getHTML());
    },
    extensions: [Document, Paragraph, Text, Bold, Italic, Underline, Heading, ListItem, BulletList, OrderedList, Blockquote],
    editorProps: {
        attributes: {
            class: "prose max-w-none px-2 min-h-19 rounded-sm border border-brand-outline focus:outline focus:outline-brand-outline",
        },
    },
});
</script>

<template>
    <div class="flex flex-col">
        <section
            v-if="editor"
            class="flex items-center gap-2 h-7"
        >
            <div
                v-if="name"
                class="min-w-48"
            >
                {{ name }}
            </div>
            <div class="flex flex-wrap items-center">
                <FormButtonControl
                    @click="editor.chain().focus().toggleBold().run()"
                    title="Bold"
                    :disabled="!editor.can().chain().focus().toggleBold().run()"
                    :class="{ 'bg-brand-active': editor.isActive('bold') }"
                    class="p-1"
                >
                    <BoldMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleItalic().run()"
                    title="Italic"
                    :disabled="!editor.can().chain().focus().toggleItalic().run()"
                    :class="{ 'bg-brand-active': editor.isActive('italic') }"
                    class="p-1"
                >
                    <ItalicMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleUnderline().run()"
                    title="Underline"
                    :disabled="!editor.can().chain().focus().toggleUnderline().run()"
                    :class="{ 'bg-brand-active': editor.isActive('underline') }"
                    class="p-1"
                >
                    <UnderlineMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleHeading({ level: 1 }).run()"
                    title="Heading 1"
                    :class="{ 'bg-brand-active': editor.isActive('heading', { level: 1 }) }"
                    class="p-1"
                >
                    <H1Mark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"
                    title="Heading 2"
                    :class="{ 'bg-brand-active': editor.isActive('heading', { level: 2 }) }"
                    class="p-1"
                >
                    <H2Mark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"
                    title="Heading 3"
                    :class="{ 'bg-brand-active': editor.isActive('heading', { level: 3 }) }"
                    class="p-1"
                >
                    <H3Mark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleBulletList().run()"
                    title="Bullet List"
                    :class="{ 'bg-brand-active': editor.isActive('bulletList') }"
                    class="p-1"
                >
                    <BulletlistMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleOrderedList().run()"
                    title="Numbered List"
                    :class="{ 'bg-brand-active': editor.isActive('orderedList') }"
                    class="p-1"
                >
                    <NumberedlistMark class="size-4" />
                </FormButtonControl>
                <FormButtonControl
                    @click="editor.chain().focus().toggleBlockquote().run()"
                    title="Blockquote"
                    :class="{ 'bg-brand-active': editor.isActive('blockquote') }"
                    class="p-1"
                >
                    <QuotationMark class="size-4" />
                </FormButtonControl>
            </div>
        </section>

        <EditorContent :editor="editor" />
    </div>
</template>
