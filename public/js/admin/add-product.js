(function () {
    "use strict";

    /* ---------- HEADER / SIDEBAR FUNCTIONALITY (copied from reference) ---------- */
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

    if (hamburger) {
        hamburger.addEventListener("click", function () {
            const expanded = this.getAttribute("aria-expanded") === "true";
            if (expanded) closeSidebar();
            else openSidebar();
        });
    }

    if (backdrop) {
        backdrop.addEventListener("click", closeSidebar);
    }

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

    // sparkline stub from reference (safe even if no canvas on this page)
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

    // initial render (no-op here if sparkline doesn't exist)
    renderSparkline();

    // ensure images don't overflow and help with retina icons
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });

    /* ---------- ADD PRODUCT: GENERAL IMAGES PREVIEW ---------- */
    const imagesInput = document.getElementById("images");
    const previewContainer = document.getElementById("new-images-preview");
    if (imagesInput && previewContainer) {
        imagesInput.addEventListener("change", (e) => {
            previewContainer.innerHTML = "";
            const files = Array.from(e.target.files).slice(0, 8);
            files.forEach((file) => {
                if (!file.type.startsWith("image/")) return;
                const img = document.createElement("img");
                img.alt = file.name;
                const reader = new FileReader();
                reader.onload = (ev) => (img.src = ev.target.result);
                reader.readAsDataURL(file);
                previewContainer.appendChild(img);
            });
            if (files.length > 8) {
                const note = document.createElement("div");
                note.className = "hint";
                note.textContent = "Only the first 8 images will be previewed.";
                previewContainer.appendChild(note);
            }
        });
    }

    /* ---------- ADD PRODUCT: COLORS UI LOGIC ---------- */
    const serverColors = (function () {
        const c = window.CBR_COLORS;
        if (!c || typeof c !== "object") return {};
        return Object.assign({}, c);
    })();

    const paletteEl = document.getElementById("palette");
    const filterInput = document.getElementById("color-filter");
    const selectedChipsEl = document.getElementById("selected-chips");
    const hiddenInputs = document.getElementById("hidden-color-inputs");
    const colorImageFields = document.getElementById("color-image-fields");

    const initial = Array.isArray(window.CBR_INITIAL_AVAILABLE_COLORS)
        ? window.CBR_INITIAL_AVAILABLE_COLORS
        : [];

    const selected = new Map();

    function keyOf(name) {
        return String(name || "").trim();
    }

    function renderPalette(filter = "") {
        if (!paletteEl) return;
        paletteEl.innerHTML = "";
        const entries = Object.entries(serverColors);
        entries.sort((a, b) =>
            a[0].localeCompare(b[0], undefined, { sensitivity: "base" })
        );

        const f = filter.trim().toLowerCase();

        for (const [name, hex] of entries) {
            if (
                f &&
                !name.toLowerCase().includes(f) &&
                !(hex || "").toLowerCase().includes(f)
            )
                continue;

            const tile = document.createElement("button");
            tile.type = "button";
            tile.className = "tile";
            tile.setAttribute("role", "listitem");
            tile.dataset.name = name;
            tile.dataset.hex = hex || "";

            const swWrap = document.createElement("div");
            swWrap.className = "swatch-wrap";
            const sw = document.createElement("span");
            sw.className = "swatch";
            sw.style.background = hex || stringToColor(name);
            swWrap.appendChild(sw);

            const label = document.createElement("div");
            label.className = "name";
            label.textContent = name;

            tile.appendChild(swWrap);
            tile.appendChild(label);

            if (selected.has(keyOf(name))) {
                tile.classList.add("selected");
            }

            tile.addEventListener("click", onTileClick);
            tile.addEventListener("keydown", (ev) => {
                if (ev.key === "Enter" || ev.key === " ") {
                    ev.preventDefault();
                    onTileClick.call(tile, ev);
                }
            });

            paletteEl.appendChild(tile);
        }

        if (paletteEl.children.length === 0) {
            const empty = document.createElement("div");
            empty.className = "hint";
            empty.textContent =
                "No colors match your search. Add a custom color below.";
            paletteEl.appendChild(empty);
        }
    }

    function onTileClick() {
        const name = this.dataset.name;
        const hex = this.dataset.hex || "";
        toggleSelect(name, hex);
        renderPalette(filterInput ? filterInput.value || "" : "");
    }

    function toggleSelect(name, hex) {
        const k = keyOf(name);
        if (!k) return;

        if (selected.has(k)) {
            selected.delete(k);
        } else {
            selected.set(k, { name: k, hex: hex || null });
        }

        renderChips();
        syncHiddenInputs();
        renderColorImageFields();
    }

    function renderChips() {
        if (!selectedChipsEl) return;
        selectedChipsEl.innerHTML = "";

        for (const [k, v] of selected.entries()) {
            const chip = document.createElement("div");
            chip.className = "chip";
            chip.dataset.name = v.name;

            const sw = document.createElement("span");
            sw.className = "chip-swatch";
            sw.style.background = v.hex || stringToColor(v.name);
            chip.appendChild(sw);

            const txt = document.createElement("span");
            txt.textContent = v.name;
            chip.appendChild(txt);

            const remove = document.createElement("button");
            remove.type = "button";
            remove.className = "chip-remove";
            remove.setAttribute("aria-label", "Remove " + v.name);
            remove.textContent = "×";
            remove.addEventListener("click", () => {
                selected.delete(k);
                renderChips();
                syncHiddenInputs();
                renderColorImageFields();
                renderPalette(filterInput ? filterInput.value || "" : "");
            });
            chip.appendChild(remove);

            selectedChipsEl.appendChild(chip);
        }
    }

    function renderColorImageFields() {
        if (!colorImageFields) return;
        colorImageFields.innerHTML = "";

        for (const [_, v] of selected.entries()) {
            const wrap = document.createElement("div");
            wrap.className = "color-image-field";

            const label = document.createElement("label");
            label.textContent = `Images for ${v.name}`;
            wrap.appendChild(label);

            const input = document.createElement("input");
            input.type = "file";
            input.name = `color_images[${v.name}][]`;
            input.multiple = true;
            input.accept = "image/*";
            wrap.appendChild(input);

            const hint = document.createElement("div");
            hint.className = "hint";
            hint.textContent = "Upload one or more images for this color.";
            wrap.appendChild(hint);

            const preview = document.createElement("div");
            preview.className = "color-preview";
            wrap.appendChild(preview);

            input.addEventListener("change", () => {
                preview.innerHTML = "";
                const files = Array.from(input.files || []);
                files.forEach((file) => {
                    if (!file.type.startsWith("image/")) return;
                    const img = document.createElement("img");
                    img.alt = file.name;
                    const reader = new FileReader();
                    reader.onload = (e) => (img.src = e.target.result);
                    reader.readAsDataURL(file);
                    preview.appendChild(img);
                });
            });

            colorImageFields.appendChild(wrap);
        }
    }

    function syncHiddenInputs() {
        if (!hiddenInputs) return;
        hiddenInputs.innerHTML = "";
        for (const [_, v] of selected.entries()) {
            const inp = document.createElement("input");
            inp.type = "hidden";
            inp.name = "available_colors[]";
            inp.value = v.name;
            hiddenInputs.appendChild(inp);
        }
    }

    const customNameInput = document.getElementById("custom_color_name");
    const customHexInput = document.getElementById("custom_color_hex");
    const customAddBtn = document.getElementById("custom_add_btn");

    if (customAddBtn) {
        customAddBtn.addEventListener("click", () => {
            let name = (customNameInput.value || "").trim();
            let hex = (customHexInput.value || "").trim();

            if (!name) {
                customNameInput.focus();
                return;
            }

            if (hex && hex[0] !== "#") hex = "#" + hex;

            if (!serverColors[name]) {
                serverColors[name] = hex || "";
            }

            selected.set(keyOf(name), { name, hex: hex || null });

            customNameInput.value = "";
            customHexInput.value = "";

            renderChips();
            syncHiddenInputs();
            renderColorImageFields();
            renderPalette(filterInput ? filterInput.value || "" : "");
        });
    }

    if (filterInput) {
        filterInput.addEventListener("input", () => {
            renderPalette(filterInput.value || "");
        });
    }

    function stringToColor(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            hash = str.charCodeAt(i) + ((hash << 5) - hash);
        }
        let color = "#";
        for (let i = 0; i < 3; i++) {
            const value = (hash >> (i * 8)) & 0xff;
            color += ("00" + value.toString(16)).slice(-2);
        }
        return color;
    }

    (function initColors() {
        (initial || []).forEach((s) => {
            const k = keyOf(s);
            if (!k) return;
            const hex = serverColors[k] ?? null;
            selected.set(k, { name: k, hex: hex || null });
        });

        renderChips();
        syncHiddenInputs();
        renderColorImageFields();
        renderPalette();
    })();

    /* ---------- ADD PRODUCT: BASIC CLIENT-SIDE VALIDATION ---------- */
    const form = document.getElementById("create-product-form");
    if (form) {
        form.addEventListener("submit", function (e) {
            const nameEl = document.getElementById("name");
            const priceEl = document.getElementById("price");
            const name = nameEl ? nameEl.value.trim() : "";
            const price = priceEl ? priceEl.value : "";

            if (!name || price === "" || Number(price) < 0) {
                e.preventDefault();
                alert(
                    "Please provide a valid product name and non-negative price."
                );
                if (!name && nameEl) nameEl.focus();
                return false;
            }

            // ensure colors are synced before submit
            syncHiddenInputs();

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
            }
        });
    }
})();
