(function () {
    "use strict";
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburger");
    const backdrop = document.getElementById("offcanvas-backdrop");
    let resizeTimer = null;

    function openSidebar() {
        sidebar.classList.add("open");
        backdrop.classList.add("open");
        hamburger.setAttribute("aria-expanded", "true");
        document.documentElement.style.overflow = "hidden";
        document.body.style.overflow = "hidden";
    }
    function closeSidebar() {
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
        if (e.key === "Escape" && sidebar.classList.contains("open"))
            closeSidebar();
    });

    Array.from(document.querySelectorAll("#sidebar a")).forEach((a) => {
        a.addEventListener("click", function () {
            if (window.innerWidth <= 680) closeSidebar();
        });
    });

    window.addEventListener("resize", function () {
        // close offcanvas when resizing to large screen
        if (window.innerWidth > 680 && sidebar.classList.contains("open"))
            closeSidebar();

        // debounce placeholder for heavier ops
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {}, 180);
    });

    // ensure images don't overflow and help with retina icons
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });

    // accessible keyboard activation for table rows that have links
    Array.from(
        document.querySelectorAll("table.ad-table tbody tr[tabindex]")
    ).forEach((tr) => {
        tr.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                const href = this.querySelector("a")?.getAttribute("href");
                if (href) location.href = href;
            }
        });
        tr.addEventListener("keyup", function (e) {
            if (e.key === " ") {
                const href = this.querySelector("a")?.getAttribute("href");
                if (href) location.href = href;
            }
        });
    });
})();
