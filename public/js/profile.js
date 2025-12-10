document.addEventListener("DOMContentLoaded", () => {
    const provinceSelect = document.getElementById("province_select");
    const citySelect = document.getElementById("city_select");
    const barangaySelect = document.getElementById("barangay_select");

    const provinceID = document.getElementById("province_id");
    const cityID = document.getElementById("city_id");
    const barangayID = document.getElementById("barangay_id");

    const province = document.getElementById("province");
    const city = document.getElementById("city");
    const barangay = document.getElementById("barangay");

    const provinceFancy = document.getElementById("province_fancy");
    const cityFancy = document.getElementById("city_fancy");
    const barangayFancy = document.getElementById("barangay_fancy");

    if (
        !provinceSelect ||
        !citySelect ||
        !barangaySelect ||
        !provinceFancy ||
        !cityFancy ||
        !barangayFancy
    ) {
        return;
    }

    const fancyMap = {
        province_select: provinceFancy,
        city_select: cityFancy,
        barangay_select: barangayFancy,
    };

    function getOptionTextByValue(selectEl, value) {
        const opt = Array.from(selectEl.options).find((o) => o.value == value);
        return opt ? opt.textContent : "";
    }

    function buildListFor(selectEl, fancyEl) {
        if (fancyEl._panel) return;

        const panel = document.createElement("div");
        panel.className = "fancy-panel";
        panel.setAttribute("role", "listbox");
        panel.id = fancyEl.id.replace("_fancy", "") + "_listbox";

        const searchWrap = document.createElement("div");
        searchWrap.className = "fancy-search";

        const searchInput = document.createElement("input");
        searchInput.type = "search";
        searchInput.className = "fancy-search-input";
        searchInput.placeholder = "Search...";
        searchWrap.appendChild(searchInput);

        const list = document.createElement("div");
        list.className = "fancy-list";

        panel.appendChild(searchWrap);
        panel.appendChild(list);
        document.body.appendChild(panel);

        fancyEl._panel = panel;
        fancyEl._list = list;
        fancyEl._search = searchInput;

        searchInput.addEventListener("input", () => {
            const q = searchInput.value.trim().toLowerCase();
            Array.from(selectEl.options).forEach((opt) => {
                const el = list.querySelector(`[data-val="${opt.value}"]`);
                if (!el) return;
                const text = opt.textContent.toLowerCase();
                el.style.display = !q || text.includes(q) ? "" : "none";
            });
        });

        panel.addEventListener("keydown", (ev) => {
            const visibleItems = Array.from(
                list.querySelectorAll(".fancy-item")
            ).filter((i) => i.offsetParent !== null);
            if (!visibleItems.length) return;

            const current = panel.querySelector(".fancy-item.focused");
            let idx = visibleItems.indexOf(current);

            if (ev.key === "ArrowDown") {
                ev.preventDefault();
                idx = (idx + 1) % visibleItems.length;
                focusItem(visibleItems[idx]);
            } else if (ev.key === "ArrowUp") {
                ev.preventDefault();
                idx = (idx - 1 + visibleItems.length) % visibleItems.length;
                focusItem(visibleItems[idx]);
            } else if (ev.key === "Enter") {
                ev.preventDefault();
                if (current) current.click();
            } else if (ev.key === "Escape") {
                hidePanel(fancyEl);
            }
        });

        document.addEventListener("click", (e) => {
            if (!panel.contains(e.target) && !fancyEl.contains(e.target)) {
                hidePanel(fancyEl);
            }
        });

        list.addEventListener(
            "wheel",
            (e) => {
                e.stopPropagation();
            },
            { passive: true }
        );
        list.addEventListener(
            "touchmove",
            (e) => {
                e.stopPropagation();
            },
            { passive: true }
        );

        function focusItem(item) {
            list.querySelectorAll(".fancy-item").forEach((i) =>
                i.classList.remove("focused")
            );
            if (item) {
                item.classList.add("focused");
                item.scrollIntoView({ block: "nearest" });
            }
        }
    }

    function openPanel(selectEl, fancyEl) {
        buildListFor(selectEl, fancyEl);

        const list = fancyEl._list;
        list.innerHTML = "";
        Array.from(selectEl.options).forEach((opt) => {
            const item = document.createElement("div");
            item.className = "fancy-item";
            item.dataset.val = opt.value;
            item.setAttribute("role", "option");
            item.textContent = opt.textContent;
            if (opt.value && getHiddenIdFor(selectEl.id).value == opt.value) {
                item.classList.add("selected");
            }

            item.addEventListener("click", (ev) => {
                ev.stopPropagation();
                // user click => cascade is allowed
                setSelectionFromFancy(
                    selectEl,
                    fancyEl,
                    opt.value,
                    opt.textContent
                );
                hidePanel(fancyEl);
                fancyEl.focus();
            });
            list.appendChild(item);
        });

        const rect = fancyEl.getBoundingClientRect();
        const panel = fancyEl._panel;
        panel.style.minWidth = Math.max(rect.width, 260) + "px";
        panel.style.display = "block";

        const left = rect.left + window.scrollX;
        const belowTop = rect.bottom + window.scrollY + 8;
        const aboveTop = rect.top + window.scrollY - 8;

        const viewportHeight = window.innerHeight;
        const spaceBelow =
            window.scrollY +
            viewportHeight -
            (rect.bottom + window.scrollY) -
            12;
        const spaceAbove = rect.top + window.scrollY - 12;

        const desiredMax = 300;
        if (spaceBelow >= Math.min(desiredMax, 120)) {
            panel.style.top = belowTop + "px";
            panel.style.left = left + "px";
            panel.style.maxHeight =
                Math.min(desiredMax, Math.max(120, spaceBelow)) + "px";
        } else {
            const usedHeight = Math.min(desiredMax, Math.max(120, spaceAbove));
            panel.style.top = Math.max(8, aboveTop - usedHeight) + "px";
            panel.style.left = left + "px";
            panel.style.maxHeight = usedHeight + "px";
        }

        panel.style.position = "absolute";
        fancyEl.setAttribute("aria-expanded", "true");
        fancyEl._search.value = "";
        fancyEl._search.focus();

        const selected = panel.querySelector(".fancy-item.selected");
        if (selected) selected.classList.add("focused");
    }

    function hidePanel(fancyEl) {
        if (!fancyEl._panel) return;
        fancyEl._panel.style.display = "none";
        fancyEl.setAttribute("aria-expanded", "false");
    }
    function setSelectionFromFancy(selectEl, fancyEl, val, text, options = {}) {
        const { skipCascade = false } = options;

        const hiddenId = getHiddenIdFor(selectEl.id);
        hiddenId.value = val || "";

        const hiddenName = document.getElementById(
            selectEl.id.replace("_select", "")
        );
        if (hiddenName) hiddenName.value = text || "";

        const label = fancyEl.querySelector(".fancy-label");
        if (text) {
            label.textContent = text;
        } else {
            const opt = selectEl.options[selectEl.selectedIndex] || {
                text: "Select",
            };
            label.textContent = opt.text;
        }

        const clearBtn = fancyEl.querySelector(".fancy-clear");
        clearBtn.hidden = !val;
        if (selectEl.id === "province_select" && !skipCascade) {
            document.getElementById("city_id").value = "";
            document.getElementById("barangay_id").value = "";
            document.getElementById("city").value = "";
            document.getElementById("barangay").value = "";
            setFancyLabel("city_select", "Select City");
            setFancyLabel("barangay_select", "Select Barangay");
            if (val) loadCities(val);
        }

        if (selectEl.id === "city_select" && !skipCascade) {
            document.getElementById("barangay_id").value = "";
            document.getElementById("barangay").value = "";
            setFancyLabel("barangay_select", "Select Barangay");
            if (val) loadBarangays(val);
        }

        const option = Array.from(selectEl.options).find((o) => o.value == val);
        selectEl.value = option ? val : "";

        selectEl.dispatchEvent(new Event("change", { bubbles: true }));
    }

    function setFancyLabel(selectId, text) {
        const fancy = fancyMap[selectId];
        if (!fancy) return;
        fancy.querySelector(".fancy-label").textContent = text;
        const clearBtn = fancy.querySelector(".fancy-clear");
        clearBtn.hidden = true;
    }

    function getHiddenIdFor(selectId) {
        if (selectId === "province_select") return provinceID;
        if (selectId === "city_select") return cityID;
        if (selectId === "barangay_select") return barangayID;
        return { value: "" };
    }

    [provinceFancy, cityFancy, barangayFancy].forEach((fancy) => {
        const targetId = fancy.dataset.target;
        const selectEl = document.getElementById(targetId);

        fancy.addEventListener("click", (e) => {
            e.stopPropagation();
            openPanel(selectEl, fancy);
        });

        fancy.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                openPanel(selectEl, fancy);
            }
            if (e.key === "Backspace" || e.key === "Delete") {
                setSelectionFromFancy(selectEl, fancy, "", "");
            }
        });

        const cbtn = fancy.querySelector(".fancy-clear");
        cbtn.addEventListener("click", (e) => {
            e.stopPropagation();
            setSelectionFromFancy(selectEl, fancy, "", "");
        });
    });

    if (provinceID.value) {
        const txt =
            getOptionTextByValue(provinceSelect, provinceID.value) ||
            province.value ||
            "Select Province";

        const label = provinceFancy.querySelector(".fancy-label");
        label.textContent = txt;

        const clearBtn = provinceFancy.querySelector(".fancy-clear");
        clearBtn.hidden = !provinceID.value;

        if (!province.value) {
            province.value = txt;
        }
        loadCities(provinceID.value, true);
    } else {
        setFancyLabel("province_select", "Select Province");
    }

    if (cityID.value) {
        const txt =
            getOptionTextByValue(citySelect, cityID.value) ||
            city.value ||
            "Select City";

        setSelectionFromFancy(citySelect, cityFancy, cityID.value, txt, {
            skipCascade: true,
        });

        loadBarangays(cityID.value, true);
    } else {
        setFancyLabel("city_select", "Select City");
    }

    if (barangayID.value) {
        const txt =
            getOptionTextByValue(barangaySelect, barangayID.value) ||
            barangay.value ||
            "Select Barangay";

        setSelectionFromFancy(
            barangaySelect,
            barangayFancy,
            barangayID.value,
            txt,
            { skipCascade: true }
        );
    } else if (barangay.value) {
        setFancyLabel("barangay_select", barangay.value);
    } else {
        setFancyLabel("barangay_select", "Select Barangay");
    }

    // ---------- SELECT CHANGE LISTENERS (user actions) ----------

    provinceSelect.addEventListener("change", () => {
        const id = provinceSelect.value;
        const opt = provinceSelect.options[provinceSelect.selectedIndex];
        const text = opt ? opt.text : "";
        setSelectionFromFancy(provinceSelect, provinceFancy, id, text);
    });

    citySelect.addEventListener("change", () => {
        const id = citySelect.value;
        const opt = citySelect.options[citySelect.selectedIndex];
        const text = opt ? opt.text : "";
        setSelectionFromFancy(citySelect, cityFancy, id, text);
    });

    barangaySelect.addEventListener("change", () => {
        const id = barangaySelect.value;
        const opt = barangaySelect.options[barangaySelect.selectedIndex];
        const text = opt ? opt.text : "";
        setSelectionFromFancy(barangaySelect, barangayFancy, id, text);
    });

    // ---------- AJAX LOADERS ----------

    async function loadCities(provinceId, prefill = false) {
        setFancyLabel("city_select", "Loading cities...");
        citySelect.innerHTML = '<option value="">Loading...</option>';
        try {
            const response = await fetch(`/api/cities/${provinceId}`);
            if (!response.ok) throw new Error("Failed to fetch cities");
            const data = await response.json();

            citySelect.innerHTML = '<option value="">Select City</option>';
            data.forEach((c) => {
                const opt = document.createElement("option");
                opt.value = c.id;
                opt.textContent = c.name;
                citySelect.appendChild(opt);
            });

            if (prefill && cityID.value) {
                citySelect.value = cityID.value;
                const txt =
                    getOptionTextByValue(citySelect, cityID.value) ||
                    city.value ||
                    "";
                setSelectionFromFancy(
                    citySelect,
                    cityFancy,
                    cityID.value,
                    txt,
                    { skipCascade: true }
                );
            } else {
                setFancyLabel("city_select", "Select City");
            }

            if (!barangayID.value) {
                barangaySelect.innerHTML =
                    '<option value="">Select Barangay</option>';
                setFancyLabel("barangay_select", "Select Barangay");
            }
        } catch (err) {
            console.error(err);
            setFancyLabel("city_select", "Error loading cities");
            citySelect.innerHTML = '<option value="">Select City</option>';
        }
    }

    async function loadBarangays(cityId, prefill = false) {
        setFancyLabel("barangay_select", "Loading barangays...");
        barangaySelect.innerHTML = '<option value="">Loading...</option>';
        try {
            const response = await fetch(`/api/barangays/${cityId}`);
            if (!response.ok) throw new Error("Failed to fetch barangays");
            const data = await response.json();

            barangaySelect.innerHTML =
                '<option value="">Select Barangay</option>';
            data.forEach((b) => {
                const opt = document.createElement("option");
                opt.value = b.id;
                opt.textContent = b.name;
                barangaySelect.appendChild(opt);
            });

            if (barangayID.value) {
                barangaySelect.value = barangayID.value;
                const txt =
                    getOptionTextByValue(barangaySelect, barangayID.value) ||
                    barangay.value ||
                    "";
                setSelectionFromFancy(
                    barangaySelect,
                    barangayFancy,
                    barangayID.value,
                    txt,
                    { skipCascade: true }
                );
            } else {
                setFancyLabel("barangay_select", "Select Barangay");
            }
        } catch (err) {
            console.error(err);
            setFancyLabel("barangay_select", "Error loading barangays");
            barangaySelect.innerHTML =
                '<option value="">Select Barangay</option>';
        }
    }

    window.addEventListener("resize", () => {
        [provinceFancy, cityFancy, barangayFancy].forEach(hidePanel);
    });

    window.addEventListener(
        "scroll",
        (ev) => {
            const panels = [provinceFancy, cityFancy, barangayFancy];
            const isInside = panels.some(
                (f) =>
                    f._panel &&
                    (f._panel.contains(ev.target) ||
                        f._panel.contains(document.activeElement))
            );
            if (isInside) return;
            panels.forEach(hidePanel);
        },
        { passive: true }
    );
    const profileForm = document.getElementById("profileForm");
    if (profileForm) {
        profileForm.addEventListener("submit", () => {
            if (!provinceID.value && provinceSelect.value) {
                provinceID.value = provinceSelect.value;
                const t = getOptionTextByValue(
                    provinceSelect,
                    provinceSelect.value
                );
                if (t) province.value = t;
            }
            if (!cityID.value && citySelect.value) {
                cityID.value = citySelect.value;
                const t = getOptionTextByValue(citySelect, citySelect.value);
                if (t) city.value = t;
            }
            if (!barangayID.value && barangaySelect.value) {
                barangayID.value = barangaySelect.value;
                const t = getOptionTextByValue(
                    barangaySelect,
                    barangaySelect.value
                );
                if (t) barangay.value = t;
            }

            const pfLabel = provinceFancy
                .querySelector(".fancy-label")
                .textContent.trim();
            if (pfLabel && !province.value) province.value = pfLabel;

            const cfLabel = cityFancy
                .querySelector(".fancy-label")
                .textContent.trim();
            if (cfLabel && !city.value) city.value = cfLabel;

            const bfLabel = barangayFancy
                .querySelector(".fancy-label")
                .textContent.trim();
            if (bfLabel && !barangay.value) barangay.value = bfLabel;
        });
    }
});
