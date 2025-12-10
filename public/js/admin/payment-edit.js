(function () {
    "use strict";

    // QR upload + validation
    const MAX_BYTES = 5 * 1024 * 1024;
    const ALLOWED = ["image/png", "image/jpeg"];

    const fileInput = document.getElementById("qr_image");
    const chooseBtn = document.getElementById("chooseBtn");
    const fileNameEl = document.getElementById("fileName");
    const previewWrap = document.getElementById("previewWrap");
    const previewImg = document.getElementById("previewImg");
    const removeFileBtn = document.getElementById("removeFile");
    const noQr = document.getElementById("noQr");
    const currentQr = document.getElementById("currentQr");
    const deleteQr = document.getElementById("deleteQr");
    const clientError = document.getElementById("clientError");

    function showClientError(msg) {
        if (!clientError) return;
        clientError.textContent = msg;
        clientError.style.display = msg ? "block" : "none";
    }

    chooseBtn?.addEventListener("click", () => fileInput?.click());

    fileInput?.addEventListener("change", function () {
        showClientError("");
        const file = this.files && this.files[0];
        if (!file) {
            if (fileNameEl) fileNameEl.textContent = "No file chosen";
            if (previewWrap) previewWrap.style.display = "none";
            if (currentQr) currentQr.style.opacity = "1";
            if (noQr) noQr.style.display = "";
            return;
        }

        if (!ALLOWED.includes(file.type)) {
            showClientError("Unsupported file type. Allowed: jpg, png.");
            this.value = "";
            if (fileNameEl) fileNameEl.textContent = "No file chosen";
            return;
        }

        if (file.size > MAX_BYTES) {
            showClientError("File too large. Max size is 5MB.");
            this.value = "";
            if (fileNameEl) fileNameEl.textContent = "No file chosen";
            return;
        }

        const sizeKB = Math.round(file.size / 1024);
        if (fileNameEl) fileNameEl.textContent = `${file.name} (${sizeKB} KB)`;

        const reader = new FileReader();
        reader.onload = (e) => {
            if (!previewImg || !previewWrap) return;
            previewImg.src = e.target.result;
            previewWrap.style.display = "block";
            if (noQr) noQr.style.display = "none";
            if (currentQr) currentQr.style.opacity = "0.4";
        };
        reader.readAsDataURL(file);
    });

    removeFileBtn?.addEventListener("click", () => {
        if (fileInput) fileInput.value = "";
        if (fileNameEl) fileNameEl.textContent = "No file chosen";
        if (previewWrap) previewWrap.style.display = "none";
        if (currentQr) currentQr.style.opacity = "1";
        if (noQr) noQr.style.display = "";
        showClientError("");
    });

    deleteQr?.addEventListener("click", function () {
        if (
            !confirm(
                "Remove current QR image? This will only take effect after saving."
            )
        )
            return;

        let input = document.querySelector('input[name="delete_qr"]');
        if (!input) {
            input = document.createElement("input");
            input.type = "hidden";
            input.name = "delete_qr";
            input.value = "1";
            const formEl = document.querySelector("form");
            if (formEl) formEl.appendChild(input);
        } else {
            input.value = "1";
        }

        if (currentQr) currentQr.style.display = "none";
        if (noQr) noQr.style.display = "";
        alert("Marked for deletion. Click Save to apply changes.");
    });

    const form = document.querySelector("form");
    form?.addEventListener("submit", function (e) {
        showClientError("");
        const f = fileInput && fileInput.files && fileInput.files[0];
        if (f) {
            if (!ALLOWED.includes(f.type)) {
                e.preventDefault();
                showClientError("Unsupported file type. Allowed: jpg, png.");
                return;
            }
            if (f.size > MAX_BYTES) {
                e.preventDefault();
                showClientError("File too large. Max size is 5MB.");
                return;
            }
        }
    });

    // cleanup stray elements
    document
        .querySelectorAll(".big-arrow, .arrow-large")
        .forEach((el) => el.remove());

    // sidebar / hamburger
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
        )
            closeSidebar();

        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            renderSparkline();
        }, 180);
    });

    // sparkline no-op if canvas not present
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
        const pad = 6;
        const innerW = spark.clientWidth - pad * 2;
        const innerH = spark.clientHeight - pad * 2;
        const max = Math.max(...data);
        const min = Math.min(...data);
        const range = Math.max(1, max - min);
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

    // images
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });

    renderSparkline();
})();
