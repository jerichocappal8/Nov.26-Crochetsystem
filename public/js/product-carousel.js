// public/js/product-carousel.js
(() => {
    const carousels = document.querySelectorAll("[data-carousel]");
    if (!carousels.length) return;

    const prefersReduced = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;
    const SCROLL_MODE = "viewport";
    const VIEWPORT_FRACTION = 0.95; // how much of track width to use for scrolling

    carousels.forEach((root) => {
        const track = root.querySelector("[data-track]");
        const prev = root.querySelector("[data-prev]");
        const next = root.querySelector("[data-next]");
        if (!track || !prev || !next) return;

        // Determine how far to scroll per click: one track "page"
        const pageSize = () =>
            Math.max(1, Math.floor(track.clientWidth / firstCardWidth()));
        const cardGap = () =>
            parseFloat(
                getComputedStyle(track).columnGap ||
                    getComputedStyle(track).gap ||
                    0
            );

        function firstCardWidth() {
            const first = track.querySelector(".product-card");
            if (!first) return track.clientWidth;
            const r = first.getBoundingClientRect();
            return Math.round(r.width);
        }

        function step() {
            // scroll amount = number of visible cards * (card width + gap)
            return pageSize() * (firstCardWidth() + cardGap());
        }

        function updateButtons() {
            const maxScroll = track.scrollWidth - track.clientWidth - 1;
            prev.disabled = track.scrollLeft <= 0;
            next.disabled = track.scrollLeft >= maxScroll;
        }

        function go(dir) {
            const amount = dir * step();
            track.scrollBy({
                left: amount,
                behavior: prefersReduced ? "auto" : "smooth",
            });
        }

        prev.addEventListener("click", () => go(-1));
        next.addEventListener("click", () => go(1));

        track.addEventListener("scroll", updateButtons, { passive: true });
        window.addEventListener(
            "resize",
            () => {
                // Nudge to nearest snap after resize
                updateButtons();
            },
            { passive: true }
        );

        // init
        updateButtons();
    });
})();
