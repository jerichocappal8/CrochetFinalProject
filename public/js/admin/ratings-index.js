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

    // Close offcanvas when any sidebar link is clicked (mobile)
    Array.from(document.querySelectorAll("#sidebar a")).forEach((a) => {
        a.addEventListener("click", function () {
            if (window.innerWidth <= 680) closeSidebar();
        });
    });

    // Close offcanvas when resizing to large screen
    window.addEventListener("resize", function () {
        if (
            window.innerWidth > 680 &&
            sidebar &&
            sidebar.classList.contains("open")
        )
            closeSidebar();
    });

    // Image lightbox logic
    const lightbox = document.getElementById("image-lightbox");
    const lightboxImg = document.getElementById("lightbox-img");
    const closeBtn = document.getElementById("lightbox-close");

    function openLightbox(src) {
        if (!src || !lightbox || !lightboxImg) return;
        lightboxImg.src = src;
        lightbox.style.display = "flex";
        document.documentElement.style.overflow = "hidden";
        document.body.style.overflow = "hidden";
    }
    function closeLightbox() {
        if (!lightbox || !lightboxImg) return;
        lightbox.style.display = "none";
        lightboxImg.src = "";
        document.documentElement.style.overflow = "";
        document.body.style.overflow = "";
    }

    document.querySelectorAll(".review-photo-thumb").forEach((img) => {
        img.addEventListener("click", () => {
            const full = img.getAttribute("data-full") || img.src;
            openLightbox(full);
        });
    });

    closeBtn?.addEventListener("click", closeLightbox);

    lightbox?.addEventListener("click", (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    document.addEventListener("keydown", (e) => {
        if (
            e.key === "Escape" &&
            lightbox &&
            lightbox.style.display === "flex"
        ) {
            closeLightbox();
        }
    });

    // Ensure images don't overflow and help with retina icons
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });
})();
