export function usePublishers() {
    const defaultPublisher = () => {
        return {
            publisher_id: null,
            publisher: "",
        };
    };
    const setPublisher = (publisher, target) => {
        if (publisher) {
            resetPublisher(target);
            target.publisher_id = publisher.id;
            target.publisher = publisher.name;
        }
    };
    const resetPublisher = (target) => {
        target.publisher_id = null;
        target.publisher = "";
    };
    return {
        defaultPublisher,
        setPublisher,
        resetPublisher,
    };
}
