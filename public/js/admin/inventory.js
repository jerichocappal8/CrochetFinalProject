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
            renderSparkline();
        }, 180);
    });

    function renderSparkline() {
        const spark = document.getElementById("sparkline");
        if (!spark || !spark.getContext) return;
        const ctx = spark.getContext("2d");
        const device = window.devicePixelRatio || 1;
        const width = Math.max(240, spark.clientWidth);
        spark.width = Math.round(width * device);
        spark.height = Math.round(spark.clientHeight * device);
        ctx.setTransform(device, 0, 0, device, 0, 0);

        let data = window.DASHBOARD_SPARK || null;
        if (!data || !Array.isArray(data) || data.length === 0) {
            data = [];
            for (let i = 0; i < 7; i++)
                data.push(Math.round(Math.random() * 100) + 20);
        }
        const pad = 6,
            innerW = spark.clientWidth - pad * 2,
            innerH = spark.clientHeight - pad * 2;
        const max = Math.max(...data),
            min = Math.min(...data),
            range = Math.max(1, max - min);
        const points = data.map((v, i) => ({
            x: pad + (i / (data.length - 1)) * innerW,
            y: pad + innerH - ((v - min) / range) * innerH,
        }));
        ctx.clearRect(0, 0, spark.clientWidth, spark.clientHeight);
        const grad = ctx.createLinearGradient(0, 0, innerW, 0);
        grad.addColorStop(0, "rgba(155,126,74,1)");
        grad.addColorStop(1, "rgba(151,133,110,0.9)");
        ctx.beginPath();
        points.forEach((p, i) =>
            i === 0 ? ctx.moveTo(p.x, p.y) : ctx.lineTo(p.x, p.y)
        );
        ctx.strokeStyle = grad;
        ctx.lineWidth = 2;
        ctx.stroke();
        ctx.lineTo(points[points.length - 1].x, spark.clientHeight - pad);
        ctx.lineTo(points[0].x, spark.clientHeight - pad);
        ctx.closePath();
        const g2 = ctx.createLinearGradient(0, 0, 0, spark.clientHeight);
        g2.addColorStop(0, "rgba(151,133,110,0.12)");
        g2.addColorStop(1, "rgba(151,133,110,0)");
        ctx.fillStyle = g2;
        ctx.fill();
        points.forEach((p) => {
            ctx.beginPath();
            ctx.arc(p.x, p.y, 2.2, 0, Math.PI * 2);
            ctx.fillStyle = "rgba(151,133,110,0.95)";
            ctx.fill();
        });
    }

    Array.from(
        document.querySelectorAll("#orders-table tbody tr[tabindex]")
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

    const searchInput = document.getElementById("search-input");
    let searchTimer = null;
    if (searchInput) {
        searchInput.addEventListener("input", function () {
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                const form = searchInput.closest("form");
                if (form) form.submit();
            }, 500);
        });

        searchInput.addEventListener("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                const form = searchInput.closest("form");
                if (form) form.submit();
            }
        });
    }

    const modalBackdrop = document.getElementById("confirm-modal-backdrop");
    const modalText = document.getElementById("confirm-modal-text");
    const modalConfirm = document.getElementById("modal-confirm");
    const modalCancel = document.getElementById("modal-cancel");
    let activeForm = null;

    function openModal(message, form) {
        if (modalText) modalText.textContent = message;
        activeForm = form;
        modalBackdrop.style.display = "flex";
        requestAnimationFrame(() => modalBackdrop.classList.add("show"));
        modalCancel?.focus();
    }

    function closeModal() {
        modalBackdrop.classList.remove("show");
        setTimeout(() => {
            modalBackdrop.style.display = "none";
            activeForm = null;
        }, 160);
    }

    document.querySelectorAll(".btn-delete").forEach((btn) => {
        btn.addEventListener("click", function () {
            const name = btn.getAttribute("data-name") || "this item";
            const action = btn.getAttribute("data-action");
            const form = btn.closest("form");
            if (action && form) form.setAttribute("action", action);
            openModal(
                `Archive "${name}"? You can restore it later from Archived Products.`,
                form
            );
        });
    });

    modalCancel?.addEventListener("click", closeModal);
    modalBackdrop?.addEventListener("click", function (e) {
        if (e.target === modalBackdrop) closeModal();
    });

    modalConfirm?.addEventListener("click", function () {
        if (activeForm) {
            activeForm.submit();
            closeModal();
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && modalBackdrop.classList.contains("show"))
            closeModal();
    });

    document.querySelectorAll(".inv-table tbody tr").forEach((tr) => {
        tr.setAttribute("tabindex", "0");
    });

    renderSparkline();

    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });
})();
