(function () {
    const pwEl = document.getElementById("password");
    const toggleBtn = document.getElementById("togglePassword");
    const submitBtn = document.getElementById("submitBtn");
    const form = document.getElementById("loginForm");

    // toggle show/hide password
    toggleBtn.addEventListener("click", function () {
        const isHidden = pwEl.type === "password";
        pwEl.type = isHidden ? "text" : "password";
        this.textContent = isHidden ? "Hide" : "Show";
        this.setAttribute("aria-pressed", String(isHidden));
        pwEl.focus({ preventScroll: true });
    });

    // basic client validation + prevent double submit
    form.addEventListener("submit", function (e) {
        if (pwEl.value.length > 0 && pwEl.value.length < 8) {
            e.preventDefault();
            pwEl.focus();

            // put the client error UNDER the whole field, not beside the input
            const field = pwEl.closest(".field") || pwEl.parentNode;
            if (!field.querySelector(".client-error")) {
                const err = document.createElement("div");
                err.className = "error client-error";
                err.textContent = "Password must be at least 8 characters.";
                field.appendChild(err);
            }
            return false;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = "Signing in...";
    });

    // re-enable submit and remove client error if user edits password
    pwEl.addEventListener("input", function () {
        const client = form.querySelector(".client-error");
        if (client) client.remove();
        if (submitBtn.disabled) {
            submitBtn.disabled = false;
            submitBtn.textContent = "Login";
        }
    });
})();
