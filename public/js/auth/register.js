(function () {
    const provinceSelect = document.getElementById("province_select");
    const citySelect = document.getElementById("city_select");
    const barangaySelect = document.getElementById("barangay_select");
    const provinceHidden = document.getElementById("province_hidden");
    const cityHidden = document.getElementById("city_hidden");
    const barangayHidden = document.getElementById("barangay_hidden");
    const oldProvince = provinceHidden ? provinceHidden.value : "";
    const oldCity = cityHidden ? cityHidden.value : "";
    const oldBarangay = barangayHidden ? barangayHidden.value : "";

    function setOptions(select, items, placeholder) {
        if (!select) return;
        select.innerHTML = "";
        const empty = document.createElement("option");
        empty.value = "";
        empty.textContent = placeholder;
        select.appendChild(empty);
        items.forEach((i) => {
            const o = document.createElement("option");
            o.value = i.id;
            o.textContent = i.name;
            select.appendChild(o);
        });
        select.disabled = false;
    }

    function setLoading(select, text) {
        if (!select) return;
        select.innerHTML = "";
        const o = document.createElement("option");
        o.value = "";
        o.textContent = text;
        select.appendChild(o);
        select.disabled = true;
    }

    async function fetchCities(provinceId, setSelected = null) {
        if (!citySelect || !barangaySelect) return;

        setLoading(citySelect, "Loading cities...");
        setOptions(barangaySelect, [], "Select Barangay");

        if (!provinceId) {
            setOptions(citySelect, [], "Select City / Municipality");
            if (provinceHidden) provinceHidden.value = "";
            if (cityHidden) cityHidden.value = "";
            if (barangayHidden) barangayHidden.value = "";
            return;
        }

        try {
            const res = await fetch(`/api/cities/${provinceId}`);
            if (!res.ok) throw new Error("Network error loading cities");
            const data = await res.json();
            setOptions(citySelect, data, "Select City / Municipality");
            if (setSelected) citySelect.value = setSelected;
            if (provinceHidden) provinceHidden.value = provinceId;
            if (cityHidden)
                cityHidden.value = citySelect.value || setSelected || "";
        } catch (err) {
            console.error(err);
            setOptions(citySelect, [], "Error loading cities");
        }
    }

    async function fetchBarangays(cityId, setSelected = null) {
        if (!barangaySelect) return;

        setLoading(barangaySelect, "Loading barangays...");

        if (!cityId) {
            setOptions(barangaySelect, [], "Select Barangay");
            if (cityHidden) cityHidden.value = "";
            if (barangayHidden) barangayHidden.value = "";
            return;
        }

        try {
            const res = await fetch(`/api/barangays/${cityId}`);
            if (!res.ok) throw new Error("Network error loading barangays");
            const data = await res.json();
            setOptions(barangaySelect, data, "Select Barangay");
            if (setSelected) barangaySelect.value = setSelected;
            if (cityHidden) cityHidden.value = cityId;
            if (barangayHidden)
                barangayHidden.value =
                    barangaySelect.value || setSelected || "";
        } catch (err) {
            console.error(err);
            setOptions(barangaySelect, [], "Error loading barangays");
        }
    }

    // events
    if (provinceSelect) {
        provinceSelect.addEventListener("change", function () {
            const pid = this.value;
            if (provinceHidden) provinceHidden.value = pid;
            if (cityHidden) cityHidden.value = "";
            if (barangayHidden) barangayHidden.value = "";
            fetchCities(pid);
        });
    }

    if (citySelect) {
        citySelect.addEventListener("change", function () {
            const cid = this.value;
            if (cityHidden) cityHidden.value = cid;
            if (barangayHidden) barangayHidden.value = "";
            fetchBarangays(cid);
        });
    }

    if (barangaySelect) {
        barangaySelect.addEventListener("change", function () {
            if (barangayHidden) barangayHidden.value = this.value;
        });
    }

    // pre-load old values if present (useful after server validation failure)
    if (oldProvince && provinceSelect) {
        provinceSelect.value = oldProvince;
        fetchCities(oldProvince, oldCity).then(() => {
            if (oldCity) fetchBarangays(oldCity, oldBarangay);
        });
    }

    if (provinceHidden) provinceHidden.value = oldProvince || "";
    if (cityHidden) cityHidden.value = oldCity || "";
    if (barangayHidden) barangayHidden.value = oldBarangay || "";

    // show/hide password
    const toggle = document.getElementById("togglePassword");

    if (toggle) {
        toggle.addEventListener("click", function () {
            const pwd = document.getElementById("password");
            const confirmPwd = document.getElementById("confirm_password");

            if (!pwd || !confirmPwd) return;

            const isHidden = pwd.type === "password";

            pwd.type = isHidden ? "text" : "password";
            confirmPwd.type = isHidden ? "text" : "password";

            this.textContent = isHidden ? "Hide" : "Show";
            this.setAttribute("aria-pressed", String(isHidden));
        });
    }

    // simple client-side validation & double-submit prevention
    const form = document.getElementById("registerForm");
    const submitBtn = document.getElementById("submitBtn");

    if (form) {
        form.addEventListener("submit", function (e) {
            const pw = form.querySelector('[name="password"]');
            if (pw && pw.value.length > 0 && pw.value.length < 8) {
                e.preventDefault();
                pw.focus();
                const err = document.createElement("div");
                err.className = "error";
                err.textContent = "Password must be at least 8 characters";
                if (!pw.parentNode.querySelector(".error")) {
                    pw.parentNode.appendChild(err);
                }
                return false;
            }

            // sync hidden fields (in case user didn't interact)
            if (provinceHidden && provinceSelect) {
                provinceHidden.value =
                    provinceSelect.value || provinceHidden.value;
            }
            if (cityHidden && citySelect) {
                cityHidden.value = citySelect.value || cityHidden.value;
            }
            if (barangayHidden && barangaySelect) {
                barangayHidden.value =
                    barangaySelect.value || barangayHidden.value;
            }

            // disable submit to prevent double posts
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = "Creating...";
            }
        });
    }
})();
