/** Small progressive enhancement for task filters and destructive actions. */
(function () {
    "use strict";
    const toggle = document.querySelector("[data-filter-toggle]");
    const panel = document.querySelector("[data-filter-panel]");
    if (toggle && panel) {
        // Keep the filter button's accessible state in sync with the panel.
        toggle.addEventListener("click", function () {
            const open = panel.hidden;
            panel.hidden = !open;
            toggle.setAttribute("aria-expanded", open ? "true" : "false");
        });
    }
})();
