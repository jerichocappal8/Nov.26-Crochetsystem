(function () {
    // Basic client side validation
    const rating = form.querySelector("#rating").value;
    if (!rating) {
        alert("Please select a rating before submitting.");
        form.querySelector("#rating").focus();
        return;
    }

    // Show overlay and prevent scroll
    document.documentElement.style.overflow = "hidden";
    overlay.setAttribute("aria-hidden", "false");
    overlayTitle.textContent = "Submitting...";
    overlayMessage.textContent = "Please wait while we save your rating.";
    if (submitBtn) submitBtn.disabled = true;

    // Random delay 1000-3000ms to feel natural
    const delay = Math.floor(Math.random() * 2000) + 1000;

    setTimeout(function () {
        // Try to submit via fetch. If it fails, fallback to normal submit.
        try {
            const action = form.getAttribute("action");
            const method = (
                form.getAttribute("method") || "POST"
            ).toUpperCase();
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.getAttribute("content") : null;
            const fd = new FormData(form);

            fetch(action, {
                method: method,
                headers: token ? { "X-CSRF-TOKEN": token } : {},
                body: fd,
            })
                .then((response) => {
                    // if server returns JSON with errors, you could parse and show them here
                    overlayTitle.textContent = "Submitted!";
                    overlayMessage.textContent =
                        "Thanks for your feedback — redirecting.";
                    setTimeout(() => {
                        // restore scroll before redirect
                        document.documentElement.style.overflow = "";
                        window.location.href = redirectAfter;
                    }, 900);
                })
                .catch((err) => {
                    // fallback to full submit if fetch fails
                    document.documentElement.style.overflow = "";
                    form.submit();
                });
        } catch (err) {
            document.documentElement.style.overflow = "";
            form.submit();
        }
    }, delay);
});
