// public/js/admin/appheader/admin.js
(function () {
    var COLLAPSE_BREAKPOINT = 1200; // <= 1200px: collapsed (icons-only)
    var MOBILE_BREAKPOINT = 768; // <= 768px: off-canvas drawer

    var sidebar = document.querySelector(".side");
    var hamburger = document.getElementById("sidebar-toggle");
    var expandBtn = document.getElementById("sidebar-expand");
    var overlay = document.querySelector(".sidebar-overlay");
    var body = document.body;
    if (!sidebar) return;

    // ensure overlay exists
    if (!overlay) {
        overlay = document.createElement("div");
        overlay.className = "sidebar-overlay";
        document.body.appendChild(overlay);
    }

    function isMobile() {
        return window.innerWidth <= MOBILE_BREAKPOINT;
    }
    function isNarrowDesktop() {
        return (
            window.innerWidth <= COLLAPSE_BREAKPOINT &&
            window.innerWidth > MOBILE_BREAKPOINT
        );
    }
    function getStoredExpanded() {
        try {
            return localStorage.getItem("admin_sidebar_expanded") === "1";
        } catch (e) {
            return false;
        }
    }
    function setStoredExpanded(v) {
        try {
            if (v) localStorage.setItem("admin_sidebar_expanded", "1");
            else localStorage.removeItem("admin_sidebar_expanded");
        } catch (e) {}
    }

    function setCollapsedState(on) {
        if (on) {
            sidebar.classList.add("collapsed");
            sidebar.classList.remove("expanded");
        } else {
            sidebar.classList.remove("collapsed");
        }
    }
    function setExpandedState(on) {
        if (on) {
            sidebar.classList.add("expanded");
            sidebar.classList.remove("collapsed");
            setStoredExpanded(true);
        } else {
            sidebar.classList.remove("expanded");
            if (isNarrowDesktop()) sidebar.classList.add("collapsed");
            setStoredExpanded(false);
        }
    }

    var previousBodyOverflow = "";
    function lockBodyScroll(lock) {
        if (lock) {
            previousBodyOverflow = document.body.style.overflow || "";
            document.body.style.overflow = "hidden";
            document.documentElement.style.overflowX = "hidden";
        } else {
            document.body.style.overflow = previousBodyOverflow;
            previousBodyOverflow = "";
            document.documentElement.style.overflowX = "";
        }
    }

    function openDrawer() {
        // ensure drawer shows full labels when opened
        sidebar.classList.remove("collapsed");
        sidebar.classList.add("expanded");

        sidebar.classList.add("open");
        overlay.classList.add("visible");
        overlay.setAttribute("aria-hidden", "false");
        if (hamburger) hamburger.setAttribute("aria-expanded", "true");

        lockBodyScroll(true);

        // defensive inline style (not required)
        sidebar.style.zIndex = "72";
        overlay.style.zIndex = "70";
    }

    function closeDrawer() {
        sidebar.classList.remove("open");
        sidebar.classList.remove("expanded"); // allow collapsed state to reapply on narrow desktop
        overlay.classList.remove("visible");
        overlay.setAttribute("aria-hidden", "true");
        if (hamburger) hamburger.setAttribute("aria-expanded", "false");

        lockBodyScroll(false);

        sidebar.style.zIndex = "";
        overlay.style.zIndex = "";
    }

    function toggleDrawer() {
        if (sidebar.classList.contains("open")) closeDrawer();
        else openDrawer();
    }

    // apply responsive state
    function applyResponsiveState() {
        if (!isMobile()) {
            sidebar.classList.remove("open");
            overlay.classList.remove("visible");
            overlay.setAttribute("aria-hidden", "true");
            lockBodyScroll(false);
            if (hamburger) hamburger.setAttribute("aria-expanded", "false");
        }
        if (isNarrowDesktop()) {
            if (getStoredExpanded()) setExpandedState(true);
            else setCollapsedState(true);
        } else {
            sidebar.classList.remove("collapsed", "expanded");
        }
        if (isMobile()) {
            sidebar.classList.remove("collapsed", "expanded");
            closeDrawer();
        }
    }

    // wire events
    if (hamburger) {
        hamburger.addEventListener("click", function (e) {
            e.stopPropagation();
            toggleDrawer();
        });
    }
    if (expandBtn) {
        expandBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            if (sidebar.classList.contains("expanded")) setExpandedState(false);
            else {
                setExpandedState(true);
                sidebar.classList.remove("collapsed");
            }
        });
        expandBtn.addEventListener("keydown", function (e) {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                expandBtn.click();
            }
        });
    }

    overlay.addEventListener("click", function () {
        closeDrawer();
    });

    document.addEventListener(
        "click",
        function (ev) {
            if (!isMobile()) return;
            if (!sidebar.classList.contains("open")) return;
            var target = ev.target;
            if (
                !sidebar.contains(target) &&
                (!hamburger || !hamburger.contains(target))
            )
                closeDrawer();
        },
        true
    );

    document.addEventListener("keydown", function (ev) {
        if (ev.key === "Escape") {
            if (sidebar.classList.contains("open")) closeDrawer();
        }
    });

    window.addEventListener("resize", function () {
        clearTimeout(window.__admin_resize_timer);
        window.__admin_resize_timer = setTimeout(applyResponsiveState, 120);
    });

    sidebar.addEventListener("click", function (e) {
        e.stopPropagation();
    });

    // init
    setTimeout(function () {
        applyResponsiveState();
        if (
            isNarrowDesktop() &&
            !sidebar.classList.contains("collapsed") &&
            !sidebar.classList.contains("expanded")
        ) {
            if (getStoredExpanded()) sidebar.classList.add("expanded");
            else sidebar.classList.add("collapsed");
        }
        if (hamburger)
            hamburger.setAttribute(
                "aria-expanded",
                sidebar.classList.contains("open") ? "true" : "false"
            );
    }, 0);

    // debug API
    window.__adminSidebar = {
        open: openDrawer,
        close: closeDrawer,
        toggle: toggleDrawer,
        expand: function () {
            setExpandedState(true);
        },
        collapse: function () {
            setExpandedState(false);
        },
        isOpen: function () {
            return sidebar.classList.contains("open");
        },
        isExpanded: function () {
            return sidebar.classList.contains("expanded");
        },
    };
})();
