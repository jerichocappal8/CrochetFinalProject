(function () {
    "use strict";

    /* ---------- Sidebar / hamburger ---------- */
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
            // placeholder for any resize-driven work
        }, 180);
    });

    /* ---------- New images preview ---------- */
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
                img.style.width = "100px";
                img.style.height = "100px";
                img.style.objectFit = "cover";
                img.style.borderRadius = "8px";
                img.style.border = "1px solid rgba(20,16,12,0.04)";
                const reader = new FileReader();
                reader.onload = (ev) => (img.src = ev.target.result);
                reader.readAsDataURL(file);
                previewContainer.appendChild(img);
            });
        });
    }

    /* ---------- Delete existing image modal & API ---------- */
    const modalBackdrop = document.getElementById("img-modal-backdrop");
    const modalText = document.getElementById("img-modal-text");
    const modalConfirm = document.getElementById("img-modal-confirm");
    const modalCancel = document.getElementById("img-modal-cancel");
    let pendingImageId = null;
    let pendingCardEl = null;

    function openModal(message, imageId, cardEl) {
        modalText.textContent = message;
        pendingImageId = imageId;
        pendingCardEl = cardEl;
        modalBackdrop.style.display = "flex";
        requestAnimationFrame(() => modalBackdrop.classList.add("show"));
        modalCancel.focus();
    }

    function closeModal() {
        modalBackdrop.classList.remove("show");
        setTimeout(() => (modalBackdrop.style.display = "none"), 160);
        pendingImageId = null;
        pendingCardEl = null;
    }

    document.querySelectorAll(".img-delete-btn").forEach((btn) => {
        btn.addEventListener("click", () => {
            const id = btn.getAttribute("data-id");
            const name = btn.getAttribute("data-name") || "this image";
            const card = btn.closest(".img-card");
            openModal(
                `Delete image for "${name}"? This action cannot be undone.`,
                id,
                card
            );
        });
    });

    if (modalCancel) {
        modalCancel.addEventListener("click", closeModal);
    }

    if (modalBackdrop) {
        modalBackdrop.addEventListener("click", function (e) {
            if (e.target === modalBackdrop) closeModal();
        });
    }

    if (modalConfirm) {
        modalConfirm.addEventListener("click", async function () {
            if (!pendingImageId) return closeModal();
            const csrf = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            const url = `/admin/inventory/images/${pendingImageId}`;
            try {
                modalConfirm.disabled = true;
                const res = await fetch(url, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrf,
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error("delete failed", res.status, text);
                    alert("Failed to delete image.");
                    modalConfirm.disabled = false;
                    closeModal();
                    return;
                }

                if (pendingCardEl) {
                    pendingCardEl.remove();
                }
                modalConfirm.disabled = false;
                closeModal();
            } catch (err) {
                console.error(err);
                alert("An error occurred while deleting the image.");
                modalConfirm.disabled = false;
                closeModal();
            }
        });
    }

    document.addEventListener("keydown", (e) => {
        if (
            e.key === "Escape" &&
            modalBackdrop &&
            modalBackdrop.classList.contains("show")
        )
            closeModal();
    });

    /* ---------- Colors UI + per-color images ---------- */
    const paletteEl = document.getElementById("palette");
    const filterInput = document.getElementById("color-filter");
    const selectedChipsEl = document.getElementById("selected-chips");
    const hiddenInputs = document.getElementById("hidden-color-inputs");
    const colorImageFields = document.getElementById("color-image-fields");

    const serverColors = (function () {
        const c = window.CBR_EDIT_COLORS;
        if (!c || typeof c !== "object") return {};
        return Object.assign({}, c);
    })();

    const existingColorImages = (function () {
        const c = window.CBR_EDIT_COLOR_IMAGES;
        if (!c || typeof c !== "object") return {};
        return Object.assign({}, c);
    })();

    const initial = Array.isArray(window.CBR_EDIT_INITIAL_COLORS)
        ? window.CBR_EDIT_INITIAL_COLORS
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
        const f = (filter || "").trim().toLowerCase();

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
            tile.tabIndex = 0;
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

            if (selected.has(keyOf(name))) tile.classList.add("selected");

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
        if (selected.has(k)) selected.delete(k);
        else selected.set(k, { name: k, hex: hex || null });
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

        for (const [k, v] of selected.entries()) {
            const wrap = document.createElement("div");
            wrap.className = "color-image-field";

            const label = document.createElement("label");
            label.textContent = `Images for ${v.name}`;
            wrap.appendChild(label);

            const existing =
                existingColorImages[v.name] || existingColorImages[k];
            if (existing && existing.length) {
                const existingHint = document.createElement("div");
                existingHint.className = "hint";
                existingHint.textContent = "Existing images for this color:";
                wrap.appendChild(existingHint);

                const existingPreview = document.createElement("div");
                existingPreview.className = "color-preview";
                existing.forEach((img) => {
                    const el = document.createElement("img");
                    el.src = img.url;
                    el.alt = `${v.name} existing image`;
                    existingPreview.appendChild(el);
                });
                wrap.appendChild(existingPreview);
            }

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
            if (!serverColors[name]) serverColors[name] = hex || "";
            selected.set(keyOf(name), { name: name, hex: hex || null });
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

    /* ---------- Form validation ---------- */
    const form = document.getElementById("edit-product-form");
    if (form) {
        form.addEventListener("submit", function (e) {
            const nameEl = document.getElementById("name");
            const priceEl = document.getElementById("price");
            const name = nameEl ? nameEl.value.trim() : "";
            const price = priceEl ? priceEl.value : "";

            if (!name || price === "" || Number(price) < 0) {
                e.preventDefault();
                alert("Please provide a valid name and price.");
                if (!name && nameEl) nameEl.focus();
                return false;
            }
            syncHiddenInputs();
        });
    }

    /* small: help images on retina & layout */
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });
})();
