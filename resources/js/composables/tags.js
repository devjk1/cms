import { generateKeyForListRendering } from "@/helpers.js";
import { ref } from "vue";

export function useTags() {
    const tags = ref([]);
    const defaultTag = () => {
        return {
            id: null,
            pivot_id: null,
            position: 0,
            key: generateKeyForListRendering(),
            name: "",
        };
    };
    const addTag = (id = null, name) => {
        const trimmedLowerName = name.trim().toLowerCase();
        const containsSameName = (tag) => tag.name.trim().toLowerCase() === trimmedLowerName;

        if (!tags.value.some(containsSameName) && trimmedLowerName.length) {
            const position = tags.value.length;
            tags.value[position] = defaultTag();
            tags.value[position].position = position;
            tags.value[position].id = id;
            tags.value[position].name = name.trim();
        }
    };
    const removeTag = (position) => {
        tags.value.splice(position, 1);
        tags.value.forEach((tag) => {
            if (tag.position > position) {
                tag.position--;
            }
        });
    };
    const initTags = (loadedTags) => {
        let position = tags.value.length;
        loadedTags.forEach((tag) => {
            tags.value[position] = defaultTag();
            tags.value[position].position = position;
            tags.value[position].id = tag.id;
            tags.value[position].pivot_id = tag.pivot_id;
            tags.value[position].name = tag.name;
            position++;
        });
    };
    return {
        tags,
        defaultTag,
        addTag,
        removeTag,
        initTags,
    };
}
