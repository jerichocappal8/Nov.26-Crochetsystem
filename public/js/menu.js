document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menuToggle");
    const drawer = document.getElementById("sideDrawer");
    const overlay = document.getElementById("drawerOverlay");
    const closeBtn = document.getElementById("drawerClose");

    function openDrawer() {
        drawer.classList.add("open");
        overlay.hidden = false;
        overlay.classList.add("show");
        drawer.setAttribute("aria-hidden", "false");
        menuToggle.setAttribute("aria-expanded", "true");
        // prevent background scroll
        document.body.classList.add("no-scroll");
    }

    function closeDrawer() {
        drawer.classList.remove("open");
        overlay.hidden = true;
        overlay.classList.remove("show");
        drawer.setAttribute("aria-hidden", "true");
        menuToggle.setAttribute("aria-expanded", "false");
        document.body.classList.remove("no-scroll");
    }

    menuToggle.addEventListener("click", function () {
        const isOpen = drawer.classList.contains("open");
        if (isOpen) closeDrawer();
        else openDrawer();
    });

    closeBtn.addEventListener("click", closeDrawer);
    overlay.addEventListener("click", closeDrawer);

    // Close drawer on Escape
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && drawer.classList.contains("open")) {
            closeDrawer();
        }
    });

    // Improve desktop dropdown keyboard accessibility: toggle expanded state on button focus / click
    const desktopDropBtn = document.querySelector(".desktop-user .dropbtn");
    const desktopDropdown = document.querySelector(
        ".desktop-user .dropdown-content"
    );
    if (desktopDropBtn && desktopDropdown) {
        desktopDropBtn.addEventListener("click", function (e) {
            // Toggle visibility of dropdown-content for screen readers / keyboard users
            const shown = desktopDropdown.style.display === "block";
            desktopDropdown.style.display = shown ? "none" : "block";
            desktopDropdown.setAttribute(
                "aria-hidden",
                String(shown ? "true" : "false")
            );
            desktopDropBtn.setAttribute("aria-expanded", String(!shown));
        });

        // close when clicking outside
        document.addEventListener("click", function (e) {
            if (
                !desktopDropBtn.contains(e.target) &&
                !desktopDropdown.contains(e.target)
            ) {
                desktopDropdown.style.display = "none";
                desktopDropdown.setAttribute("aria-hidden", "true");
                desktopDropBtn.setAttribute("aria-expanded", "false");
            }
        });
    }
});
