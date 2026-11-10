(function () {
    const html = document.documentElement;
    const media = window.matchMedia("(prefers-color-scheme: dark)");
    const loggedIn = html.dataset.loggedIn === "1";

    function applyTheme() {
        if (!loggedIn) {
            localStorage.removeItem("theme");
            localStorage.removeItem("rainbow");
        }

        const theme = loggedIn ? localStorage.getItem("theme") || "system" : "system";
        const dark = theme === "dark" || (theme === "system" && media.matches);

        html.classList.toggle("dark", dark);
        html.dataset.theme = dark ? "dark" : "light";
        html.classList.toggle("rainbow", loggedIn && localStorage.getItem("rainbow") === "1");
    }

    window.applyTheme = applyTheme;
    media.addEventListener("change", applyTheme);
    applyTheme();
})();
