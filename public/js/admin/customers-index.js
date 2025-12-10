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

    // Sidebar off-canvas behavior (mobile) – same as reference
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

    // close offcanvas when nav links are clicked on mobile
    Array.from(document.querySelectorAll("#sidebar a")).forEach((a) => {
        a.addEventListener("click", function () {
            if (window.innerWidth <= 680) closeSidebar();
        });
    });

    // search + client-side filter
    const input = document.getElementById("customer-search");
    const rows = document.querySelectorAll("#customers-table tbody tr");
    let timer = null;

    function applyFilter(q) {
        const term = (q || "").trim().toLowerCase();
        rows.forEach((tr) => {
            const name = (tr.dataset.name || "").toLowerCase();
            const email = (tr.dataset.email || "").toLowerCase();
            const visible =
                !term || name.includes(term) || email.includes(term);
            tr.style.display = visible ? "" : "none";
        });
    }

    if (input) {
        input.addEventListener("input", (e) => {
            if (timer) clearTimeout(timer);
            timer = setTimeout(() => applyFilter(e.target.value), 200);
        });

        input.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                document.getElementById("search-form")?.submit();
            }
        });
    }

    // row interactions
    rows.forEach((tr) => {
        tr.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                const link = tr.querySelector("a.btn-view");
                if (link) link.click();
            }
        });

        tr.addEventListener("click", (e) => {
            if (
                e.target.closest("a") ||
                e.target.closest("button") ||
                e.target.closest("input")
            )
                return;
            const link = tr.querySelector("a.btn-view");
            if (link) window.location.href = link.href;
        });
    });

    // close offcanvas on resize > 680
    let resizeTimer = null;
    window.addEventListener("resize", function () {
        if (window.innerWidth > 680 && sidebar.classList.contains("open"))
            closeSidebar();
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {}, 120);
    });

    // accessibility keyboard nav hint
    document.body.addEventListener("keydown", function (e) {
        if (e.key === "Tab")
            document.documentElement.classList.add("keyboard-nav");
    });
})();
