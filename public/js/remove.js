document.addEventListener("DOMContentLoaded", function () {
    // delegated click listener for mobile remove buttons
    document.addEventListener("click", function (e) {
        const btn = e.target.closest && e.target.closest(".mobile-remove-btn");
        if (!btn) return;

        const productId = btn.getAttribute("data-product-id");
        if (!productId) return;

        // find the corresponding delete form
        const form = document.querySelector(
            'form.remove-form[data-id="' + productId + '"]'
        );
        if (!form) {
            console.warn("Remove form not found for product:", productId);
            return;
        }

        // confirm then submit
        const ok = confirm("Remove this item from cart?");
        if (!ok) return;

        // submit the form
        form.submit();
    });
});
