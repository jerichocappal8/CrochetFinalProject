(function () {
    "use strict";

    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburger");
    const backdrop = document.getElementById("offcanvas-backdrop");

    function openSidebar() {
        if (!sidebar || !backdrop || !hamburger) return;
        sidebar.classList.add("open");
        backdrop.classList.add("open");
        hamburger.setAttribute("aria-expanded", "true");
        document.documentElement.style.overflow = "hidden";
        document.body.style.overflow = "hidden";
    }
    function closeSidebar() {
        if (!sidebar || !backdrop || !hamburger) return;
        sidebar.classList.remove("open");
        backdrop.classList.remove("open");
        hamburger.setAttribute("aria-expanded", "false");
        document.documentElement.style.overflow = "";
        document.body.style.overflow = "";
    }

    hamburger?.addEventListener("click", function () {
        const expanded = this.getAttribute("aria-expanded") === "true";
        if (expanded) closeSidebar();
        else openSidebar();
    });

    backdrop?.addEventListener("click", closeSidebar);

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && sidebar && sidebar.classList.contains("open"))
            closeSidebar();
    });

    // Close offcanvas when nav links are clicked on mobile
    Array.from(document.querySelectorAll("#sidebar a")).forEach((a) => {
        a.addEventListener("click", function () {
            if (window.innerWidth <= 680) closeSidebar();
        });
    });

    // Close offcanvas when resizing to larger screens
    window.addEventListener("resize", function () {
        if (
            window.innerWidth > 680 &&
            sidebar &&
            sidebar.classList.contains("open")
        )
            closeSidebar();
    });

    // Make rows keyboard-friendly: Enter triggers first link if present
    Array.from(
        document.querySelectorAll('#reports-tbody tr[tabindex="0"]')
    ).forEach((tr) => {
        tr.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                const link = this.querySelector("a");
                if (link) location.href = link.href;
            }
        });
    });

    // Defensive image setup
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });

    // Remove any stray large arrow elements if present
    document
        .querySelectorAll(".big-arrow, .arrow-large")
        .forEach((el) => el.remove());
})();
