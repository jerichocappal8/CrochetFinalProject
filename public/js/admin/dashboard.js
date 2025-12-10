(function () {
    "use strict";

    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburger");
    const backdrop = document.getElementById("offcanvas-backdrop");
    let resizeTimer = null;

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

    if (hamburger) {
        hamburger.addEventListener("click", function () {
            const expanded = this.getAttribute("aria-expanded") === "true";
            expanded ? closeSidebar() : openSidebar();
        });
    }

    if (backdrop) {
        backdrop.addEventListener("click", closeSidebar);
    }

    document.addEventListener("keydown", function (e) {
        if (
            e.key === "Escape" &&
            sidebar &&
            sidebar.classList.contains("open")
        ) {
            closeSidebar();
        }
    });

    Array.from(document.querySelectorAll("#sidebar a")).forEach((a) => {
        a.addEventListener("click", function () {
            if (window.innerWidth <= 680) closeSidebar();
        });
    });

    window.addEventListener("resize", function () {
        if (
            window.innerWidth > 680 &&
            sidebar &&
            sidebar.classList.contains("open")
        ) {
            closeSidebar();
        }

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
        const width = Math.max(240, spark.clientWidth || 240);
        const height = spark.clientHeight || 56;

        spark.width = Math.round(width * device);
        spark.height = Math.round(height * device);
        ctx.setTransform(device, 0, 0, device, 0, 0);

        let data = [];
        try {
            const raw = spark.dataset.spark;
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) data = parsed;
            }
        } catch {}

        if (!data.length) {
            for (let i = 0; i < 7; i++) {
                data.push(Math.round(Math.random() * 100) + 20);
            }
        }

        const pad = 6;
        const innerW = (spark.clientWidth || width) - pad * 2;
        const innerH = (spark.clientHeight || height) - pad * 2;
        const max = Math.max(...data);
        const min = Math.min(...data);
        const range = Math.max(1, max - min);

        const points = data.map((v, i) => ({
            x: pad + (i / (data.length - 1 || 1)) * innerW,
            y: pad + innerH - ((v - min) / range) * innerH,
        }));

        ctx.clearRect(0, 0, width, height);

        const grad = ctx.createLinearGradient(0, 0, innerW, 0);
        grad.addColorStop(0, "rgba(155,126,74,1)");
        grad.addColorStop(1, "rgba(151,133,110,0.9)");

        ctx.beginPath();
        points.forEach((p, i) => {
            if (i === 0) ctx.moveTo(p.x, p.y);
            else ctx.lineTo(p.x, p.y);
        });
        ctx.strokeStyle = grad;
        ctx.lineWidth = 2;
        ctx.stroke();

        ctx.lineTo(points[points.length - 1].x, height - pad);
        ctx.lineTo(points[0].x, height - pad);
        ctx.closePath();

        const g2 = ctx.createLinearGradient(0, 0, 0, height);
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

    renderSparkline();

    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });
})();
