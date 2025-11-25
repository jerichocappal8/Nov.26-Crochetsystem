document.addEventListener("DOMContentLoaded", function () {
    // make rows keyboard-navigable — does not change inline onclick behavior
    document.querySelectorAll(".ad-table tbody tr").forEach(function (row) {
        row.setAttribute("tabindex", "0");
        row.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                // prefer inline onclick if present (keeps your exact behavior)
                const onclick = row.getAttribute("onclick");
                if (onclick) {
                    try {
                        eval(onclick);
                    } catch (err) {
                        /* no-op */
                    }
                } else {
                    const a = row.querySelector("a");
                    if (a) window.location = a.href;
                }
            }
        });
    });

    // optional: quick search for the Recent Orders table (client-side, non-invasive)
    const search = document.querySelector("#ad-search");
    if (search) {
        search.addEventListener("input", function () {
            const q = this.value.trim().toLowerCase();
            document
                .querySelectorAll("#orders-table tbody tr")
                .forEach(function (r) {
                    const text = r.innerText.toLowerCase();
                    r.style.display = text.includes(q) ? "" : "none";
                });
        });
    }
});
