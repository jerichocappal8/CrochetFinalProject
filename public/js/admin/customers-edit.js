(function () {
    "use strict";
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburger");
    const backdrop = document.getElementById("offcanvas-backdrop");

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

    // Close offcanvas when any sidebar link is clicked (mobile friendliness)
    Array.from(document.querySelectorAll("#sidebar a")).forEach((a) => {
        a.addEventListener("click", function () {
            if (window.innerWidth <= 680) closeSidebar();
        });
    });

    // Adjust sidebar state on resize
    window.addEventListener("resize", function () {
        if (window.innerWidth > 680 && sidebar.classList.contains("open"))
            closeSidebar();
    });

    // Focus first input in the form for convenience
    const firstInput = document.querySelector(
        ".panel-body input, .panel-body select"
    );
    if (firstInput) {
        firstInput.focus();
    }

    // Help with image decoding / responsiveness
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });
})();
