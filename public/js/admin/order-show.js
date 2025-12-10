(function () {
    "use strict";

    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("hamburger");
    const backdrop = document.getElementById("offcanvas-backdrop");
    const thread = document.getElementById("thread");
    let resizeTimer = null;

    function openSidebar() {
        sidebar.classList.add("open");
        backdrop.classList.add("open");
        hamburger?.setAttribute("aria-expanded", "true");
        document.documentElement.style.overflow = "hidden";
        document.body.style.overflow = "hidden";
    }
    function closeSidebar() {
        sidebar.classList.remove("open");
        backdrop.classList.remove("open");
        hamburger?.setAttribute("aria-expanded", "false");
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

    // Copy GCash reference
    const copyBtn = document.getElementById("copyGcash");
    if (copyBtn) {
        copyBtn.addEventListener("click", function () {
            const val =
                document.getElementById("gcashValue")?.textContent || "";
            if (!val) return;

            (navigator.clipboard?.writeText(val) || Promise.reject())
                .then(() => {
                    const old = copyBtn.textContent;
                    copyBtn.textContent = "Copied";
                    setTimeout(() => (copyBtn.textContent = old), 1400);
                })
                .catch(() => {
                    const ta = document.createElement("textarea");
                    ta.value = val;
                    document.body.appendChild(ta);
                    ta.select();
                    try {
                        document.execCommand("copy");
                        copyBtn.textContent = "Copied";
                    } catch (e) {
                        alert("Copy failed");
                    }
                    ta.remove();
                    setTimeout(() => {
                        copyBtn.textContent = "Copy";
                    }, 1400);
                });
        });
    }

    // Chat composer
    const form = document.getElementById("composer-form");
    const bodyInput = document.getElementById("composer-input");
    const attachBtn = document.getElementById("composer-attach-btn");
    const attachInput = document.getElementById("composer-attachment");
    const previewBox = document.getElementById("composer-preview");
    const previewName = document.getElementById("composer-preview-name");
    const previewRem = document.getElementById("composer-preview-remove");

    if (attachBtn && attachInput) {
        attachBtn.addEventListener("click", (e) => {
            e.preventDefault();
            attachInput.click();
        });
        attachInput.addEventListener("change", function () {
            const file = attachInput.files[0];
            if (file) {
                previewName.textContent = file.name;
                previewBox.style.display = "flex";
            } else {
                previewName.textContent = "";
                previewBox.style.display = "none";
            }
        });
    }
    if (previewRem) {
        previewRem.addEventListener("click", function () {
            if (attachInput) attachInput.value = "";
            previewName.textContent = "";
            previewBox.style.display = "none";
        });
    }

    function renderMessage(m) {
        const wrapper = document.createElement("div");
        wrapper.className = "msg " + (m.from_admin ? "me" : "them");

        const bubble = document.createElement("div");
        bubble.className = "bubble";

        if (m.body) {
            const p = document.createElement("p");
            p.textContent = m.body;
            bubble.appendChild(p);
        }

        if (Array.isArray(m.images)) {
            m.images.forEach((url) => {
                if (!url) return;
                const att = document.createElement("div");
                att.className = "chat-attachment";
                const img = document.createElement("img");
                img.src = url;
                img.alt = "Attachment";
                img.className = "chat-image";
                img.style.maxWidth = "200px";
                img.style.maxHeight = "200px";
                img.style.borderRadius = "8px";
                img.style.cursor = "pointer";
                att.appendChild(img);
                bubble.appendChild(att);
            });
        }

        const time = document.createElement("time");
        if (m.created_at) {
            const d = new Date(m.created_at);
            time.textContent = d.toLocaleString();
            time.setAttribute("datetime", d.toISOString());
        }
        bubble.appendChild(time);

        wrapper.appendChild(bubble);
        return wrapper;
    }

    function appendMessageEl(el) {
        if (!thread) return;
        thread.appendChild(el);
        thread.scrollTop = thread.scrollHeight;
    }

    async function postMessage(fd, url) {
        const csrf =
            document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content") || "";
        try {
            const res = await fetch(url, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrf,
                    Accept: "application/json",
                },
                body: fd,
            });
            if (!res.ok) {
                console.error("Send failed", await res.text());
                return null;
            }
            return await res.json();
        } catch (e) {
            console.error(e);
            return null;
        }
    }

    const fetchUrl = thread?.dataset.fetchUrl;
    const postUrl = thread?.dataset.postUrl;

    if (form && postUrl) {
        form.addEventListener("submit", async function (e) {
            e.preventDefault();
            const val = (bodyInput.value || "").trim();
            const file = attachInput?.files?.[0];
            if (!val && !file) return;
            const fd = new FormData(form);
            const msg = await postMessage(fd, postUrl);
            if (msg) {
                appendMessageEl(renderMessage(msg));
                bodyInput.value = "";
                if (attachInput) attachInput.value = "";
                previewBox.style.display = "none";
            } else if (fetchUrl) {
                loadMessages();
            }
        });
    }

    async function loadMessages() {
        if (!fetchUrl) return;
        try {
            const res = await fetch(fetchUrl + "?_=" + Date.now(), {
                headers: { Accept: "application/json" },
            });
            if (!res.ok) return;
            const data = await res.json();
            if (!Array.isArray(data)) return;
            thread.innerHTML = "";
            data.forEach((m) => thread.appendChild(renderMessage(m)));
            thread.scrollTop = thread.scrollHeight;
        } catch (e) {
            console.error("Failed to load messages", e);
        }
    }

    if (fetchUrl) {
        loadMessages();
        setInterval(loadMessages, 3000);
    }

    // Lightbox
    const lightbox = document.getElementById("image-lightbox");
    const lightboxImg = document.getElementById("lightbox-img");

    document.addEventListener("click", (e) => {
        const t = e.target;
        if (
            t &&
            (t.classList.contains("chat-image") || t.closest(".chat-image"))
        ) {
            const img = t.tagName === "IMG" ? t : t.closest("img");
            if (!img) return;
            lightboxImg.src = img.src;
            lightbox.classList.add("show");
            lightbox.setAttribute("aria-hidden", "false");
        } else if (
            t &&
            (t.id === "image-lightbox" ||
                t === lightboxImg ||
                t.classList.contains("lightbox-close"))
        ) {
            lightbox.classList.remove("show");
            lightbox.setAttribute("aria-hidden", "true");
            lightboxImg.src = "";
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            if (lightbox) {
                lightbox.classList.remove("show");
                lightbox.setAttribute("aria-hidden", "true");
                lightboxImg.src = "";
            }
            if (sidebar && sidebar.classList.contains("open")) closeSidebar();
        }
    });

    // Resize behavior
    window.addEventListener("resize", function () {
        if (window.innerWidth > 680 && sidebar.classList.contains("open"))
            closeSidebar();
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {}, 160);
    });

    // Images
    document.querySelectorAll("img").forEach((img) => {
        img.setAttribute("decoding", "async");
        img.style.maxWidth = "100%";
    });

    // Accessibility
    document.body.addEventListener("keydown", function (e) {
        if (e.key === "Tab")
            document.documentElement.classList.add("keyboard-nav");
    });

    if (thread)
        setTimeout(() => {
            thread.scrollTop = thread.scrollHeight;
        }, 40);

    // Lock status + chat when completed/cancelled
    (function () {
        const badge = document.getElementById("adminStatusBadge");
        const statusForm = document.querySelector(".status-form");
        const statusSelect = document.getElementById("status");
        const composerForm = document.getElementById("composer-form");
        const composerInput = document.getElementById("composer-input");
        const composerAttachBtn = document.getElementById(
            "composer-attach-btn"
        );
        const composerAttachInput = document.getElementById(
            "composer-attachment"
        );
        const composerSendBtn = composerForm
            ? composerForm.querySelector('button[type="submit"]')
            : null;

        function normalize(s) {
            return (s || "").toString().trim().toLowerCase();
        }

        let statusText = normalize(badge?.textContent);
        if (!statusText) {
            const wrapper = document.getElementById("adminOrderStatusWrap");
            if (wrapper && wrapper.dataset && wrapper.dataset.status)
                statusText = normalize(wrapper.dataset.status);
        }

        const lockedStates = ["completed", "cancelled", "canceled"];
        const isLocked = lockedStates.some(
            (st) => statusText.indexOf(st) !== -1
        );

        if (!isLocked) return;

        if (statusSelect) {
            statusSelect.disabled = true;
            statusSelect.setAttribute("aria-disabled", "true");
        }
        if (statusForm) {
            Array.from(
                statusForm.querySelectorAll('button, input[type="submit"]')
            ).forEach((btn) => {
                btn.disabled = true;
                btn.setAttribute("aria-disabled", "true");
            });
            statusForm.addEventListener("submit", function (e) {
                e.preventDefault();
            });

            if (!document.getElementById("status-locked-note")) {
                const note = document.createElement("div");
                note.id = "status-locked-note";
                note.style.marginLeft = "6px";
                note.style.color = "var(--muted)";
                note.style.fontSize = "13px";
                note.textContent =
                    "This order is final — status updates are disabled.";
                statusForm.parentNode.insertBefore(
                    note,
                    statusForm.nextSibling
                );
            }
        }

        if (composerForm) {
            if (composerInput) {
                composerInput.disabled = true;
                composerInput.setAttribute("aria-disabled", "true");
                composerInput.placeholder =
                    "Messaging disabled for completed/cancelled orders";
            }
            if (composerAttachBtn) {
                composerAttachBtn.disabled = true;
                composerAttachBtn.setAttribute("aria-disabled", "true");
                composerAttachBtn.style.opacity = "0.6";
                composerAttachBtn.style.cursor = "not-allowed";
            }
            if (composerAttachInput) {
                composerAttachInput.disabled = true;
            }
            if (composerSendBtn) {
                composerSendBtn.disabled = true;
                composerSendBtn.setAttribute("aria-disabled", "true");
                try {
                    composerSendBtn.textContent = "Locked";
                } catch (e) {}
            }

            composerForm.addEventListener("submit", function (e) {
                e.preventDefault();
            });

            if (!document.getElementById("composer-locked-note")) {
                const p = document.createElement("div");
                p.id = "composer-locked-note";
                p.style.marginTop = "8px";
                p.style.fontSize = "13px";
                p.style.color = "var(--muted)";
                p.textContent =
                    "Messaging disabled for completed/cancelled orders.";
                composerForm.parentNode.insertBefore(
                    p,
                    composerForm.nextSibling
                );
            }
        }
    })();
})();
