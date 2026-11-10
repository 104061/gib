/* ==========================================================================
   GIB-FIT · animated rainbow theme engine
   --------------------------------------------------------------------------
   The CSS does the painting. This file only tags elements so every surface
   gets its own tone (dark / light), gradient angle, palette, speed and
   direction. It also wraps <img> elements so they can receive a real
   rainbow overlay and frame, because replaced elements cannot have
   ::before / ::after pseudo elements.
   ========================================================================== */

(function () {
    "use strict";

    const html = document.documentElement;
    const colourScheme = window.matchMedia("(prefers-color-scheme: dark)");
    const RAINBOW_KEY = "rainbow";

    function hardcoreRainbowEnabled() {
        try {
            return localStorage.getItem(RAINBOW_KEY) === "1";
        } catch (error) {
            return false;
        }
    }

    function setRainbowStylesheet(enabled) {
        const link = document.getElementById("rainbow-theme");
        if (link) {
            link.media = enabled ? "all" : "not all";
        }
    }

    /* Keep the site's existing light/dark switch working. The rainbow theme
       is applied separately by the "Hardcore rainbow" toggle. */
    function applyTheme() {
        const theme = localStorage.getItem("theme") || "system";
        const dark = theme === "dark" || (theme === "system" && colourScheme.matches);
        const rainbow = hardcoreRainbowEnabled();

        html.classList.toggle("dark", dark);
        html.dataset.theme = dark ? "dark" : "light";
        html.classList.toggle("rainbow", rainbow);
        setRainbowStylesheet(rainbow);
    }

    window.applyTheme = applyTheme;
    window.isHardcoreRainbowEnabled = hardcoreRainbowEnabled;
    colourScheme.addEventListener("change", applyTheme);
    applyTheme();

    /* ---------------------------------------------------------------------
       Variation tables
       --------------------------------------------------------------------- */

    const PALETTES = ["a", "b", "c"];
    const ANGLES = [112, 68, 154, 24, 203, 298, 136, 250, 82, 174, 41, 332];
    const SURFACE_PAN = [
        "rb-surface-x",
        "rb-surface-x-rev",
        "rb-surface-y",
        "rb-surface-d1",
        "rb-surface-d2"
    ];
    const TEXT_PAN = ["rb-text-x", "rb-text-x-rev", "rb-text-d1", "rb-text-d2"];
    const IMAGE_PAN = ["rb-img-x", "rb-img-x-rev", "rb-img-y"];
    const PHOTO_PAN = ["rb-photo-x", "rb-photo-y", "rb-photo-d1", "rb-photo-d2"];

    const SKIP_TAGS = new Set([
        "HTML", "BODY", "IMG", "SVG", "PATH", "VIDEO", "IFRAME", "CANVAS",
        "INPUT", "TEXTAREA", "SELECT", "OPTION", "OPTGROUP", "BUTTON",
        "BR", "HR", "SCRIPT", "STYLE", "LINK", "META", "TEMPLATE"
    ]);

    const BLOCK_TEXT = [
        "h1", "h2", "h3", "h4", "h5", "h6", "p", "blockquote", "figcaption",
        "dt", "dd", "label", "legend", "td", "th", "summary"
    ].join(",");

    const INLINE_TEXT = "a,span,strong,em,small,time,cite,q,b,i,u,mark";

    let surfaceIndex = 0;
    let sectionIndex = 0;
    let textIndex = 0;
    let photoIndex = 0;
    let imageIndex = 0;

    /* ---------------------------------------------------------------------
       Helpers
       --------------------------------------------------------------------- */

    function isInsideHidden(el) {
        return !!el.closest('[aria-hidden="true"], .sr-only');
    }

    function hasVisibleBackground(style) {
        const colour = style.backgroundColor;
        const image = style.backgroundImage;

        return (colour && colour !== "transparent" && colour !== "rgba(0, 0, 0, 0)") ||
            (image && image !== "none");
    }

    function hasPhotoBackground(image) {
        return /url\(/i.test(image || "");
    }

    function nearestTone(el) {
        let node = el;

        while (node && node !== document.documentElement) {
            if (node.dataset && node.dataset.rbTone) {
                return node.dataset.rbTone;
            }
            node = node.parentElement;
        }

        return "dark";
    }

    function nearestSurface(el) {
        let node = el.parentElement;

        while (node && node !== document.documentElement) {
            if (node.classList && (node.classList.contains("rb-surface") || node.classList.contains("rb-photo"))) {
                return node;
            }
            node = node.parentElement;
        }

        return null;
    }

    function nextAngle(offset) {
        return ANGLES[(surfaceIndex + offset) % ANGLES.length];
    }

    /* ---------------------------------------------------------------------
       Surfaces
       --------------------------------------------------------------------- */

    function enhanceSurfaces(root) {
        const candidates = root.querySelectorAll(
            "section, main, article, aside, header, footer, figure, form, fieldset, table, " +
            ".card, .modal-box, .alert, .dropdown-content, .menu, " +
            "[class*='bg-'], [style*='background'], div"
        );

        candidates.forEach((el) => {
            if (SKIP_TAGS.has(el.tagName)) return;
            if (el.classList.contains("rb-surface") || el.classList.contains("rb-photo")) return;
            if (el.classList.contains("rb-cta")) return;
            if (el.closest(".rb-img")) return;
            if (el.closest(".rb-text")) return;
            if (isInsideHidden(el)) return;
            if (el.closest("button, .btn, [role='button'], a.rb-cta")) return;
            if (el.closest("#navigation-highlight, #primary-navigation-links, #navbar-user")) return;
            if (el.classList.contains("hero-overlay")) return;

            /* Navigation and footer have dedicated CSS. They only need a tone
               so their text and controls know which ink to use. */
            if (el.matches("nav, footer")) {
                el.dataset.rbTone = "dark";
                return;
            }

            const style = getComputedStyle(el);
            if (style.visibility === "hidden" || parseFloat(style.opacity) === 0) return;
            if (style.display === "none" && !el.closest(".hidden, [hidden]")) return;

            const rect = el.getBoundingClientRect();
            if ((rect.width < 10 || rect.height < 10) && !el.closest(".hidden, [hidden]")) return;

            const photo = hasPhotoBackground(style.backgroundImage);
            const hasBackground = hasVisibleBackground(style);
            const structural = el.matches("section, main, header, footer, article, aside");

            /* A transparent 30px <header> is just a logo bar, not a panel. */
            if (el.tagName === "HEADER" && !hasBackground && rect.height < 80) return;

            if (!photo && !hasBackground && !structural) return;
            if (photo && rect.width < 60 && rect.height < 60) return;

            /* Links with a real background behave like buttons. */
            if (el.tagName === "A" && hasBackground) {
                el.classList.add("rb-cta");
                el.dataset.rbTone = nearestTone(el);
                return;
            }

            if (photo) {
                const urls = style.backgroundImage.match(/url\((?:[^)(]|\([^)(]*\))*\)/gi);
                if (!urls) return;

                el.style.setProperty("--rb-photo", urls.join(", "));
                el.style.setProperty("--rb-angle", `${ANGLES[photoIndex % ANGLES.length]}deg`);
                el.style.setProperty("--rb-speed", `${20 + (photoIndex * 5) % 18}s`);
                el.style.setProperty("--rb-photo-anim", PHOTO_PAN[photoIndex % PHOTO_PAN.length]);
                el.dataset.rbTone = "dark";
                el.classList.add("rb-photo");
                photoIndex += 1;
                return;
            }

            let tone;

            if (el.matches("section")) {
                tone = sectionIndex % 2 === 0 ? "dark" : "light";
                sectionIndex += 1;
            } else if (el.matches("main") && !nearestSurface(el)) {
                tone = "dark";
            } else {
                const parent = nearestSurface(el);
                tone = parent && parent.dataset.rbTone === "dark" ? "light" : "dark";
            }

            el.dataset.rbTone = tone;
            el.dataset.rbPalette = PALETTES[surfaceIndex % PALETTES.length];
            el.style.setProperty("--rb-angle", `${nextAngle(surfaceIndex % 5)}deg`);
            el.style.setProperty("--rb-speed", `${16 + (surfaceIndex * 7) % 23}s`);
            el.style.setProperty("--rb-delay", `-${((surfaceIndex * 3.7) % 21).toFixed(2)}s`);
            el.style.setProperty("--rb-pan", SURFACE_PAN[surfaceIndex % SURFACE_PAN.length]);
            el.classList.add("rb-surface");
            surfaceIndex += 1;
        });
    }

    /* ---------------------------------------------------------------------
       Text
       --------------------------------------------------------------------- */

    function canPaintText(el) {
        if (!el || el.classList.contains("rb-text")) return false;
        if (el.classList.contains("rb-surface") || el.classList.contains("rb-photo")) return false;
        if (el.classList.contains("rb-cta") || el.classList.contains("rb-img")) return false;
        if (isInsideHidden(el)) return false;
        if (el.closest(".rb-text")) return false;
        if (el.closest("button, .btn, [role='button'], .rb-cta, input, select, textarea, option")) return false;
        if (!el.textContent || !el.textContent.trim()) return false;

        return true;
    }

    function paintText(el) {
        /* Hidden panels (mobile menu, tabs) are still tagged so they are
           already rainbow the moment they are revealed. */
        const isHeading = /^H[1-6]$/.test(el.tagName);
        const isSmall = el.matches("small, time, cite, q, dt, dd, legend, summary, label, th");
        const size = isHeading ? 240 : isSmall ? 180 : 200;

        el.dataset.rbTone = nearestTone(el);
        el.style.setProperty("--rb-text-angle", `${ANGLES[(textIndex * 3) % ANGLES.length]}deg`);
        el.style.setProperty("--rb-text-speed", `${14 + (textIndex * 5) % 19}s`);
        el.style.setProperty("--rb-text-delay", `-${((textIndex * 2.3) % 17).toFixed(2)}s`);
        el.style.setProperty("--rb-text-size", `${size}%`);
        el.style.setProperty("--rb-text-anim", TEXT_PAN[textIndex % TEXT_PAN.length]);
        el.classList.add("rb-text");
        textIndex += 1;
    }

    function enhanceText(root) {
        /* Block-level text: one gradient covers the whole paragraph/heading. */
        root.querySelectorAll(BLOCK_TEXT).forEach((el) => {
            if (canPaintText(el)) paintText(el);
        });

        /* Inline and leaf text that is not already covered by a block. */
        root.querySelectorAll(INLINE_TEXT + ",li,div").forEach((el) => {
            if (!canPaintText(el)) return;
            if (el.matches("div, li") && el.children.length > 0) return;
            if (!el.matches("div, li") && el.children.length > 0 && el.querySelector(INLINE_TEXT)) return;
            if (el.matches("li") && el.querySelector("ul, ol, a, p, div")) return;
            paintText(el);
        });
    }

    /* ---------------------------------------------------------------------
       Inputs: use the tone of the card they sit on.
       --------------------------------------------------------------------- */

    function enhanceInputs(root) {
        root.querySelectorAll("input, textarea, select").forEach((el) => {
            if (el.type === "checkbox" || el.type === "radio" || el.type === "range" ||
                el.type === "file" || el.type === "color" || el.type === "hidden") {
                return;
            }

            el.dataset.rbTone = nearestTone(el);
        });
    }

    /* ---------------------------------------------------------------------
       Images: frame + rainbow colour overlay
       --------------------------------------------------------------------- */

    function enhanceImages(root) {
        root.querySelectorAll("img").forEach((img) => {
            if (img.closest(".rb-img")) return;
            if (img.closest('[aria-hidden="true"]')) return;
            if (img.parentElement && img.parentElement.tagName === "PICTURE") return;
            if (img.closest("svg")) return;

            const style = getComputedStyle(img);
            if (style.position === "absolute" || style.position === "fixed") return;

            const wrapper = document.createElement("span");
            wrapper.className = "rb-img";

            /* The wrapper becomes the layout box, so it inherits the image's
               margins and the image itself must not add them a second time. */
            if (img.classList.contains("mx-auto")) {
                wrapper.style.margin = `${style.marginTop} auto ${style.marginBottom} auto`;
            } else {
                wrapper.style.margin = style.margin;
            }

            wrapper.style.setProperty("--rb-img-radius", style.borderRadius || "0px");
            wrapper.style.setProperty("--rb-angle", `${ANGLES[(imageIndex * 2) % ANGLES.length]}deg`);
            wrapper.style.setProperty("--rb-speed", `${6 + (imageIndex * 3) % 8}s`);
            wrapper.style.setProperty("--rb-overlay-angle", `${ANGLES[(imageIndex * 5 + 3) % ANGLES.length]}deg`);
            wrapper.style.setProperty("--rb-overlay-speed", `${9 + (imageIndex * 4) % 11}s`);
            wrapper.style.setProperty("--rb-overlay-anim", IMAGE_PAN[imageIndex % IMAGE_PAN.length]);

            if (img.classList.contains("w-full")) wrapper.classList.add("rb-img--full");
            if (img.classList.contains("mx-auto")) wrapper.classList.add("rb-img--center");
            if (img.classList.contains("h-full")) wrapper.classList.add("rb-img--tall");

            img.parentNode.insertBefore(wrapper, img);
            wrapper.appendChild(img);
            imageIndex += 1;
        });
    }

    /* ---------------------------------------------------------------------
       Run
       --------------------------------------------------------------------- */

    function markZenOrbLabels() {
        /* ZenMode's breathing orb is a light surface even though the card
           around it is dark; its labels need the dark ink palette. */
        const orb = document.querySelector("#breathing-orb");
        if (!orb || !orb.parentElement) return;

        const labelLayer = orb.parentElement.querySelector(".relative.z-10");
        if (labelLayer) labelLayer.dataset.rbTone = "light";
    }

    function enhance(root) {
        if (!root || !hardcoreRainbowEnabled()) return;

        markZenOrbLabels();
        enhanceSurfaces(root);
        enhanceInputs(root);
        enhanceText(root);
        enhanceImages(root);
    }

    /* ---------------------------------------------------------------------
       On / off toggle
       --------------------------------------------------------------------- */

    let observer = null;
    let observerQueued = false;

    function startObserver() {
        if (observer || !document.body) return;

        observer = new MutationObserver((mutations) => {
            const added = mutations.some((mutation) => mutation.addedNodes.length > 0);
            if (!added || observerQueued) return;

            observerQueued = true;
            window.setTimeout(() => {
                observerQueued = false;
                if (hardcoreRainbowEnabled()) enhance(document.body);
            }, 120);
        });

        observer.observe(document.body, { childList: true, subtree: true });
    }

    function stopObserver() {
        if (observer) {
            observer.disconnect();
            observer = null;
        }
        observerQueued = false;
    }

    function teardown() {
        stopObserver();

        /* Put every <img> back where it was and drop the wrapper that owned
           its margins. */
        document.querySelectorAll(".rb-img").forEach((wrapper) => {
            const img = wrapper.querySelector("img");
            if (img && wrapper.parentNode) {
                wrapper.parentNode.insertBefore(img, wrapper);
            }
            wrapper.remove();
        });

        document.querySelectorAll(".rb-surface, .rb-text, .rb-cta").forEach((el) => {
            el.classList.remove("rb-surface", "rb-text", "rb-cta");
        });

        document.querySelectorAll("[data-rb-tone], [data-rb-palette]").forEach((el) => {
            delete el.dataset.rbTone;
            delete el.dataset.rbPalette;
        });

        /* Remove the per-element rainbow variables. CSS is already disabled,
           but this keeps the DOM clean if the toggle is enabled again. */
        document.querySelectorAll("[style]").forEach((el) => {
            Array.from(el.style).forEach((property) => {
                if (property.indexOf("--rb-") === 0) {
                    el.style.removeProperty(property);
                }
            });
        });
    }

    function setHardcoreRainbow(enabled) {
        const on = !!enabled;

        try {
            localStorage.setItem(RAINBOW_KEY, on ? "1" : "0");
        } catch (error) {
            /* The current page can still switch, it just will not persist. */
        }

        html.classList.toggle("rainbow", on);
        setRainbowStylesheet(on);

        if (on) {
            enhance(document.body);
            startObserver();
        } else {
            teardown();
        }

        document.dispatchEvent(new CustomEvent("hardcore-rainbow:change", {
            detail: { enabled: on }
        }));
    }

    window.setHardcoreRainbow = setHardcoreRainbow;

    function boot() {
        const enabled = hardcoreRainbowEnabled();

        setRainbowStylesheet(enabled);
        html.classList.toggle("rainbow", enabled);

        if (!enabled) return;

        enhance(document.body);
        startObserver();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot, { once: true });
    } else {
        boot();
    }
})();
