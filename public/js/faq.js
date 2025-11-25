// public/js/faq.js
(function () {
    // --- auto-detect fixed header height and set CSS variable ---
    try {
        // look for likely site header elements; fallback to first header element
        var possibleHeaders = [
            document.querySelector('[role="banner"]'),
            document.querySelector(".site-header"),
            document.querySelector("header"),
            document.querySelector("#header"),
        ];
        var headerEl = possibleHeaders.find(Boolean);
        if (headerEl) {
            var cs = getComputedStyle(headerEl);
            // only consider it if it is fixed or sticky at the top
            if (
                cs.position === "fixed" ||
                cs.position === "sticky" ||
                headerEl.classList.contains("fixed")
            ) {
                var h = headerEl.getBoundingClientRect().height || 0;
                document.documentElement.style.setProperty(
                    "--site-header-height",
                    h + "px"
                );
            }
        }

        // Clear any leftover overflow hidden on body (sometimes leftover from modals)
        if (
            document.body &&
            getComputedStyle(document.body).overflow === "hidden"
        ) {
            document.body.style.overflow = "";
        }
    } catch (e) {
        // ignore silently if measurement fails
    }
    // --- end header auto-detect ---

    // (rest of your existing faq.js functionality follows)
    // Set copyright year
    const yearEl = document.getElementById("year");
    if (yearEl) yearEl.textContent = new Date().getFullYear();

    // Copy buttons
    document.querySelectorAll(".tiny-btn[data-copy]").forEach((btn) => {
        btn.addEventListener("click", function () {
            const txt = btn.getAttribute("data-copy") || "";
            if (!txt) return;
            // Try Clipboard API
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard
                    .writeText(txt)
                    .then(() => {
                        btn.textContent = "Copied";
                        setTimeout(() => (btn.textContent = "Copy"), 1300);
                    })
                    .catch(() => fallbackCopy(txt, btn));
            } else {
                fallbackCopy(txt, btn);
            }
        });
    });

    function fallbackCopy(text, btn) {
        const ta = document.createElement("textarea");
        ta.value = text;
        ta.style.position = "fixed";
        ta.style.left = "-9999px";
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand("copy");
            btn.textContent = "Copied";
            setTimeout(() => (btn.textContent = "Copy"), 1300);
        } catch (e) {
            btn.textContent = "Copy";
        }
        document.body.removeChild(ta);
    }

    // Contact form behavior:
    const contactEndpoint = null; // Change to your endpoint if available

    const form = document.getElementById("contactForm");
    const statusEl = document.getElementById("formStatus");

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            statusEl.textContent = "";
            const name = form.name.value.trim();
            const email = form.email.value.trim();
            const message = form.message.value.trim();

            if (!name || !email || !message) {
                statusEl.textContent = "Please fill all fields.";
                return;
            }

            if (contactEndpoint) {
                fetch(contactEndpoint, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                    body: JSON.stringify({ name, email, message }),
                })
                    .then((r) => r.json())
                    .then((data) => {
                        statusEl.textContent =
                            data.message ||
                            "Message sent — we will reply soon.";
                        form.reset();
                    })
                    .catch((err) => {
                        statusEl.textContent =
                            "Failed to send — please try email directly.";
                    });
            } else {
                const subject = encodeURIComponent(
                    "Customer inquiry from website"
                );
                const body = encodeURIComponent(
                    `Name: ${name}\nEmail: ${email}\n\n${message}`
                );
                const mailto = `mailto:jerichocappal8@email.com?subject=${subject}&body=${body}`;
                window.location.href = mailto;
            }
        });
    }
})();
