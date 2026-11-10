document.addEventListener("DOMContentLoaded", () => {
    const API = "Settings_verwerk.php";
    let csrf = "";

    const $ = (id) => document.getElementById(id);

    /* ---------- Feedback toast ---------- */
    let toastTimer;
    function notify(message, isError = false) {
        const box = $("feedback");
        $("feedback-message").textContent = message;
        box.classList.toggle("border-red-300", isError);
        box.classList.toggle("border-purple-200", !isError);
        box.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => (box.hidden = true), 3500);
    }

    /* ---------- API helper ---------- */
    async function post(action, formData) {
        formData.append("action", action);
        formData.append("csrf", csrf);
        try {
            const res = await fetch(API, { method: "POST", body: formData, credentials: "same-origin" });
            if (res.status === 401) {
                window.location.href = "../signInPage/signInPage.php";
                return { ok: false, message: "" };
            }
            return await res.json();
        } catch {
            return { ok: false, message: "Network error, try again." };
        }
    }

    /* ---------- Theme (applies on all pages via localStorage) ---------- */
    function setTheme(value) {
        localStorage.setItem("theme", value);
        window.applyTheme();
    }

    $("dark-mode").value = localStorage.getItem("theme") || "system";
    $("dark-mode").addEventListener("change", (e) => setTheme(e.target.value));

    /* ---------- Hardcore rainbow (same switch as the old rainbow setting) ---------- */
    const rainbowToggle = $("hardcore-rainbow");
    if (rainbowToggle) {
        const rainbowOn = typeof window.isHardcoreRainbowEnabled === "function"
            ? window.isHardcoreRainbowEnabled()
            : localStorage.getItem("rainbow") === "1";
        rainbowToggle.checked = rainbowOn;
        rainbowToggle.addEventListener("change", (e) => {
            if (typeof window.setHardcoreRainbow === "function") {
                window.setHardcoreRainbow(e.target.checked);
            }
        });
    }

    /* ---------- Tabs ---------- */
    const tabs = [...document.querySelectorAll('[role="tab"]')];
    function selectTab(tab, focus = true) {
        tabs.forEach((t) => {
            const active = t === tab;
            t.setAttribute("aria-selected", active);
            t.tabIndex = active ? 0 : -1;
            t.classList.toggle("ring-2", active);
            t.classList.toggle("ring-purple-300", active);
            $(t.getAttribute("aria-controls")).hidden = !active;
        });
        if (focus) tab.focus();
    }
    tabs.forEach((tab, i) => {
        tab.addEventListener("click", () => selectTab(tab));
        tab.addEventListener("keydown", (e) => {
            const keys = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
            if (keys[e.key]) {
                e.preventDefault();
                selectTab(tabs[(i + keys[e.key] + tabs.length) % tabs.length]);
            } else if (e.key === "Home") selectTab(tabs[0]);
            else if (e.key === "End") selectTab(tabs[tabs.length - 1]);
        });
    });
    selectTab(tabs[0], false);

    /* ---------- Avatar ---------- */
    const avatarBtn = $("avatar-button");
    function showAvatar(src) {
        if (!src) return;
        avatarBtn.style.backgroundImage = `url("${src}")`;
        avatarBtn.style.backgroundSize = "cover";
        avatarBtn.style.backgroundPosition = "center";
        avatarBtn.classList.remove("avatar-placeholder");
    }
    avatarBtn.addEventListener("click", () => $("fileToUpload").click());
    $("fileToUpload").addEventListener("change", async (e) => {
        const file = e.target.files[0];
        if (!file) return;
        if (file.size > 2 * 1024 * 1024) return notify("Image must be smaller than 2 MB.", true);

        const fd = new FormData();
        fd.append("fileToUpload", file);
        const res = await post("avatar", fd);
        notify(res.message, !res.ok);
        if (res.ok) showAvatar(res.data.avatar);
        e.target.value = "";
    });

    /* ---------- Load saved settings ---------- */
    async function load() {
        try {
            const res = await fetch(`${API}?action=load`, { credentials: "same-origin" });
            if (res.status === 401) return (window.location.href = "../signInPage/signInPage.php");
            const { ok, data, message } = await res.json();
            if (!ok) return notify(message, true);

            csrf = data.csrf;
            $("display-name").value = data.display_name ?? "";
            $("timezone").value = data.timezone ?? "";
            $("weight").value = data.weight ?? "";
            $("calorie-goal").value = data.calorie_goal ?? "";
            $("workout-goal").value = data.workout_goal ?? "";
            $("dark-mode").value = data.theme;
            $("animations").checked = data.animations;

            if (rainbowToggle) {
                const savedRainbow = !!data.rainbow;
                rainbowToggle.checked = savedRainbow;
                rainbowToggle.defaultChecked = savedRainbow;
                if (typeof window.setHardcoreRainbow === "function" &&
                    typeof window.isHardcoreRainbowEnabled === "function" &&
                    window.isHardcoreRainbowEnabled() !== savedRainbow) {
                    window.setHardcoreRainbow(savedRainbow);
                }
            }

            setTheme(data.theme);
            showAvatar(data.avatar);

            document.dispatchEvent(new Event("settings:loaded"));
        } catch {
            notify("Could not load your settings.", true);
        }
    }
    load();

    /* ---------- Forms ---------- */
    function bindForm(formId, action, after) {
        const form = $(formId);
        form.addEventListener("submit", async (e) => {
            e.preventDefault();
            if (!form.reportValidity()) return;
            const btn = form.querySelector('[type="submit"]');
            btn.disabled = true;
            const res = await post(action, new FormData(form));
            btn.disabled = false;
            notify(res.message, !res.ok);
            if (res.ok && after) after(form);
        });
    }

    bindForm("account-form", "account");
    bindForm("preferences-form", "preferences");
    bindForm("profile-form", "password", (form) => form.reset());

    // Live password match check
    const pw = $("password"), pw2 = $("confirm-password");
    const checkMatch = () =>
        pw2.setCustomValidity(pw2.value && pw.value !== pw2.value ? "Passwords do not match." : "");
    pw.addEventListener("input", checkMatch);
    pw2.addEventListener("input", checkMatch);

    /* ---------- Logout ---------- */
    $("logout-button").addEventListener("click", async () => {
        const res = await post("logout", new FormData());
        if (res.ok) {
            localStorage.removeItem("theme");
            localStorage.removeItem("rainbow");
            window.location.href = res.data.redirect;
        } else notify(res.message, true);
    });
});
