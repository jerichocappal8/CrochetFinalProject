document.addEventListener("DOMContentLoaded", function () {
    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";

    // modal elements
    const modal = document.getElementById("cancel-modal");
    const selectEl = document.getElementById("cancel-reason-select");
    const textWrap = document.getElementById("cancel-reason-text-wrap");
    const textEl = document.getElementById("cancel-reason-text");
    const closeBtn = document.getElementById("cancel-modal-close");
    const submitBtn = document.getElementById("cancel-modal-submit");
    const errorEl = document.getElementById("cancel-modal-error");

    if (!modal || !submitBtn) {
        return;
    }

    let activeCancelBtn = null;
    let activeCancelUrl = null;
    let activeOrderCard = null;

    function showModal() {
        modal.style.display = "flex";
        modal.setAttribute("aria-hidden", "false");

        if (selectEl) selectEl.value = "";
        if (textEl) textEl.value = "";
        if (textWrap) textWrap.style.display = "none";
        if (errorEl) {
            errorEl.style.display = "none";
            errorEl.textContent = "";
        }

        setTimeout(() => {
            if (selectEl) selectEl.focus();
        }, 50);

        document.documentElement.style.overflow = "hidden";
        document.body.style.overflow = "hidden";
    }

    function hideModal() {
        modal.style.display = "none";
        modal.setAttribute("aria-hidden", "true");

        if (selectEl) selectEl.value = "";
        if (textEl) textEl.value = "";
        if (textWrap) textWrap.style.display = "none";
        if (errorEl) {
            errorEl.style.display = "none";
            errorEl.textContent = "";
        }

        activeCancelBtn = null;
        activeCancelUrl = null;
        activeOrderCard = null;

        document.documentElement.style.overflow = "";
        document.body.style.overflow = "";
    }

    if (selectEl && textWrap && textEl) {
        selectEl.addEventListener("change", function () {
            const val = this.value;
            if (val === "Other") {
                textWrap.style.display = "block";
                setTimeout(() => textEl && textEl.focus(), 40);
            } else {
                textWrap.style.display = "none";
                if (errorEl) {
                    errorEl.style.display = "none";
                    errorEl.textContent = "";
                }
            }
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", function () {
            hideModal();
            if (activeCancelBtn) activeCancelBtn.disabled = false;
        });
    }

    document.querySelectorAll(".cancel-btn").forEach((btn) => {
        btn.addEventListener("click", function () {
            if (this.disabled) return;

            activeCancelBtn = this;
            activeCancelUrl = this.dataset.cancelUrl || null;
            activeOrderCard = this.closest(".order-card");

            showModal();
        });
    });

    submitBtn.addEventListener("click", async function () {
        if (!activeCancelUrl || !activeOrderCard) {
            if (errorEl) {
                errorEl.textContent = "Internal error. Try again.";
                errorEl.style.display = "block";
            }
            return;
        }

        const selectedIndex = selectEl ? selectEl.selectedIndex : -1;
        const selectedOption =
            selectEl && selectedIndex >= 0
                ? selectEl.options[selectedIndex]
                : null;
        const selectedValue = selectEl ? selectEl.value : "";

        // build final reason text:
        let reasonText = "";
        if (!selectedValue) {
            if (errorEl && selectEl) {
                errorEl.textContent =
                    "Please choose a reason (or select Other and type your reason).";
                errorEl.style.display = "block";
                selectEl.focus();
            }
            return;
        }

        if (selectedValue === "Other") {
            reasonText = (textEl?.value || "").trim();
            if (reasonText.length < 5) {
                if (errorEl && textEl) {
                    errorEl.textContent =
                        "Please provide a brief reason (at least 5 characters).";
                    errorEl.style.display = "block";
                    textEl.focus();
                }
                return;
            }
            if (reasonText.length > 1000) {
                if (errorEl && textEl) {
                    errorEl.textContent =
                        "Reason is too long. Please keep it under 1000 characters.";
                    errorEl.style.display = "block";
                    textEl.focus();
                }
                return;
            }
        } else {
            reasonText = selectedOption ? selectedOption.text : selectedValue;
        }

        submitBtn.disabled = true;
        if (activeCancelBtn) activeCancelBtn.disabled = true;
        if (errorEl) errorEl.style.display = "none";

        const inlineMsg = activeOrderCard.querySelector(".order-inline-msg");
        const statusEl = activeOrderCard.querySelector("[data-order-status]");
        const actionsEl = activeOrderCard.querySelector("[data-order-actions]");

        try {
            const res = await fetch(activeCancelUrl, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ reason: reasonText }),
            });

            const contentType = res.headers.get("content-type") || "";
            let data = null;
            if (contentType.includes("application/json")) {
                data = await res.json();
            }

            if (!res.ok) {
                const msg =
                    (data && (data.message || data.error)) ||
                    "Failed to cancel order. Please try again.";
                if (inlineMsg) {
                    inlineMsg.textContent = msg;
                    inlineMsg.classList.add("show");
                } else {
                    alert(msg);
                }
                submitBtn.disabled = false;
                if (activeCancelBtn) activeCancelBtn.disabled = false;
                return;
            }

            const newStatus =
                (data && (data.status || data.new_status)) || "Cancelled";
            if (statusEl) {
                statusEl.textContent =
                    data && data.status_label ? data.status_label : newStatus;
                statusEl.classList.add("cancelled");
            }

            if (actionsEl) {
                actionsEl.querySelectorAll("button, a").forEach((el) => {
                    el.setAttribute("disabled", "disabled");
                    el.classList && el.classList.add("disabled");
                    if (el.tagName.toLowerCase() === "a") {
                        el.removeAttribute("href");
                    }
                });
            }

            if (inlineMsg) {
                inlineMsg.textContent =
                    (data && data.message) || "Order cancelled";
                inlineMsg.classList.add("show");
                setTimeout(() => inlineMsg.classList.remove("show"), 5000);
            }

            hideModal();
        } catch (err) {
            console.error("Cancel request failed", err);
            if (inlineMsg) {
                inlineMsg.textContent =
                    "Could not cancel order. Try again later.";
                inlineMsg.classList.add("show");
            } else {
                alert("Could not cancel order. Try again later.");
            }
            submitBtn.disabled = false;
            if (activeCancelBtn) activeCancelBtn.disabled = false;
        }
    });
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && modal.style.display === "flex") {
            hideModal();
            if (activeCancelBtn) activeCancelBtn.disabled = false;
        }
    });
});
