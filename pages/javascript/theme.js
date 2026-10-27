(function () {
    const html = document.documentElement;
    const media = window.matchMedia("(prefers-color-scheme: dark)");

    function applyTheme() {
        const theme = localStorage.getItem("theme") || "system";
        const dark = theme === "dark" || (theme === "system" && media.matches);

        html.classList.toggle("dark", dark);
        html.dataset.theme = dark ? "dark" : "light";
        html.classList.toggle("rainbow", localStorage.getItem("rainbow") === "1");
    }

    window.applyTheme = applyTheme;
    media.addEventListener("change", applyTheme);
    applyTheme();
})();
