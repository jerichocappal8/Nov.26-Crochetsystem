(function () {
    const track = document.querySelector(".carousel-track");
    const slides = Array.from(track.querySelectorAll(".review-card"));
    const prevBtn = document.querySelector(".carousel-btn.prev");
    const nextBtn = document.querySelector(".carousel-btn.next");
    const dots = Array.from(document.querySelectorAll(".dot"));
    if (!track || slides.length === 0) return;

    // Reviews per slide
    function slidesPerView() {
        if (window.innerWidth <= 600) return 1;
        if (window.innerWidth <= 900) return 2;
        return 3;
    }

    let index = 0;
    let perView = slidesPerView();
    let totalGroups = Math.ceil(slides.length / perView);

    function update() {
        perView = slidesPerView();
        totalGroups = Math.ceil(slides.length / perView);
        const offset = index * (100 / perView);
        track.style.transform = `translateX(-${offset}%)`;
        dots.forEach((d, i) => d.classList.toggle("active", i === index));
        prevBtn.disabled = index === 0;
        nextBtn.disabled = index === totalGroups - 1;
    }

    prevBtn.addEventListener("click", () => {
        if (index > 0) {
            index--;
            update();
        }
    });
    nextBtn.addEventListener("click", () => {
        if (index < totalGroups - 1) {
            index++;
            update();
        }
    });
    dots.forEach((d) =>
        d.addEventListener("click", (e) => {
            index = Number(e.currentTarget.dataset.index) || 0;
            update();
        })
    );

    window.addEventListener("resize", update);
    update();

    // Swipe support
    let startX = 0,
        deltaX = 0;
    const viewport = document.querySelector(".carousel-viewport");
    viewport.addEventListener(
        "touchstart",
        (e) => {
            startX = e.touches[0].clientX;
            deltaX = 0;
        },
        { passive: true }
    );
    viewport.addEventListener(
        "touchmove",
        (e) => {
            deltaX = e.touches[0].clientX - startX;
        },
        { passive: true }
    );
    viewport.addEventListener("touchend", () => {
        if (Math.abs(deltaX) > 50) {
            if (deltaX < 0 && index < totalGroups - 1) index++;
            if (deltaX > 0 && index > 0) index--;
            update();
        }
    });
})();
