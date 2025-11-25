// public/js/faq-accordion.js
document.addEventListener("DOMContentLoaded", function () {
    const faqList = document.getElementById("faqList");
    const items = Array.from(document.querySelectorAll(".faq-item"));
    const search = document.getElementById("faq-search");

    // Initialize: attach toggle handlers
    items.forEach((item) => {
        const btn = item.querySelector(".faq-q");
        const panel = item.querySelector(".faq-a");

        // make sure aria attributes are set (should be from blade)
        const expanded = btn.getAttribute("aria-expanded") === "true";

        // Hide panels initially (JS-controlled heights)
        if (!expanded) {
            panel.style.maxHeight = "0px";
        } else {
            panel.style.maxHeight = panel.scrollHeight + "px";
            item.classList.add("is-open");
            btn.querySelector(".faq-q-icon").textContent = "×";
        }

        btn.addEventListener("click", (e) => {
            const isOpen = btn.getAttribute("aria-expanded") === "true";
            toggleItem(item, !isOpen);
        });

        // keyboard accessibility: Enter/Space handled by button by default,
        // but let's also provide ArrowUp/ArrowDown navigation
        btn.addEventListener("keydown", (e) => {
            if (e.key === "ArrowDown") {
                e.preventDefault();
                const next = getSiblingItem(item, 1);
                if (next) next.querySelector(".faq-q").focus();
            } else if (e.key === "ArrowUp") {
                e.preventDefault();
                const prev = getSiblingItem(item, -1);
                if (prev) prev.querySelector(".faq-q").focus();
            }
        });
    });

    // Toggle function: open or close an item (animated)
    function toggleItem(item, open) {
        const btn = item.querySelector(".faq-q");
        const panel = item.querySelector(".faq-a");
        const icon = btn.querySelector(".faq-q-icon");

        if (open) {
            // open - set maxHeight to scrollHeight and set classes
            panel.style.maxHeight = panel.scrollHeight + "px";
            btn.setAttribute("aria-expanded", "true");
            panel.setAttribute("aria-hidden", "false");
            item.classList.add("is-open");
            icon.textContent = "×";

            // close other items (optional: only one open at a time)
            items.forEach((other) => {
                if (other !== item) {
                    closeItem(other);
                }
            });

            // after transition, remove explicit max-height to allow natural resizing
            panel.addEventListener("transitionend", function handler() {
                // leave a small buffer
                if (btn.getAttribute("aria-expanded") === "true") {
                    panel.style.maxHeight = panel.scrollHeight + "px";
                }
                panel.removeEventListener("transitionend", handler);
            });
        } else {
            closeItem(item);
        }
    }

    function closeItem(item) {
        const btn = item.querySelector(".faq-q");
        const panel = item.querySelector(".faq-a");
        const icon = btn.querySelector(".faq-q-icon");

        panel.style.maxHeight = panel.scrollHeight + "px"; // ensure exact height first
        // force repaint to ensure transition (read offsetHeight)
        panel.offsetHeight;
        panel.style.maxHeight = "0px";
        btn.setAttribute("aria-expanded", "false");
        panel.setAttribute("aria-hidden", "true");
        item.classList.remove("is-open");
        icon.textContent = "+";
    }

    function getSiblingItem(current, direction) {
        const index = items.indexOf(current);
        const newIndex = index + direction;
        if (newIndex < 0 || newIndex >= items.length) return null;
        return items[newIndex];
    }

    // Search/filtering
    if (search) {
        search.addEventListener("input", (e) => {
            const q = e.target.value.trim().toLowerCase();
            filterList(q);
        });
    }

    function filterList(query) {
        items.forEach((item) => {
            const text = (
                item.querySelector(".faq-q-text").textContent || ""
            ).toLowerCase();
            const keywords = (item.dataset.keywords || "").toLowerCase();
            const combined = `${text} ${keywords}`;
            if (!query || combined.indexOf(query) !== -1) {
                item.style.display = "";
            } else {
                item.style.display = "none";
                // also close it if hidden
                closeItem(item);
            }
        });
    }

    // Optional: collapse all on outside click (if you want)
    document.addEventListener("click", (e) => {
        // if clicked outside any faq-item and there is an open item, close all
        if (!e.target.closest(".faq-item")) {
            // comment out next lines if you don't want this behavior
            // items.forEach(it => closeItem(it));
        }
    });
});
