document.addEventListener("DOMContentLoaded", function () {
    const mainImg = document.getElementById("main-product-img");
    const thumbs = Array.from(document.querySelectorAll(".thumb-img"));
    const qtyInput = document.getElementById("qty");
    const selectedQty = document.getElementById("selectedQuantity");
    const selectedColor = document.getElementById("selectedColor");

    // Build src list from thumbs (fallback to main if none)
    const srcs = thumbs.map((t) => t.dataset.src || t.src).filter(Boolean);
    let currentIndex = 0;
    if (mainImg && srcs.length) {
        const idx = srcs.findIndex((s) => s === mainImg.src);
        currentIndex = idx >= 0 ? idx : 0;
        // mark active thumb if matches
        thumbs.forEach((t, i) =>
            t.classList.toggle("active", i === currentIndex)
        );
    }

    // helper: set main image by index
    function setMainByIndex(i) {
        if (!mainImg || !srcs.length) return;
        i = (i + srcs.length) % srcs.length;
        const src = srcs[i];
        if (!src) return;
        // gentle transition
        mainImg.style.transition = "opacity .12s";
        mainImg.style.opacity = "0.6";
        setTimeout(() => {
            mainImg.src = src;
            mainImg.setAttribute("data-zoom", src);
            mainImg.style.opacity = "1";
        }, 90);
        thumbs.forEach((t, idx) => t.classList.toggle("active", idx === i));
        currentIndex = i;
    }

    // click thumbs
    thumbs.forEach((thumb, i) => {
        thumb.addEventListener("click", () => setMainByIndex(i));
    });

    // click main -> next
    if (mainImg) {
        mainImg.addEventListener("click", () => {
            if (!srcs.length) return;
            setMainByIndex((currentIndex + 1) % srcs.length);
        });
    }

    // touch swipe on main image
    (function addTouch() {
        if (!mainImg) return;
        let startX = null,
            startY = null;
        mainImg.addEventListener(
            "touchstart",
            (e) => {
                const t = e.touches[0];
                startX = t.clientX;
                startY = t.clientY;
            },
            { passive: true }
        );
        mainImg.addEventListener(
            "touchend",
            (e) => {
                if (startX === null) return;
                const t = e.changedTouches[0];
                const dx = t.clientX - startX;
                const dy = t.clientY - startY;
                startX = null;
                startY = null;
                if (Math.abs(dx) < 30 || Math.abs(dx) < Math.abs(dy)) return;
                if (dx < 0) setMainByIndex((currentIndex + 1) % srcs.length);
                else
                    setMainByIndex(
                        (currentIndex - 1 + srcs.length) % srcs.length
                    );
            },
            { passive: true }
        );
    })();

    // keyboard left/right
    document.addEventListener("keydown", (e) => {
        if (e.key === "ArrowLeft")
            setMainByIndex((currentIndex - 1 + srcs.length) % srcs.length);
        if (e.key === "ArrowRight")
            setMainByIndex((currentIndex + 1) % srcs.length);
    });

    // sync color radio -> hidden input (works with your .swatch input radio markup)
    const colorInputs = document.querySelectorAll(
        '.swatch input[type="radio"]'
    );
    colorInputs.forEach((inp) => {
        inp.addEventListener("change", () => {
            if (inp.checked && selectedColor) selectedColor.value = inp.value;
        });
    });

    // sync qty -> hidden input
    if (qtyInput && selectedQty) {
        const syncQty = () => {
            let v = parseInt(qtyInput.value, 10);
            if (!v || v < 1) v = 1;
            qtyInput.value = v;
            selectedQty.value = v;
        };
        qtyInput.addEventListener("input", syncQty);
        qtyInput.addEventListener("change", syncQty);
        syncQty();
    }
});
