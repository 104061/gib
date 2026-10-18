<?php    session_start();   ?>

<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account settings</title>

    <link rel="stylesheet" href="../../src/output.css">
    <script src="script/settings.js" defer></script>
    <link rel="stylesheet" href="css/settings.css">

    <style>
        /* Background sits behind the page without intercepting clicks. */
        body {
            position: relative;
            isolation: isolate;
        }

        .settings-background {
            --bg-accent: #6d28a8;
            --bg-secondary: #c18b27;
            --bg-glow: rgba(139, 92, 246, 0.16);
            --bg-warm-glow: rgba(251, 191, 36, 0.23);

            position: fixed;
            inset: 0;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }

        /* Supports both class-based dark mode and data-theme dark mode. */
        :where(.dark, [data-theme="dark"]) .settings-background {
            --bg-accent: #c4a2ff;
            --bg-secondary: #a78bfa;
            --bg-glow: rgba(139, 92, 246, 0.20);
            --bg-warm-glow: rgba(79, 70, 229, 0.16);
        }

        .settings-background__grid {
            position: absolute;
            inset: 0;
            opacity: 0.09;
            background-image:
                    linear-gradient(var(--bg-accent) 1px, transparent 1px),
                    linear-gradient(90deg, var(--bg-accent) 1px, transparent 1px);
            background-size: 64px 64px;
            -webkit-mask-image: radial-gradient(
                    ellipse at center,
                    transparent 15%,
                    #000 100%
            );
            mask-image: radial-gradient(
                    ellipse at center,
                    transparent 15%,
                    #000 100%
            );
        }

        .settings-background__glow {
            position: absolute;
            width: min(70vw, 850px);
            aspect-ratio: 1;
            border-radius: 50%;
            background: radial-gradient(
                    circle,
                    var(--bg-glow),
                    transparent 68%
            );
            animation: settings-glow-drift 24s ease-in-out infinite alternate;
        }

        .settings-background__glow--one {
            top: -35%;
            left: -20%;
        }

        .settings-background__glow--two {
            right: -20%;
            bottom: -40%;
            background: radial-gradient(
                    circle,
                    var(--bg-warm-glow),
                    transparent 68%
            );
            animation-delay: -12s;
            animation-direction: alternate-reverse;
        }

        .settings-motif {
            position: absolute;
            width: var(--size, 100px);
            height: var(--size, 100px);
            color: var(--bg-accent);
            opacity: var(--opacity, 0.12);
            animation: settings-float var(--float-time, 18s)
            ease-in-out infinite;
            animation-delay: var(--delay, 0s);
        }

        .settings-motif svg {
            display: block;
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .settings-gear {
            animation: settings-spin var(--spin-time, 60s) linear infinite;
            transform-origin: center;
        }

        .settings-gear--reverse {
            animation-direction: reverse;
        }

        .settings-motif--gear-one {
            --size: clamp(140px, 20vw, 280px);
            --opacity: 0.10;
            --spin-time: 95s;
            top: 8%;
            left: -5%;
        }

        .settings-motif--gear-two {
            --size: clamp(100px, 13vw, 180px);
            --opacity: 0.13;
            --spin-time: 70s;
            --delay: -7s;
            top: 14%;
            right: 4%;
        }

        .settings-motif--gear-three {
            --size: clamp(160px, 23vw, 320px);
            --opacity: 0.09;
            --spin-time: 110s;
            --delay: -12s;
            bottom: -9%;
            right: -5%;
        }

        .settings-motif--gear-four {
            --size: 72px;
            --opacity: 0.11;
            --spin-time: 45s;
            --delay: -4s;
            bottom: 21%;
            left: 15%;
            color: var(--bg-secondary);
        }

        .settings-motif--sliders-one {
            --size: 130px;
            --delay: -5s;
            top: 48%;
            right: 2%;
            rotate: -12deg;
        }

        .settings-motif--sliders-two {
            --size: 105px;
            --delay: -10s;
            top: 9%;
            left: 35%;
            rotate: 12deg;
            color: var(--bg-secondary);
        }

        .settings-motif--toggle {
            --size: 110px;
            --delay: -8s;
            bottom: 10%;
            left: 5%;
            rotate: -15deg;
        }

        .settings-slider-knob {
            animation: settings-slide 7s ease-in-out infinite alternate;
        }

        .settings-slider-knob--second {
            animation-delay: -4s;
            animation-direction: alternate-reverse;
        }

        .settings-slider-knob--third {
            animation-delay: -2s;
        }

        .settings-toggle-knob {
            animation: settings-toggle 8s ease-in-out infinite;
        }

        .settings-spark {
            position: absolute;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--bg-accent);
            opacity: 0.15;
            animation: settings-sparkle 6s ease-in-out infinite;
        }

        .settings-spark--one {
            top: 24%;
            left: 24%;
        }

        .settings-spark--two {
            top: 70%;
            right: 20%;
            animation-delay: -2s;
        }

        .settings-spark--three {
            bottom: 14%;
            left: 44%;
            animation-delay: -4s;
        }

        /* Small shared styles keep the form markup easier to maintain. */
        .settings-field {
            width: 100%;
            height: 2.25rem;
            min-height: 0;
            padding-inline: 0.75rem;
            border: 1px solid #e7e5e4;
            border-radius: 0.375rem;
            background-color: #fff;
            color: #1c1917;
            font-size: 0.75rem;
        }

        .settings-field::placeholder {
            color: #a8a29e;
        }

        .settings-field:focus-visible {
            outline: 2px solid #7c3aed;
            outline-offset: 3px;
        }

        :where(.dark, [data-theme="dark"]) .settings-field {
            background-color: #374151;
            border-color: #4b5563;
            color: #fff;
            color-scheme: dark;
        }

        :where(.dark, [data-theme="dark"]) .settings-field::placeholder {
            color: #d1d5db;
        }

        .settings-label {
            display: block;
            margin-bottom: 0.375rem;
            font-size: 0.75rem;
        }

        .settings-save {
            width: 100%;
            height: 2.25rem;
            min-height: 0;
            border: 0;
            border-radius: 0.375rem;
            background: #4b0076;
            color: #fff;
            font-size: 0.75rem;
            font-weight: 400;
            transition:
                    background-color 180ms ease,
                    transform 180ms ease,
                    box-shadow 180ms ease;
        }

        .settings-save:hover {
            background: #65009c;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(75, 0, 118, 0.18);
        }

        .settings-save:active {
            transform: translateY(0);
        }

        .account-tab {
            transition: transform 180ms ease, box-shadow 180ms ease;
        }

        .account-tab:hover {
            transform: translateX(4px);
        }

        .account-tab[aria-selected="true"] {
            box-shadow:
                    inset 3px 0 0 #8b5cf6,
                    0 4px 14px rgba(75, 0, 118, 0.08);
        }

        /* Prevent component display styles from overriding hidden panels. */
        #settings-panel[hidden],
        #preferences-panel[hidden],
        #feedback[hidden] {
            display: none !important;
        }

        html.settings-motion-off .settings-background *,
        html.settings-motion-off .settings-background *::before,
        html.settings-motion-off .settings-background *::after {
            animation-play-state: paused !important;
        }

        html.settings-motion-off .account-tab,
        html.settings-motion-off .settings-save {
            transition: none;
            transform: none;
        }

        @keyframes settings-spin {
            to { transform: rotate(360deg); }
        }

        @keyframes settings-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-22px); }
        }

        @keyframes settings-glow-drift {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(8%, 10%) scale(1.12); }
        }

        @keyframes settings-slide {
            from { transform: translateY(-12px); }
            to { transform: translateY(12px); }
        }

        @keyframes settings-toggle {
            0%, 20%, 100% { transform: translateX(0); }
            45%, 70% { transform: translateX(32px); }
        }

        @keyframes settings-sparkle {
            0%, 100% {
                opacity: 0.12;
                transform: translateY(0) scale(0.8);
            }
            50% {
                opacity: 0.35;
                transform: translateY(-14px) scale(1.2);
            }
        }

        @media (max-width: 640px) {
            .settings-motif--sliders-two,
            .settings-motif--gear-four {
                display: none;
            }

            .settings-motif--sliders-one {
                right: -35px;
            }

            .settings-background__grid {
                background-size: 48px 48px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .settings-background * {
                animation: none !important;
            }

            .account-tab,
            .settings-save {
                transition: none !important;
                transform: none !important;
            }
        }
    </style>
</head>

<body class="m-0 flex min-h-screen flex-col bg-amber-100 dark:bg-gray-800 font-sans text-stone-900">

<!-- Decorative background only. Hidden from assistive technology. -->
<div class="settings-background" aria-hidden="true">
    <svg width="0" height="0" style="position:absolute" focusable="false">
        <defs>
            <symbol id="settings-gear-symbol" viewBox="0 0 100 100">
                <g fill="currentColor">
                    <rect x="43" y="3" width="14" height="24" rx="4"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(45 50 50)"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(90 50 50)"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(135 50 50)"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(180 50 50)"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(225 50 50)"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(270 50 50)"/>
                    <rect x="43" y="3" width="14" height="24" rx="4"
                          transform="rotate(315 50 50)"/>
                    <path fill-rule="evenodd" d="
                            M50 15
                            a35 35 0 1 0 0 70
                            a35 35 0 1 0 0-70
                            M50 34
                            a16 16 0 1 1 0 32
                            a16 16 0 1 1 0-32
                        "/>
                </g>
            </symbol>
        </defs>
    </svg>

    <div class="settings-background__grid"></div>
    <div class="settings-background__glow settings-background__glow--one"></div>
    <div class="settings-background__glow settings-background__glow--two"></div>

    <div class="settings-motif settings-motif--gear-one">
        <svg class="settings-gear" viewBox="0 0 100 100" focusable="false">
            <use href="#settings-gear-symbol"/>
        </svg>
    </div>

    <div class="settings-motif settings-motif--gear-two">
        <svg class="settings-gear settings-gear--reverse"
             viewBox="0 0 100 100" focusable="false">
            <use href="#settings-gear-symbol"/>
        </svg>
    </div>

    <div class="settings-motif settings-motif--gear-three">
        <svg class="settings-gear" viewBox="0 0 100 100" focusable="false">
            <use href="#settings-gear-symbol"/>
        </svg>
    </div>

    <div class="settings-motif settings-motif--gear-four">
        <svg class="settings-gear settings-gear--reverse"
             viewBox="0 0 100 100" focusable="false">
            <use href="#settings-gear-symbol"/>
        </svg>
    </div>

    <div class="settings-motif settings-motif--sliders-one">
        <svg viewBox="0 0 100 100" fill="none"
             stroke="currentColor" stroke-width="5"
             stroke-linecap="round" focusable="false">
            <path d="M22 12v76 M50 12v76 M78 12v76"/>
            <g fill="currentColor" stroke="none">
                <rect class="settings-slider-knob"
                      x="12" y="28" width="20" height="12" rx="5"/>
                <rect class="settings-slider-knob settings-slider-knob--second"
                      x="40" y="56" width="20" height="12" rx="5"/>
                <rect class="settings-slider-knob settings-slider-knob--third"
                      x="68" y="36" width="20" height="12" rx="5"/>
            </g>
        </svg>
    </div>

    <div class="settings-motif settings-motif--sliders-two">
        <svg viewBox="0 0 100 100" fill="none"
             stroke="currentColor" stroke-width="5"
             stroke-linecap="round" focusable="false">
            <path d="M28 14v72 M72 14v72"/>
            <g fill="currentColor" stroke="none">
                <rect class="settings-slider-knob settings-slider-knob--second"
                      x="18" y="33" width="20" height="12" rx="5"/>
                <rect class="settings-slider-knob"
                      x="62" y="53" width="20" height="12" rx="5"/>
            </g>
        </svg>
    </div>

    <div class="settings-motif settings-motif--toggle">
        <svg viewBox="0 0 100 100" focusable="false">
            <rect x="9" y="27" width="82" height="46" rx="23"
                  fill="none" stroke="currentColor" stroke-width="5"/>
            <circle class="settings-toggle-knob"
                    cx="34" cy="50" r="14" fill="currentColor"/>
        </svg>
    </div>

    <span class="settings-spark settings-spark--one"></span>
    <span class="settings-spark settings-spark--two"></span>
    <span class="settings-spark settings-spark--three"></span>
</div>

<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<section class="flex flex-1 flex-col">
    <main class="flex flex-1 items-center justify-center px-5 py-10 sm:px-8 lg:px-12 lg:py-14">
        <div class="grid w-full max-w-6xl items-center gap-8 md:grid-cols-[230px_minmax(0,1fr)] lg:gap-12">

            <!-- Sidebar -->
            <aside aria-label="Account sections" class="md:self-center">
                <div role="tablist"
                     aria-label="Account settings"
                     aria-orientation="vertical"
                     class="flex flex-col gap-6">
                    <button
                            id="settings-tab"
                            type="button"
                            role="tab"
                            aria-selected="true"
                            aria-controls="settings-panel"
                            class="account-tab btn h-10 min-h-0 w-full rounded-2xl border border-transparent bg-[#fff3ad] text-xs font-normal text-black shadow-sm hover:bg-[#ffed91] dark:text-white dark:hover:bg-violet-900 dark:bg-violet-950">
                        Settings
                    </button>

                    <button
                            id="preferences-tab"
                            type="button"
                            role="tab"
                            aria-selected="false"
                            aria-controls="preferences-panel"
                            tabindex="-1"
                            class="account-tab btn h-10 min-h-0 w-full rounded-2xl border border-transparent bg-[#fff3ad] text-xs font-normal text-black shadow-sm hover:bg-[#ffed91] dark:text-white dark:hover:bg-violet-900 dark:bg-violet-950">
                        Preferences
                    </button>
                </div>

                <button
                        id="logout-button"
                        type="button"
                        class="btn mt-6 h-10 min-h-0 w-full rounded-2xl border-0 bg-[#fff3ad] text-xs font-normal text-black shadow-sm hover:bg-[#ffed91] dark:text-white dark:hover:bg-violet-900 dark:bg-violet-950">
                    Log out
                </button>
            </aside>

            <!-- Account settings -->
            <section
                    id="settings-panel"
                    role="tabpanel"
                    aria-labelledby="settings-tab"
                    tabindex="0"
                    class="card w-full rounded-2xl bg-[#fff3ad] shadow-md dark:bg-gray-900 dark:text-white">

                <div class="card-body block p-6 sm:p-8 lg:p-10">
                    <form
                            id="avatar-form"
                            action="upload.php"
                            method="post"
                            enctype="multipart/form-data"
                            class="mb-7 flex justify-center">

                        <button
                                id="avatar-button"
                                type="button"
                                class="profile-pic avatar-placeholder"
                                aria-label="Change profile picture">
                            <span>Change Image</span>
                        </button>

                        <input
                                type="file"
                                name="fileToUpload"
                                id="fileToUpload"
                                accept="image/*"
                                hidden>
                    </form>

                    <div class="grid gap-8 sm:grid-cols-2 lg:gap-10">
                        <form id="account-form" method="post" class="flex flex-col gap-5">
                            <div>
                                <label for="display-name" class="settings-label">
                                    Display Name
                                </label>
                                <input
                                        id="display-name"
                                        name="display_name"
                                        type="text"
                                        autocomplete="nickname"
                                        placeholder="Value"
                                        class="input input-bordered settings-field">
                            </div>

                            <div>
                                <label for="timezone" class="settings-label">
                                    Time Zones
                                </label>
                                <select
                                        id="timezone"
                                        name="timezone"
                                        class="select select-bordered settings-field font-normal">
                                    <option value="">Select time zone</option>
                                    <option value="UTC14">UTC+14</option>
                                    <option value="UTC13">UTC+13</option>
                                    <option value="UTC12">UTC+12</option>
                                    <option value="UTC11">UTC+11</option>
                                    <option value="UTC10">UTC+10</option>
                                    <option value="UTC9">UTC+9</option>
                                    <option value="UTC8">UTC+8</option>
                                    <option value="UTC7">UTC+7</option>
                                    <option value="UTC6">UTC+6</option>
                                    <option value="UTC5">UTC+5</option>
                                    <option value="UTC4">UTC+4</option>
                                    <option value="UTC3">UTC+3</option>
                                    <option value="UTC2">UTC+2</option>
                                    <option value="UTC1">UTC+1</option>
                                    <option value="UTC0">UTC+0</option>
                                    <option value="UTCmin1">UTC-1</option>
                                    <option value="UTCmin2">UTC-2</option>
                                    <option value="UTCmin3">UTC-3</option>
                                    <option value="UTCmin4">UTC-4</option>
                                    <option value="UTCmin5">UTC-5</option>
                                    <option value="UTCmin6">UTC-6</option>
                                    <option value="UTCmin7">UTC-7</option>
                                    <option value="UTCmin8">UTC-8</option>
                                    <option value="UTCmin9">UTC-9</option>
                                    <option value="UTCmin10">UTC-10</option>
                                    <option value="UTCmin11">UTC-11</option>
                                    <option value="UTCmin12">UTC-12</option>
                                </select>
                            </div>

                            <button type="submit" class="btn settings-save mt-3">
                                Save
                            </button>
                        </form>

                        <form id="profile-form" method="post" class="flex flex-col gap-5">
                            <div>
                                <label for="password" class="settings-label">
                                    Wachtwoord
                                </label>
                                <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Value"
                                        minlength="8"
                                        class="input input-bordered settings-field">
                            </div>

                            <div>
                                <label for="confirm-password" class="settings-label">
                                    Herhaal Wachtwoord
                                </label>
                                <input
                                        id="confirm-password"
                                        name="confirm_password"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Value"
                                        class="input input-bordered settings-field">
                            </div>

                            <button type="submit" class="btn settings-save mt-3">
                                Submit
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- Preferences -->
            <section
                    id="preferences-panel"
                    role="tabpanel"
                    aria-labelledby="preferences-tab"
                    tabindex="0"
                    hidden
                    class="card w-full rounded-2xl bg-[#fff3ad] shadow-md dark:bg-gray-900 dark:text-white">

                <form
                        id="preferences-form"
                        method="post"
                        class="card-body block space-y-5 p-6 sm:p-8 lg:p-10">

                    <div>
                        <label for="weight" class="settings-label">
                            Weight
                        </label>
                        <input
                                id="weight"
                                name="weight"
                                type="number"
                                min="1"
                                step="0.1"
                                placeholder="Value"
                                class="input input-bordered settings-field">
                    </div>

                    <div>
                        <label for="calorie-goal" class="settings-label">
                            Daily calorie goal
                        </label>
                        <input
                                id="calorie-goal"
                                name="calorie_goal"
                                type="number"
                                min="1"
                                step="1"
                                placeholder="Value"
                                class="input input-bordered settings-field">
                    </div>

                    <div>
                        <label for="workout-goal" class="settings-label">
                            Weekly workout goal
                        </label>
                        <input
                                id="workout-goal"
                                name="workout_goal"
                                type="number"
                                min="0"
                                step="1"
                                placeholder="Value"
                                class="input input-bordered settings-field">
                    </div>

                    <label for="dark-mode"
                           class="flex cursor-pointer flex-col items-start gap-2 text-xs">
                        Dark Mode
                        <input
                                id="dark-mode"
                                name="dark_mode"
                                type="checkbox"
                                class="checkbox checkbox-xs rounded-none border-stone-200 bg-white dark:bg-gray-400 text-purple-900">
                    </label>

                    <label for="animations"
                           class="flex cursor-pointer flex-col items-start gap-2 text-xs">
                        Animations
                        <input
                                id="animations"
                                name="animations"
                                type="checkbox"
                                checked
                                class="checkbox checkbox-xs rounded-none border-stone-200 bg-white dark:bg-gray-400 text-purple-900">
                    </label>

                    <button type="submit" class="btn settings-save">
                        Save
                    </button>
                </form>
            </section>
        </div>
    </main>
</section>

<div class="settings-footer w-full shrink-0">
    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</div>

<div class="toast toast-end z-50">
    <div
            id="feedback"
            role="status"
            aria-live="polite"
            hidden
            class="alert max-w-sm border border-purple-200 bg-white text-sm text-stone-900 shadow-lg">
        <span id="feedback-message"></span>
    </div>
</div>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>

<script>
    /*
     * Only controls the decorative background.
     * Existing settings.js still owns tabs, uploads, saving,
     * logout, and theme changes.
     */
    document.addEventListener("DOMContentLoaded", function () {
        const animationsCheckbox = document.getElementById("animations");
        const preferencesForm = document.getElementById("preferences-form");

        function syncBackgroundMotion() {
            document.documentElement.classList.toggle(
                "settings-motion-off",
                !animationsCheckbox.checked
            );
        }

        animationsCheckbox.addEventListener("change", syncBackgroundMotion);

        preferencesForm.addEventListener("reset", function () {
            requestAnimationFrame(syncBackgroundMotion);
        });

        syncBackgroundMotion();

        /*
         * If settings.js loads preferences asynchronously, call:
         *
         * document.dispatchEvent(new Event("settings:loaded"));
         *
         * after assigning the saved checkbox values.
         */
        document.addEventListener("settings:loaded", syncBackgroundMotion);
    });
</script>
</body>
</html>
