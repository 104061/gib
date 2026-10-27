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
            const json = await res.json();
            if (res.status === 401) window.location.href = "../../index.php";
            return json;
        } catch {
            return { ok: false, message: "Network error, try again." };
        }
    }

    /* ---------- Theme ---------- */
    const systemDark = window.matchMedia("(prefers-color-scheme: dark)");
    function applyTheme(value) {
        const dark = value === "Dark" || (value === "Default" && systemDark.matches);
        document.documentElement.classList.toggle("dark", dark);
        document.documentElement.dataset.theme = dark ? "dark" : "light";
        localStorage.setItem("theme", value);
    }
    systemDark.addEventListener("change", () => {
        if ($("dark-mode").value === "Default") applyTheme("Default");
    });
    applyTheme(localStorage.getItem("theme") || "Default");
    $("dark-mode").addEventListener("change", (e) => applyTheme(e.target.value));

    /* ---------- Tabs ---------- */
    const tabs = [...document.querySelectorAll('[role="tab"]')];
    function selectTab(tab) {
        tabs.forEach((t) => {
            const active = t === tab;
            t.setAttribute("aria-selected", active);
            t.tabIndex = active ? 0 : -1;
            t.classList.toggle("ring-2", active);
            t.classList.toggle("ring-purple-300", active);
            $(t.getAttribute("aria-controls")).hidden = !active;
        });
        tab.focus();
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
    selectTab(tabs[0]);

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
            if (res.status === 401) return (window.location.href = "../../index.php");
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
            applyTheme(data.theme);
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
            window.location.href = res.data.redirect;
        } else notify(res.message, true);
    });
});
