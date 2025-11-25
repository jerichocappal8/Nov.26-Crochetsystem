(() => {
    const hero = document.querySelector(".hero");
    if (!hero) return;

    const prefersReduced = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );
    if (prefersReduced.matches) return;

    const SPEED = 0.35;
    let ticking = false;

    function update() {
        const rect = hero.getBoundingClientRect();
        const offset = Math.min(Math.max(0, -rect.top), rect.height);
        hero.style.setProperty("--parallax", offset * SPEED + "px");
        ticking = false;
    }

    function onScroll() {
        if (!ticking) {
            requestAnimationFrame(update);
            ticking = true;
        }
    }

    update();
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll, { passive: true });
    if ("ResizeObserver" in window) new ResizeObserver(onScroll).observe(hero);
})();
