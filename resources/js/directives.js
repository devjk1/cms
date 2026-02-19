const clickout = {
    // ex. <div v-clickout={ except: [element id], handle: hideAll }
    mounted: (el, binding) => {
        el.clickOutsideEvent = function (event) {
            // if clicked element = directive element or descendant
            if (document.getElementById(el.id).contains(event.target)) {
                return;
            }
            // if clicked element = exceptIds[] or descendant
            for (const clickExceptionParentId of binding.value.except) {
                if (document.getElementById(clickExceptionParentId).contains(event.target)) {
                    return;
                }
            }
            binding.value.handle();

            // if (!(el === event.target || el.contains(event.target))) {
            //     binding.value.handle();
            // }
        }
        document.body.addEventListener("click", el.clickOutsideEvent)
        document.body.addEventListener("touchstart", el.clickOutsideEvent)
    },
    unmounted: (el) => {
        document.body.removeEventListener("click", el.clickOutsideEvent)
        document.body.removeEventListener("touchstart", el.clickOutsideEvent)
    },
};

export {clickout};
