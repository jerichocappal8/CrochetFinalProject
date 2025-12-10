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
        if (window.innerWidth > 680 && sidebar.classList.contains("open"))
            closeSidebar();

        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            // reserved for future resize work
        }, 180);
    });

    const searchInput = document.getElementById("order-search");
    let timer = null;

    function filter(q) {
        const term = (q || "").trim().toLowerCase();
        document.querySelectorAll("#orders-table tbody tr").forEach((tr) => {
            if (!tr.dataset) {
                tr.style.display = "";
                return;
            }
            const id = (tr.dataset.id || "").toString();
            const cust = (tr.dataset.customer || "").toLowerCase();
            const status = (tr.dataset.status || "").toLowerCase();
            const date = (tr.dataset.date || "").toLowerCase();

            const visible =
                !term ||
                id.includes(term) ||
                cust.includes(term) ||
                status.includes(term) ||
                date.includes(term);

            tr.style.display = visible ? "" : "none";
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", (e) => {
            if (timer) clearTimeout(timer);
            timer = setTimeout(() => filter(e.target.value), 220);
        });

        searchInput.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                document.getElementById("search-form")?.submit();
            }
        });
    }

    document
        .querySelectorAll("#orders-table tbody tr[tabindex]")
        .forEach((tr) => {
            tr.addEventListener("keydown", function (e) {
                if (e.key === "Enter") {
                    const a = this.querySelector("a");
                    if (a) a.click();
                }
            });

            tr.addEventListener("click", function (e) {
                if (
                    e.target.closest("a") ||
                    e.target.closest("button") ||
                    e.target.closest("input")
                )
                    return;
                const a = this.querySelector("a");
                if (a) location.href = a.href;
            });
        });

    document.body.addEventListener("keydown", function (e) {
        if (e.key === "Tab")
            document.documentElement.classList.add("keyboard-nav");
    });

    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });
})();
