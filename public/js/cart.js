document.addEventListener("DOMContentLoaded", function () {
    // Auto-submit quantity select forms on change (for JS-enabled browsers)
    document
        .querySelectorAll(".update-quantity-form select.qty-select")
        .forEach(function (select) {
            select.addEventListener("change", function () {
                // Submit the form containing this select
                const form = select.closest("form");
                if (form) form.submit();
            });
        });

    // Confirm before removing
    document.querySelectorAll(".remove-form").forEach(function (form) {
        form.addEventListener("submit", function (e) {
            const ok = confirm("Remove this item from cart?");
            if (!ok) e.preventDefault();
        });
    });
});
