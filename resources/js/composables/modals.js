import { ref } from "vue";

export function useModals() {
    const showingModal = ref(false);
    const showingModal2 = ref(false);
    const showingModal3 = ref(false);
    const showingModal4 = ref(false);
    const showModal = () => {
        showingModal.value = true;
    };
    const showModal2 = () => {
        showingModal2.value = true;
    };
    const showModal3 = () => {
        showingModal3.value = true;
    };
    const showModal4 = () => {
        showingModal4.value = true;
    };
    const hideModal = () => {
        showingModal.value = false;
    };
    const hideModal2 = () => {
        showingModal2.value = false;
    };
    const hideModal3 = () => {
        showingModal3.value = false;
    };
    const hideModal4 = () => {
        showingModal4.value = false;
    };
    return {
        showingModal,
        showingModal2,
        showingModal3,
        showingModal4,
        showModal,
        showModal2,
        showModal3,
        showModal4,
        hideModal,
        hideModal2,
        hideModal3,
        hideModal4,
    };
}
