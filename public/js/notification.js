document.addEventListener("DOMContentLoaded", function () {
    const cfg = window.NOTIF_CONFIG || {};

    const POLL_INTERVAL = cfg.pollInterval || 8000;
    const API_URL = cfg.apiUrl || "/notifications/json";
    const baseMarkUrl = cfg.markUrl || "/notifications/mark-as-read";

    const csrf =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";

    const notifList = document.getElementById("notifications-list");
    const unreadCountEl = document.getElementById("unread-count");
    const renderedIds = new Set();

    // Seed rendered IDs from existing DOM
    document.querySelectorAll("[data-notif-id]").forEach((el) => {
        if (el.dataset.notifId) renderedIds.add(String(el.dataset.notifId));
    });

    function setUnreadCount(n) {
        if (unreadCountEl) unreadCountEl.textContent = String(Math.max(0, n));
    }

    function getUnreadCount() {
        const v = parseInt(unreadCountEl?.textContent || "0", 10);
        return isNaN(v) ? 0 : v;
    }

    function postMark(id) {
        const url = id
            ? baseMarkUrl.replace(/\/$/, "") + "/" + encodeURIComponent(id)
            : baseMarkUrl;

        return fetch(url, {
            method: "POST",
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrf,
                Accept: "application/json",
            },
            body: JSON.stringify({}),
        });
    }

    function markCardReadUI(card) {
        if (!card) return;

        card.classList.remove("notif-unread");
        card.classList.add("notif-read");
        card.setAttribute("data-notif-unread", "0");

        const btn = card.querySelector(".mark-read-btn");
        if (btn) btn.remove();

        const actions = card.querySelector(".notif-actions");
        if (actions) {
            const label = document.createElement("span");
            label.className = "notif-read-label";
            label.textContent = "Read";
            actions.appendChild(label);
        }

        let n = getUnreadCount();
        if (n > 0) setUnreadCount(n - 1);
    }

    function wireCardEvents(card) {
        const id = card.dataset.notifId;
        const markBtn = card.querySelector(".mark-read-btn");

        if (markBtn) {
            markBtn.addEventListener("click", async function (e) {
                e.stopPropagation();
                try {
                    const r = await postMark(id);
                    if (r.ok) markCardReadUI(card);
                } catch (err) {
                    console.error(err);
                    alert("Failed to mark notification as read");
                }
            });
        }

        const orderLink = card.querySelector(".notif-order-link");
        if (orderLink) {
            orderLink.addEventListener("click", async function (e) {
                e.preventDefault();
                e.stopPropagation();
                const href = this.getAttribute("href");

                if (card.dataset.notifUnread === "1") {
                    try {
                        const p = postMark(id);
                        const timeout = new Promise((res) =>
                            setTimeout(res, 600)
                        );
                        await Promise.race([p, timeout]);
                        markCardReadUI(card);
                    } catch (err) {
                        console.error(err);
                    }
                }

                if (href) window.location.href = href;
            });
        }

        card.addEventListener("click", async function () {
            if (card.dataset.notifUnread === "1") {
                try {
                    const r = await postMark(id);
                    if (r.ok) markCardReadUI(card);
                } catch (err) {
                    console.error(err);
                    alert("Failed to mark notification as read");
                }
            }
        });
    }

    function buildCard(n) {
        const id = n.id;
        const data = n.data || {};
        const created = n.created_at || "";
        const orderId = data.order_id ?? null;
        const fullMessage =
            data.message ?? data.body ?? "You have a notification";
        const isAdmin = String(n.type || "").includes("AdminSentMessage");

        const excerpt = isAdmin
            ? fullMessage.length > 25
                ? fullMessage.slice(0, 25) + "…"
                : fullMessage
            : data.body
            ? String(data.body).length > 80
                ? String(data.body).slice(0, 77) + "..."
                : String(data.body)
            : "";

        const isUnread = !n.read_at;

        const wrapper = document.createElement("div");
        wrapper.id = "notif-" + id;
        wrapper.className =
            "notif-card " + (isUnread ? "notif-unread" : "notif-read");
        wrapper.setAttribute("data-notif-id", id);
        wrapper.setAttribute("data-notif-unread", isUnread ? "1" : "0");
        wrapper.setAttribute("data-notif-type", n.type || "");

        const marker = document.createElement("div");
        marker.className = "notif-marker";
        wrapper.appendChild(marker);

        const body = document.createElement("div");
        body.className = "notif-body";

        const title = document.createElement("div");
        title.className = "notif-title";

        if (isUnread) {
            const chip = document.createElement("span");
            chip.className = "notif-new-chip";
            chip.textContent = "New";
            title.appendChild(chip);
        }

        title.appendChild(document.createTextNode(fullMessage));
        body.appendChild(title);

        if (excerpt) {
            const ex = document.createElement("div");
            ex.className = "notif-excerpt";
            ex.textContent = excerpt;
            body.appendChild(ex);
        }

        const meta = document.createElement("div");
        meta.className = "notif-meta";

        if (orderId) {
            const a = document.createElement("a");
            a.className = "notif-order-link";

            // ✅ Use backend-provided URL if available, fallback to /orders/{id}/chat
            const orderUrl =
                data._order_url || (orderId ? `/orders/${orderId}/chat` : "#");

            a.href = orderUrl;
            a.setAttribute("data-order-url", orderUrl);
            a.textContent = "Order #" + orderId;
            meta.appendChild(a);

            const dot = document.createElement("span");
            dot.className = "notif-dot-separator";
            dot.textContent = "·";
            meta.appendChild(dot);
        }

        const time = document.createElement("span");
        time.title = created;
        time.textContent = created ? new Date(created).toLocaleString() : "";
        meta.appendChild(time);

        body.appendChild(meta);
        wrapper.appendChild(body);

        const actions = document.createElement("div");
        actions.className = "notif-actions";

        if (isUnread) {
            const btn = document.createElement("button");
            btn.className = "btn btn-ghost mark-read-btn";
            btn.type = "button";
            btn.dataset.id = id;
            btn.textContent = "Mark as read";
            actions.appendChild(btn);
        } else {
            const s = document.createElement("span");
            s.className = "notif-read-label";
            s.textContent = "Read";
            actions.appendChild(s);
        }

        wrapper.appendChild(actions);

        wireCardEvents(wrapper);
        return wrapper;
    }

    async function pollOnce() {
        try {
            const res = await fetch(API_URL, {
                credentials: "same-origin",
                headers: { Accept: "application/json" },
            });
            if (!res.ok) return;

            const data = await res.json();
            const unread = Array.isArray(data.unread) ? data.unread : [];

            for (let i = 0; i < unread.length; i++) {
                const n = unread[i];
                const id = String(n.id);
                if (renderedIds.has(id)) continue;

                const card = buildCard(n);

                if (notifList && notifList.children.length) {
                    notifList.insertBefore(card, notifList.firstChild);
                } else if (notifList) {
                    notifList.appendChild(card);
                }

                card.style.transition = "background-color .6s ease";
                card.style.backgroundColor = "#e0f9ec";
                setTimeout(() => {
                    card.style.backgroundColor = "";
                }, 900);

                renderedIds.add(id);
            }

            setUnreadCount(unread.length);

            if (renderedIds.size === 0) {
                document.querySelectorAll("[data-notif-id]").forEach((el) => {
                    if (el.dataset.notifId)
                        renderedIds.add(String(el.dataset.notifId));
                });
            }
        } catch (err) {
            console.error("poll error", err);
        }
    }

    let pollTimer = null;

    async function startPolling() {
        await pollOnce();
        if (pollTimer) clearInterval(pollTimer);
        pollTimer = setInterval(() => {
            if (document.hidden) return;
            pollOnce();
        }, POLL_INTERVAL);
    }

    function stopPolling() {
        if (pollTimer) {
            clearInterval(pollTimer);
            pollTimer = null;
        }
    }

    document.addEventListener("visibilitychange", function () {
        if (document.hidden) stopPolling();
        else startPolling();
    });

    document
        .querySelectorAll(".notif-card")
        .forEach((card) => wireCardEvents(card));

    startPolling();
});
