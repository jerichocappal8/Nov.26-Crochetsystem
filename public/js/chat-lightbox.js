document.addEventListener("DOMContentLoaded", function () {
    const lightbox = document.getElementById("image-lightbox");
    const lightboxImg = document.getElementById("lightbox-img");
    const lightboxClose = document.querySelector(".lightbox-close");
    const lightboxOverlay = document.querySelector(".lightbox-overlay");

    if (!lightbox || !lightboxImg || !lightboxClose || !lightboxOverlay) {
        return;
    }

    // Open preview when clicking any chat image
    document.addEventListener("click", function (e) {
        const target = e.target;

        if (target && target.classList.contains("chat-image")) {
            e.preventDefault(); // just in case it’s inside a link
            lightboxImg.src = target.src;
            lightbox.classList.remove("hidden");
        }
    });

    function closeLightbox() {
        lightbox.classList.add("hidden");
        lightboxImg.src = "";
    }

    lightboxClose.addEventListener("click", closeLightbox);
    lightboxOverlay.addEventListener("click", closeLightbox);

    // ESC key closes
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            closeLightbox();
        }
    });
});
