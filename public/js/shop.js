document.addEventListener("DOMContentLoaded", () => {
    const sidebar = document.querySelector("#shopSidebar");
    const productContainer = document.querySelector("#productContainer");

    if (!sidebar || !productContainer) return;

    sidebar.addEventListener("click", async (e) => {
        const link = e.target.closest("a[data-url]");
        if (!link) return;
        e.preventDefault();

        // highlight active
        sidebar
            .querySelectorAll("a")
            .forEach((a) => a.classList.remove("active"));
        link.classList.add("active");

        const url = link.getAttribute("data-url");
        productContainer.style.opacity = "0.5";

        try {
            const response = await fetch(url, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            });
            const html = await response.text();

            // Parse the response HTML to extract only productContainer part
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");
            const newContent = doc.querySelector("#productContainer");

            if (newContent) {
                productContainer.innerHTML = newContent.innerHTML;
                window.history.pushState({}, "", url);
            }
        } catch (error) {
            console.error("Error loading category:", error);
        } finally {
            productContainer.style.opacity = "1";
        }
    });
});
