document.addEventListener("DOMContentLoaded", function () {
    const cards = document.querySelectorAll(".order-card");

    cards.forEach((card) => {
        card.addEventListener("mouseenter", () =>
            card.classList.add("is-hover")
        );
        card.addEventListener("mouseleave", () => {
            card.classList.remove("is-hover");
            card.classList.remove("is-pressed");
        });

        card.addEventListener("focus", () => card.classList.add("is-focus"));
        card.addEventListener("blur", () => card.classList.remove("is-focus"));
        card.addEventListener("mousedown", () =>
            card.classList.add("is-pressed")
        );
        window.addEventListener("mouseup", () =>
            card.classList.remove("is-pressed")
        );
        card.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                card.classList.add("is-pressed");
                setTimeout(() => card.classList.remove("is-pressed"), 180);
            }
        });
        card.addEventListener("click", (e) => {
            card.classList.add("pulse");
            setTimeout(() => card.classList.remove("pulse"), 500);
        });
    });
});
