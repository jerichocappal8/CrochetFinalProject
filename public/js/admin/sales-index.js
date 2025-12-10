(function () {
    "use strict";

    /* ===== SIDEBAR / LAYOUT (same behavior as other admin pages) ===== */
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
            // No sparkline on this page, but kept for consistency; will no-op if element missing.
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

    // ensure images don't overflow and help with retina icons
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });

    /* ===== SALES PAGE LOGIC: search, sort, export CSV ===== */

    function getRows() {
        return Array.from(
            document.querySelectorAll("#products-table tbody tr")
        );
    }

    // Search/filter
    const searchInput = document.getElementById("product-search");
    const clearBtn = document.getElementById("clear-search");

    function filterRows(q) {
        const query = (q || "").trim().toLowerCase();
        getRows().forEach((tr) => {
            const name = (tr.dataset.name || "").toLowerCase();
            const units = tr.dataset.units || "";
            const revenue = tr.dataset.revenue || "";
            const visible =
                !query ||
                name.includes(query) ||
                units.includes(query) ||
                revenue.includes(query);
            tr.style.display = visible ? "" : "none";
        });
    }

    let searchTimer = null;
    if (searchInput) {
        searchInput.addEventListener("input", (e) => {
            if (searchTimer) clearTimeout(searchTimer);
            searchTimer = setTimeout(() => filterRows(e.target.value), 180);
        });
    }

    if (clearBtn) {
        clearBtn.addEventListener("click", () => {
            if (searchInput) searchInput.value = "";
            filterRows("");
        });
    }

    // Sorting
    const headers = Array.from(
        document.querySelectorAll("#products-table thead th.sortable")
    );
    let currentSort = { key: null, dir: 1 }; // dir: 1 asc, -1 desc

    function sortBy(key, dir) {
        const tbody = document.querySelector("#products-table tbody");
        if (!tbody) return;
        const rows = getRows().filter((r) => r.style.display !== "none");
        rows.sort((a, b) => {
            let va =
                a.dataset[key] ??
                a.querySelector("." + ("col-" + key))?.innerText ??
                "";
            let vb =
                b.dataset[key] ??
                b.querySelector("." + ("col-" + key))?.innerText ??
                "";
            if (key === "units" || key === "revenue") {
                va = parseFloat(va) || 0;
                vb = parseFloat(vb) || 0;
                return (va - vb) * dir;
            }
            va = va.toString().toLowerCase();
            vb = vb.toString().toLowerCase();
            if (va < vb) return -1 * dir;
            if (va > vb) return 1 * dir;
            return 0;
        });
        rows.forEach((r) => tbody.appendChild(r));
    }

    headers.forEach((h) => {
        h.addEventListener("click", () => {
            const key =
                h.dataset.key || (h.className || "").replace("col-", "").trim();
            if (currentSort.key === key) currentSort.dir = -currentSort.dir;
            else {
                currentSort.key = key;
                currentSort.dir = -1;
            }
            headers.forEach((x) => x.classList.remove("sort-asc", "sort-desc"));
            h.classList.add(currentSort.dir === 1 ? "sort-asc" : "sort-desc");
            sortBy(key, currentSort.dir);
        });
    });

    // CSV export of visible rows
    function downloadCSV(filename, rows) {
        const csv = rows
            .map((r) =>
                r
                    .map((cell) => {
                        if (typeof cell === "string" && cell.includes(",")) {
                            return '"' + cell.replace(/"/g, '""') + '"';
                        }
                        return cell;
                    })
                    .join(",")
            )
            .join("\n");
        const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
        const link = document.createElement("a");
        link.href = URL.createObjectURL(blob);
        link.setAttribute("download", filename);
        document.body.appendChild(link);
        link.click();
        link.remove();
    }

    const exportBtn = document.getElementById("export-csv");
    if (exportBtn) {
        exportBtn.addEventListener("click", function () {
            const rows = getRows().filter((r) => r.style.display !== "none");
            if (rows.length === 0) {
                alert("No rows to export");
                return;
            }
            const data = [["Product Name", "Units Sold", "Revenue"]];
            rows.forEach((r) => {
                const name =
                    r.querySelector(".col-name")?.innerText.trim() || "";
                const units =
                    r.querySelector(".col-units")?.innerText.trim() || "";
                const rev =
                    r
                        .querySelector(".col-rev")
                        ?.innerText.replace("₱", "")
                        .trim() || "";
                data.push([
                    name,
                    units.replace(/,/g, ""),
                    rev.replace(/,/g, ""),
                ]);
            });
            downloadCSV("products-sold.csv", data);
        });
    }

    // initial sort by revenue desc if present
    if (document.querySelector("#products-table")) {
        const revHeader = document.querySelector(
            '#products-table thead th[data-key="revenue"]'
        );
        if (revHeader) {
            revHeader.classList.add("sort-desc");
            currentSort = { key: "revenue", dir: -1 };
            sortBy("revenue", -1);
        }
    }

    // accessibility: enable keyboard sorting (Enter/Space)
    headers.forEach((h) => {
        h.tabIndex = 0;
        h.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                h.click();
            }
        });
    });
})();
