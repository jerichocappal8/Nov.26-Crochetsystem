(function () {
    const form = document.getElementById("checkoutForm");
    const reviewBtn = document.getElementById("reviewBtn");
    const checkoutBtn = document.getElementById("checkoutBtn");
    const modal = document.getElementById("confirmModal");
    const modalCancel = document.getElementById("modalCancel");
    const modalConfirm = document.getElementById("modalConfirm");
    const shippingInput = document.getElementById("shipping_address");

    if (!form) return;

    function buildAddress() {
        const parts = [];
        const f = (id) =>
            (document.getElementById(id) &&
                document.getElementById(id).value.trim()) ||
            null;
        const name = f("name");
        parts.push(name);
        [
            "house_number",
            "street",
            "barangay",
            "city",
            "province",
            "postal_code",
        ].forEach((id) => {
            const v = f(id);
            if (v) parts.push(v);
        });
        return parts.join(", ");
    }

    function openModal() {
        // sync summary text
        const summaryText = document.getElementById("modalSummary");
        const address = buildAddress();
        summaryText.textContent = address
            ? `Deliver to: ${address}`
            : "Deliver to: (address not provided)";
        modal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
    }

    function closeModal() {
        modal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
    }

    // Review button (shows modal)
    reviewBtn &&
        reviewBtn.addEventListener("click", function () {
            // basic client side validity check
            if (!form.reportValidity()) return;
            openModal();
        });

    // main checkout button in summary also opens modal
    checkoutBtn &&
        checkoutBtn.addEventListener("click", function () {
            if (!form.reportValidity()) return;
            openModal();
        });

    // modal actions
    modalCancel &&
        modalCancel.addEventListener("click", function () {
            closeModal();
        });

    modalConfirm &&
        modalConfirm.addEventListener("click", function () {
            // store fallback shipping address
            if (shippingInput) {
                shippingInput.value = buildAddress();
            }
            // submit form
            form.submit();
        });

    // close modal when pressing ESC
    window.addEventListener("keydown", function (e) {
        if (e.key === "Escape") closeModal();
    });

    // close modal when clicking outside panel
    modal &&
        modal.addEventListener("click", function (e) {
            if (e.target === modal) closeModal();
        });
})();
