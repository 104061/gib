<?php    session_start();   ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breathe & Focus | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
    <script src="../javascript/theme.js"></script>
    <link rel="stylesheet" href="../css/theme.css" id="rainbow-theme" media="not all">
    <script>
        (function () {
            try {
                if (localStorage.getItem("rainbow") === "1") {
                    var rainbowTheme = document.getElementById("rainbow-theme");
                    if (rainbowTheme) rainbowTheme.media = "all";
                    document.documentElement.classList.add("rainbow");
                }
            } catch (error) {
                /* localStorage can be unavailable in private mode. */
            }
        })();
    </script>

</head>

<body class="m-0 flex min-h-screen flex-col bg-[#f7f5f1] font-sans text-[#211b2c] dark:bg-[#17141b] dark:text-[#f4eff8]">

<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<main class="zen-page w-full flex-1
             [&_button]:cursor-pointer
             [&_button:disabled]:cursor-not-allowed
             [&_button:disabled]:opacity-50
             [&_input:disabled]:cursor-not-allowed
             [&_input:disabled]:opacity-50
             [&_select:disabled]:cursor-not-allowed
             [&_select:disabled]:opacity-50
             [&_button:focus-visible]:outline
             [&_button:focus-visible]:outline-2
             [&_button:focus-visible]:outline-offset-4
             [&_button:focus-visible]:outline-violet-500
             [&_input:focus-visible]:outline
             [&_input:focus-visible]:outline-2
             [&_input:focus-visible]:outline-offset-4
             [&_input:focus-visible]:outline-violet-500
             [&_select:focus-visible]:outline
             [&_select:focus-visible]:outline-2
             [&_select:focus-visible]:outline-offset-4
             [&_select:focus-visible]:outline-violet-500
             dark:[&_button:focus-visible]:outline-violet-300
             dark:[&_input:focus-visible]:outline-violet-300
             dark:[&_select:focus-visible]:outline-violet-300
             motion-reduce:[&_*]:transition-none
             motion-reduce:[&_*]:scroll-auto
             [html.settings-motion-off_&_*]:transition-none">

    <header class="relative isolate overflow-hidden bg-gradient-to-r from-[#251c46] via-[#542b84] to-[#8048b9] text-white">
        <div aria-hidden="true"
             class="pointer-events-none absolute -right-24 -top-80 h-[34rem] w-[34rem] rounded-full border border-white/15"></div>
        <div aria-hidden="true"
             class="pointer-events-none absolute -right-36 -top-96 h-[42rem] w-[42rem] rounded-full border border-white/10"></div>
        <div aria-hidden="true"
             class="pointer-events-none absolute -bottom-44 right-1/4 h-64 w-64 rounded-full border border-white/10 bg-white/5"></div>

        <div class="relative mx-auto flex max-w-6xl flex-col justify-between gap-8 px-4 py-12 sm:px-6 sm:py-16 lg:flex-row lg:items-end lg:px-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[.22em] text-white/75">
                    Breathe & Focus
                </p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight sm:text-5xl lg:text-6xl">
                    A little room to pause.
                </h1>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-white/75 sm:text-base">
                    Find your rhythm, quiet the noise, and give one moment your attention.
                </p>
            </div>

            <div class="flex items-center gap-3 self-start border-l border-white/25 pl-4 lg:mb-1 lg:self-auto">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.4" aria-hidden="true" class="h-7 w-7 shrink-0 text-[#f4cb75]">
                    <path d="M12 3v4m0 10v4M3 12h4m10 0h4M5.6 5.6l2.8 2.8m7.2 7.2 2.8 2.8M5.6 18.4l2.8-2.8m7.2-7.2 2.8-2.8"
                          stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <p class="text-xs leading-relaxed text-white/75">
                    Less rushing.<br>
                    <span class="font-medium text-white">More being here.</span>
                </p>
            </div>
        </div>
    </header>

    <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

        <div class="mb-8 flex flex-col justify-between gap-4 border-b border-[#ded9e3] sm:flex-row sm:items-end dark:border-[#403847]">
            <div role="group" aria-label="Session mode" class="flex gap-6 sm:gap-8">
                <button type="button" data-mode="meditate" aria-pressed="true"
                        class="zen-mode -mb-px flex items-center gap-2.5 border-b-2 border-transparent px-1 pb-4 pt-2 text-sm text-stone-500 transition-colors hover:text-violet-800 aria-pressed:border-[#7952a8] aria-pressed:font-semibold aria-pressed:text-[#542b84] dark:text-[#beb4c8] dark:hover:text-violet-200 dark:aria-pressed:border-[#c4a2ed] dark:aria-pressed:text-[#d4b3f0]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" aria-hidden="true" class="h-5 w-5">
                        <path d="M12 19c-4.8 0-8-3.2-8-8 3.8 0 6.5 1.6 8 4m0 4c4.8 0 8-3.2 8-8-3.8 0-6.5 1.6-8 4m0 4V15m0 0c-4-3-4-7 0-11 4 4 4 8 0 11Z"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Meditate
                </button>

                <button type="button" data-mode="focus" aria-pressed="false"
                        class="zen-mode -mb-px flex items-center gap-2.5 border-b-2 border-transparent px-1 pb-4 pt-2 text-sm text-stone-500 transition-colors hover:text-violet-800 aria-pressed:border-[#7952a8] aria-pressed:font-semibold aria-pressed:text-[#542b84] dark:text-[#beb4c8] dark:hover:text-violet-200 dark:aria-pressed:border-[#c4a2ed] dark:aria-pressed:text-[#d4b3f0]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.5" aria-hidden="true" class="h-5 w-5">
                        <circle cx="12" cy="12" r="8"/>
                        <circle cx="12" cy="12" r="3"/>
                        <path d="M12 2v2m0 16v2M2 12h2m16 0h2" stroke-linecap="round"/>
                    </svg>
                    Focus
                </button>
            </div>

            <p class="hidden pb-4 text-xs text-[#736b7c] sm:block dark:text-[#beb4c8]">
                Your space. Your pace.
            </p>
        </div>

        <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_300px] lg:gap-10">

            <section aria-labelledby="session-heading"
                     class="relative min-w-0 overflow-hidden rounded-r-3xl border-l-4 border-[#9d74d3] bg-white px-4 py-7 shadow-[0_18px_45px_rgb(43_30_64_/_6%)] sm:px-8 sm:py-8 dark:bg-[#24202a] dark:shadow-none">

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p id="session-eyebrow" class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#736b7c] dark:text-[#beb4c8]">
                            A moment to reconnect
                        </p>
                        <h2 id="session-heading" class="mt-2 text-xl font-semibold tracking-tight sm:text-2xl">
                            Find your breathing rhythm
                        </h2>
                    </div>
                    <span id="session-badge"
                          class="shrink-0 rounded-full bg-[#f3edf8] px-3 py-1.5 text-[10px] font-medium text-[#7952a8] sm:text-xs dark:bg-[#39323f] dark:text-[#d4b3f0]">
                        Breathe
                    </span>
                </div>

                <div class="mt-4 grid text-center">
                    <div id="breathing-panel" class="col-start-1 row-start-1 min-w-0">
                        <div class="relative mx-auto my-5 grid aspect-square w-full max-w-[340px] place-items-center">
                            <div aria-hidden="true"
                                 class="absolute inset-0 rounded-full border border-[#eee9f1] dark:border-[#39323f]"></div>
                            <div aria-hidden="true"
                                 class="absolute inset-4 rounded-full border border-dashed border-[#ded9e3] dark:border-[#514559]"></div>

                            <span aria-hidden="true"
                                  class="absolute left-1/2 top-3 h-2.5 w-2.5 -translate-x-1/2 rounded-full bg-[#d9a94e] ring-4 ring-white dark:ring-[#24202a]"></span>

                            <div id="breathing-orb" aria-hidden="true"
                                 class="absolute inset-7 rounded-full border border-[#b79acb] bg-gradient-to-br from-[#eee3f6] via-[#f6f0fa] to-[#fcf7ee] shadow-[inset_0_0_35px_rgb(121_82_168_/_6%)] will-change-transform motion-reduce:will-change-auto dark:border-[#8e6eaa] dark:from-[#4a365b] dark:via-[#352b40] dark:to-[#302a31] [html.settings-motion-off_&]:will-change-auto"></div>

                            <div class="relative z-10 px-7">
                                <p id="breath-status"
                                   class="mb-3 text-[10px] uppercase tracking-[.16em] text-[#736b7c] dark:text-[#beb4c8]">
                                    Ready when you are
                                </p>
                                <p id="breath-instruction" class="text-3xl font-medium tracking-tight sm:text-4xl">
                                    Settle in
                                </p>
                                <p id="breath-description"
                                   class="mx-auto mt-3 max-w-44 text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                                    Let your shoulders relax
                                </p>
                            </div>
                        </div>

                        <div class="flex min-h-6 justify-center gap-6 text-xs">
                            <span class="flex items-center gap-2">
                                <span id="inhale-dot" aria-hidden="true" data-active="false"
                                      class="h-1.5 w-1.5 rounded-full bg-[#736b7c] opacity-40 data-[active=true]:bg-[#7952a8] data-[active=true]:opacity-100 dark:bg-[#beb4c8] dark:data-[active=true]:bg-[#c4a2ed]"></span>
                                <span id="inhale-label">Inhale 4s</span>
                            </span>
                            <span class="flex items-center gap-2">
                                <span id="exhale-dot" aria-hidden="true" data-active="false"
                                      class="h-1.5 w-1.5 rounded-full bg-[#736b7c] opacity-40 data-[active=true]:bg-[#7952a8] data-[active=true]:opacity-100 dark:bg-[#beb4c8] dark:data-[active=true]:bg-[#c4a2ed]"></span>
                                <span id="exhale-label">Exhale 6s</span>
                            </span>
                        </div>
                        <p id="breath-count" class="mt-3 min-h-5 text-xs text-[#736b7c] dark:text-[#beb4c8]">
                            Go at your own pace
                        </p>
                    </div>

                    <div id="focus-panel" inert aria-hidden="true"
                         class="invisible pointer-events-none col-start-1 row-start-1 min-w-0">
                        <div class="relative mx-auto my-5 grid aspect-square w-full max-w-[340px] place-items-center">
                            <div aria-hidden="true"
                                 class="absolute inset-7 rounded-full bg-gradient-to-br from-[#f5eff9] to-[#fcf7ee] dark:from-[#352b40] dark:to-[#302a31]"></div>

                            <svg viewBox="0 0 320 320" fill="none" aria-hidden="true"
                                 class="absolute inset-0 h-full w-full -rotate-90">
                                <circle cx="160" cy="160" r="144" stroke-width="3"
                                        class="stroke-[#eee9f1] dark:stroke-[#39323f]"/>
                                <circle id="focus-ring" cx="160" cy="160" r="144"
                                        stroke-width="3" stroke-linecap="round"
                                        class="stroke-[#7952a8] dark:stroke-[#c4a2ed]"/>
                            </svg>

                            <div class="relative px-6">
                                <p id="focus-status"
                                   class="mb-3 text-[10px] uppercase tracking-[.16em] text-[#736b7c] dark:text-[#beb4c8]">
                                    Ready when you are
                                </p>
                                <p id="focus-time" role="timer" aria-label="Time remaining" aria-live="off"
                                   class="text-5xl font-light tracking-tight tabular-nums sm:text-6xl">
                                    25:00
                                </p>
                                <p class="mt-4 text-xs text-[#736b7c] dark:text-[#beb4c8]">
                                    One moment. One task.
                                </p>
                            </div>
                        </div>

                        <p class="flex min-h-6 items-center justify-center gap-2 text-xs">
                            <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full bg-[#d9a94e]"></span>
                            A little space for focused work
                        </p>
                        <p class="mt-3 min-h-5 text-xs text-[#736b7c] dark:text-[#beb4c8]">
                            Take it one step at a time
                        </p>
                    </div>
                </div>

                <div class="mt-7 flex flex-wrap justify-center gap-3">
                    <button id="start-button" type="button"
                            class="min-w-40 rounded-lg border border-transparent bg-[#542b84] px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#6b399f] active:bg-[#402065] dark:bg-[#c4a2ed] dark:text-[#251c46] dark:hover:bg-[#d4b3f0] dark:active:bg-[#b38bdc]">
                        Start breathing
                    </button>
                    <button id="reset-button" type="button"
                            class="rounded-lg border border-[#ded9e3] px-5 py-3 text-sm font-medium transition-colors hover:border-[#b79acb] hover:bg-[#f3edf8] dark:border-[#514559] dark:hover:border-[#c4a2ed] dark:hover:bg-[#39323f]">
                        Reset
                    </button>
                </div>

                <div class="mt-8 grid border-t border-[#eee9f1] pt-5 text-center text-xs leading-relaxed text-[#736b7c] dark:border-[#403847] dark:text-[#beb4c8]">
                    <p id="breathing-tip" class="col-start-1 row-start-1 mx-auto max-w-md">
                        Breathe gently, not deeply or forcefully. If the rhythm feels
                        uncomfortable or you feel dizzy, stop and breathe normally.
                    </p>
                    <p id="focus-tip" aria-hidden="true" inert
                       class="invisible col-start-1 row-start-1 mx-auto max-w-md">
                        Choose one task, clear a little space, and begin.
                        You can pause whenever you need a break.
                    </p>
                </div>
            </section>

            <aside aria-label="Session controls" class="min-w-0">
                <div class="border-t border-[#ded9e3] pt-5 dark:border-[#403847]">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-sm font-semibold">Make it yours</h2>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.5" aria-hidden="true"
                             class="h-5 w-5 text-[#736b7c] dark:text-[#beb4c8]">
                            <path d="M4 7h9m4 0h3M4 17h3m4 0h9" stroke-linecap="round"/>
                            <circle cx="15" cy="7" r="2"/>
                            <circle cx="9" cy="17" r="2"/>
                        </svg>
                    </div>

                    <div class="grid">
                        <div id="breathing-controls" class="col-start-1 row-start-1 min-w-0">
                            <label for="breathing-pattern" class="mb-2 block text-xs font-medium">
                                Breathing rhythm
                            </label>
                            <select id="breathing-pattern"
                                    class="h-11 w-full rounded-lg border border-[#ded9e3] bg-white px-3 text-sm transition-colors hover:border-[#9d74d3] dark:border-[#514559] dark:bg-[#24202a] dark:text-[#f4eff8] dark:[color-scheme:dark] dark:hover:border-[#c4a2ed]">
                                <option value="gentle">Gentle - 4s in, 6s out</option>
                                <option value="balanced">Balanced - 4s in, 4s out</option>
                                <option value="easy">Shorter - 3s in, 3s out</option>
                            </select>
                            <p class="mt-3 text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                                Follow the circle as it grows and shrinks.
                                There are no breath holds.
                            </p>

                            <label for="breathing-rounds" class="mb-2 mt-5 block text-xs font-medium">
                                Exercise length
                            </label>
                            <select id="breathing-rounds"
                                    class="h-11 w-full rounded-lg border border-[#ded9e3] bg-white px-3 text-sm transition-colors hover:border-[#9d74d3] dark:border-[#514559] dark:bg-[#24202a] dark:text-[#f4eff8] dark:[color-scheme:dark] dark:hover:border-[#c4a2ed]">
                                <option value="6">6 breaths</option>
                                <option value="12" selected>12 breaths</option>
                                <option value="18">18 breaths</option>
                                <option value="0">Until I stop</option>
                            </select>
                            <p class="mt-3 text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                                Reset the exercise to change its rhythm or length.
                            </p>
                        </div>

                        <div id="focus-controls" inert aria-hidden="true"
                             class="invisible pointer-events-none col-start-1 row-start-1 min-w-0">
                            <label for="focus-duration" class="mb-2 block text-xs font-medium">
                                Session duration (minutes)
                            </label>
                            <input id="focus-duration" type="number" min="1" max="180" step="1" required value="25"
                                   class="h-11 w-full rounded-lg border border-[#ded9e3] bg-white px-3 text-sm transition-colors hover:border-[#9d74d3] dark:border-[#514559] dark:bg-[#24202a] dark:text-[#f4eff8] dark:[color-scheme:dark] dark:hover:border-[#c4a2ed]">

                            <div class="mt-3 grid grid-cols-3 gap-2">
                                <button type="button" data-minutes="15" aria-pressed="false"
                                        class="zen-preset rounded-lg border border-[#ded9e3] py-2 text-xs transition-colors hover:border-[#9d74d3] aria-pressed:border-[#542b84] aria-pressed:bg-[#542b84] aria-pressed:text-white dark:border-[#514559] dark:hover:border-[#c4a2ed] dark:aria-pressed:border-[#c4a2ed] dark:aria-pressed:bg-[#c4a2ed] dark:aria-pressed:text-[#251c46]">
                                    15 min
                                </button>
                                <button type="button" data-minutes="25" aria-pressed="true"
                                        class="zen-preset rounded-lg border border-[#ded9e3] py-2 text-xs transition-colors hover:border-[#9d74d3] aria-pressed:border-[#542b84] aria-pressed:bg-[#542b84] aria-pressed:text-white dark:border-[#514559] dark:hover:border-[#c4a2ed] dark:aria-pressed:border-[#c4a2ed] dark:aria-pressed:bg-[#c4a2ed] dark:aria-pressed:text-[#251c46]">
                                    25 min
                                </button>
                                <button type="button" data-minutes="45" aria-pressed="false"
                                        class="zen-preset rounded-lg border border-[#ded9e3] py-2 text-xs transition-colors hover:border-[#9d74d3] aria-pressed:border-[#542b84] aria-pressed:bg-[#542b84] aria-pressed:text-white dark:border-[#514559] dark:hover:border-[#c4a2ed] dark:aria-pressed:border-[#c4a2ed] dark:aria-pressed:bg-[#c4a2ed] dark:aria-pressed:text-[#251c46]">
                                    45 min
                                </button>
                            </div>

                            <p class="mt-3 text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                                Choose 1-180 minutes. Reset to change an active session.
                            </p>

                            <div class="mt-5 rounded-lg bg-[#eee9f1] px-4 py-3 dark:bg-[#302936]">
                                <p class="text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                                    Start small. A little uninterrupted time can be enough.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 border-t border-[#ded9e3] pt-5 dark:border-[#403847]">
                    <h2 class="mb-5 text-sm font-semibold">Set the atmosphere</h2>

                    <label for="ambient-sound" class="mb-2 block text-xs font-medium">
                        Background sound
                    </label>
                    <select id="ambient-sound"
                            class="h-11 w-full rounded-lg border border-[#ded9e3] bg-white px-3 text-sm transition-colors hover:border-[#9d74d3] dark:border-[#514559] dark:bg-[#24202a] dark:text-[#f4eff8] dark:[color-scheme:dark] dark:hover:border-[#c4a2ed]">
                        <option value="none">Silence</option>
                        <option value="brown">Soft brown noise</option>
                        <option value="rain">Rain-like noise</option>
                    </select>

                    <div class="mb-3 mt-5 flex items-center justify-between text-xs">
                        <label for="volume" class="font-medium">Audio volume</label>
                        <output id="volume-value" for="volume"
                                class="tabular-nums text-[#736b7c] dark:text-[#beb4c8]">35%</output>
                    </div>
                    <input id="volume" type="range" min="0" max="100" value="35"
                           class="w-full cursor-pointer accent-[#7952a8] dark:accent-[#c4a2ed]">

                    <label class="mt-4 flex cursor-pointer items-center gap-3 text-xs">
                        <input id="completion-bell" type="checkbox" checked
                               class="h-4 w-4 rounded accent-[#7952a8] dark:accent-[#c4a2ed]">
                        Gentle bell when finished
                    </label>

                    <p class="mt-3 text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                        Background sound plays only during a session.
                        Volume also controls the completion bell.
                    </p>
                </div>

                <div class="mt-7 border-l-2 border-[#d9a94e] py-1 pl-4">
                    <h2 class="text-xs font-semibold">Nothing to catch up on.</h2>
                    <p class="mt-2 text-xs leading-relaxed text-[#736b7c] dark:text-[#beb4c8]">
                        You don't have to do everything right now.
                        Give this moment your attention.
                    </p>
                </div>
            </aside>
        </div>

        <p id="feedback" role="status" aria-live="polite"
           class="mt-6 min-h-12 text-center text-sm leading-relaxed text-[#736b7c] dark:text-[#beb4c8]"></p>

        <p id="breath-announcement" role="status" aria-live="polite" aria-atomic="true" class="sr-only"></p>
    </div>
</main>

<div class="w-full shrink-0">
    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</div>

<script>
    (() => {
        "use strict";

        const $ = id => document.getElementById(id);
        const page = document.querySelector(".zen-page");
        const modeButtons = page.querySelectorAll(".zen-mode");
        const presetButtons = page.querySelectorAll(".zen-preset");
        const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");

        const patterns = {
            gentle: { inhale: 4000, exhale: 6000 },
            balanced: { inhale: 4000, exhale: 4000 },
            easy: { inhale: 3000, exhale: 3000 }
        };

        const circumference = 2 * Math.PI * 144;
        $("focus-ring").style.strokeDasharray = String(circumference);

        let mode = "meditate";
        let state = "idle";

        let pattern = patterns.gentle;
        let roundLimit = 12;
        let completedRounds = 0;
        let phase = "inhale";
        let phaseElapsed = 0;
        let lastFrameTime = null;
        let frameId = null;

        let focusTotal = 25 * 60000;
        let focusRemaining = focusTotal;
        let focusDeadline = 0;
        let focusInterval = null;

        let audioContext = null;
        let masterGain = null;
        let ambient = null;
        let bellVoices = [];
        let audioRequest = 0;

        function setFeedback(message) {
            $("feedback").textContent = message;
        }

        function volume() {
            return Number($("volume").value) / 100;
        }

        function reducedMotion() {
            return motionPreference.matches ||
                document.documentElement.classList.contains("settings-motion-off");
        }

        function setPanelVisible(id, visible) {
            const panel = $(id);
            panel.classList.toggle("invisible", !visible);
            panel.classList.toggle("pointer-events-none", !visible);
            panel.toggleAttribute("inert", !visible);

            if (visible) {
                panel.removeAttribute("aria-hidden");
            } else {
                panel.setAttribute("aria-hidden", "true");
            }
        }

        function renderMode() {
            const breathing = mode === "meditate";

            setPanelVisible("breathing-panel", breathing);
            setPanelVisible("breathing-controls", breathing);
            setPanelVisible("breathing-tip", breathing);
            setPanelVisible("focus-panel", !breathing);
            setPanelVisible("focus-controls", !breathing);
            setPanelVisible("focus-tip", !breathing);

            $("session-heading").textContent = breathing
                ? "Find your breathing rhythm"
                : "Make room for one thing";

            $("session-eyebrow").textContent = breathing
                ? "A moment to reconnect"
                : "A little less distraction";

            $("session-badge").textContent = breathing ? "Breathe" : "Focus";

            updateControls();
            renderFocus();
        }

        function getAudioContext() {
            if (!audioContext) {
                const AudioClass = window.AudioContext || window.webkitAudioContext;
                if (!AudioClass) throw new Error("Web Audio unavailable");

                audioContext = new AudioClass();
                masterGain = audioContext.createGain();
                masterGain.gain.value = volume();
                masterGain.connect(audioContext.destination);
            }

            return audioContext;
        }

        function stopAmbient() {
            if (!ambient) return;

            const previous = ambient;
            ambient = null;

            try { previous.source.stop(); } catch {}
            previous.source.disconnect();
            previous.filter.disconnect();
            previous.gain.disconnect();
        }

        function startAmbient() {
            const kind = $("ambient-sound").value;

            if (
                state !== "running" ||
                kind === "none" ||
                !audioContext ||
                audioContext.state !== "running"
            ) {
                stopAmbient();
                return;
            }

            if (ambient && ambient.kind === kind) return;
            stopAmbient();

            const length = Math.floor(audioContext.sampleRate * 8);
            const buffer = audioContext.createBuffer(1, length, audioContext.sampleRate);
            const data = buffer.getChannelData(0);
            let brown = 0;

            for (let index = 0; index < length; index++) {
                const white = Math.random() * 2 - 1;
                brown = (brown + .02 * white) / 1.02;
                data[index] = kind === "brown" ? brown * 3.5 : white;
            }

            const fadeLength = Math.floor(audioContext.sampleRate * .04);

            for (let index = 0; index < fadeLength; index++) {
                const gain = index / fadeLength;
                data[index] *= gain;
                data[length - index - 1] *= gain;
            }

            const source = audioContext.createBufferSource();
            source.buffer = buffer;
            source.loop = true;

            const filter = audioContext.createBiquadFilter();
            filter.type = "lowpass";
            filter.frequency.value = kind === "brown" ? 500 : 3200;

            const gain = audioContext.createGain();
            gain.gain.setValueAtTime(0, audioContext.currentTime);
            gain.gain.linearRampToValueAtTime(
                kind === "brown" ? .45 : .10,
                audioContext.currentTime + .4
            );

            source.connect(filter);
            filter.connect(gain);
            gain.connect(masterGain);
            source.start();

            ambient = { source, filter, gain, kind };
        }

        async function prepareAudio() {
            const request = ++audioRequest;

            if (
                $("ambient-sound").value === "none" &&
                !$("completion-bell").checked
            ) return;

            try {
                const context = getAudioContext();

                if (context.state === "suspended") {
                    await context.resume();
                }

                if (request !== audioRequest || state !== "running") return;

                if (context.state !== "running") {
                    throw new Error("Audio suspended");
                }

                startAmbient();
            } catch {
                if (request === audioRequest && state === "running") {
                    setFeedback(
                        "Audio couldn't start. Your session still works without sound."
                    );
                }
            }
        }

        function stopBell() {
            const previous = bellVoices;
            bellVoices = [];

            previous.forEach(({ oscillator, gain }) => {
                oscillator.onended = null;
                try { oscillator.stop(); } catch {}
                oscillator.disconnect();
                gain.disconnect();
            });
        }

        function playBell() {
            if (
                !$("completion-bell").checked ||
                !audioContext ||
                audioContext.state !== "running" ||
                volume() === 0
            ) return;

            stopBell();

            const now = audioContext.currentTime;

            [528, 792, 1056].forEach((frequency, index) => {
                const oscillator = audioContext.createOscillator();
                const gain = audioContext.createGain();

                oscillator.type = "sine";
                oscillator.frequency.value = frequency;
                gain.gain.setValueAtTime(0, now);
                gain.gain.linearRampToValueAtTime(.12 / (index + 1), now + .025);
                gain.gain.exponentialRampToValueAtTime(.0001, now + 2.5);

                oscillator.connect(gain);
                gain.connect(masterGain);

                const voice = { oscillator, gain };
                bellVoices.push(voice);

                oscillator.onended = () => {
                    oscillator.disconnect();
                    gain.disconnect();
                    bellVoices = bellVoices.filter(item => item !== voice);
                };

                oscillator.start(now);
                oscillator.stop(now + 2.6);
            });
        }

        function stopLoops() {
            if (frameId !== null) cancelAnimationFrame(frameId);
            if (focusInterval !== null) clearInterval(focusInterval);

            frameId = null;
            focusInterval = null;
            lastFrameTime = null;
        }

        function stopAudio() {
            audioRequest++;
            stopAmbient();
            stopBell();
        }

        function updatePhaseDots() {
            $("inhale-dot").dataset.active = String(
                state === "running" && phase === "inhale"
            );
            $("exhale-dot").dataset.active = String(
                state === "running" && phase === "exhale"
            );
        }

        function drawOrb() {
            if (reducedMotion()) {
                $("breathing-orb").style.transform = "scale(.85)";
                return;
            }

            if (state === "idle" || state === "complete") {
                $("breathing-orb").style.transform = "scale(.68)";
                return;
            }

            const progress = Math.min(1, phaseElapsed / pattern[phase]);
            const eased = (1 - Math.cos(Math.PI * progress)) / 2;
            const scale = phase === "inhale"
                ? .68 + .32 * eased
                : 1 - .32 * eased;

            $("breathing-orb").style.transform = `scale(${scale})`;
        }

        function showBreathingPhase() {
            const inhaling = phase === "inhale";
            const instruction = inhaling ? "Breathe in" : "Breathe out";

            $("breath-status").textContent = "Follow the rhythm";
            $("breath-instruction").textContent = instruction;
            $("breath-description").textContent = inhaling
                ? "Gently let the breath come in"
                : "Slowly let the breath go";

            $("breath-count").textContent = roundLimit > 0
                ? `Breath ${completedRounds + 1} of ${roundLimit}`
                : `${completedRounds} breaths completed`;

            $("breath-announcement").textContent = instruction;
            updatePhaseDots();
        }

        function updateControls() {
            const locked = state === "running" || state === "paused";

            $("breathing-pattern").disabled = locked;
            $("breathing-rounds").disabled = locked;
            $("focus-duration").disabled = locked;

            presetButtons.forEach(button => {
                button.disabled = locked;
                button.setAttribute(
                    "aria-pressed",
                    String(Number(button.dataset.minutes) === focusTotal / 60000)
                );
            });

            modeButtons.forEach(button => {
                button.setAttribute(
                    "aria-pressed",
                    String(button.dataset.mode === mode)
                );
            });

            $("start-button").textContent = state === "running"
                ? "Pause"
                : state === "paused"
                    ? "Resume"
                    : state === "complete"
                        ? "Start again"
                        : mode === "meditate"
                            ? "Start breathing"
                            : "Start focus session";
        }

        function renderFocus() {
            const seconds = Math.ceil(focusRemaining / 1000);
            const minutes = String(Math.floor(seconds / 60)).padStart(2, "0");
            const remainder = String(seconds % 60).padStart(2, "0");
            const formatted = `${minutes}:${remainder}`;
            const progress = Math.max(0, Math.min(1, focusRemaining / focusTotal));

            $("focus-time").textContent = formatted;
            $("focus-ring").style.strokeDashoffset = String(
                circumference * (1 - progress)
            );

            $("focus-status").textContent = {
                idle: "Ready when you are",
                running: "Stay with one task",
                paused: "Take your time",
                complete: "Session complete"
            }[state];

            document.title = mode === "focus" && state === "running"
                ? `${formatted} - Focus | GIB`
                : "Breathe & Focus | GIB";
        }

        function finishSession() {
            stopLoops();
            stopAudio();
            state = "complete";

            $("breath-announcement").textContent = "";
            updateControls();

            if (mode === "meditate") {
                drawOrb();
                $("breath-status").textContent = "Exercise complete";
                $("breath-instruction").textContent = "Well done";
                $("breath-description").textContent = "Return to your natural breath";
                $("breath-count").textContent = `${completedRounds} breaths completed`;

                updatePhaseDots();
                setFeedback(
                    "Your breathing exercise is complete. Take a moment before moving on."
                );
            } else {
                focusRemaining = 0;
                renderFocus();
                setFeedback("Your focus session is complete. Take a short break.");
            }

            playBell();
        }

        function breathingFrame(now) {
            if (state !== "running" || mode !== "meditate") return;

            if (lastFrameTime === null) lastFrameTime = now;

            const delta = now - lastFrameTime;
            lastFrameTime = now;

            if (delta > 2000) {
                pauseSession(
                    "Exercise paused after an interruption. Resume when ready."
                );
                return;
            }

            phaseElapsed += delta;

            if (phaseElapsed >= pattern[phase]) {
                phaseElapsed -= pattern[phase];

                if (phase === "inhale") {
                    phase = "exhale";
                } else {
                    completedRounds++;

                    if (roundLimit > 0 && completedRounds >= roundLimit) {
                        finishSession();
                        return;
                    }

                    phase = "inhale";
                }

                showBreathingPhase();
            }

            drawOrb();
            frameId = requestAnimationFrame(breathingFrame);
        }

        function tickFocus() {
            if (state !== "running" || mode !== "focus") return;

            focusRemaining = Math.max(0, focusDeadline - Date.now());

            if (focusRemaining === 0) {
                finishSession();
            } else {
                renderFocus();
            }
        }

        function pauseSession(message = "Session paused.") {
            if (state !== "running") return;

            if (mode === "focus") {
                tickFocus();
                if (state !== "running") return;
            }

            stopLoops();
            stopAudio();
            state = "paused";
            updateControls();

            if (mode === "meditate") {
                $("breath-status").textContent = "Exercise paused";
                $("breath-instruction").textContent = "Breathe naturally";
                $("breath-description").textContent = "Resume whenever you're ready";
                updatePhaseDots();
            } else {
                renderFocus();
            }

            $("breath-announcement").textContent = "";
            setFeedback(message);
        }

        function resetSession(clearMessage = true) {
            stopLoops();
            stopAudio();

            state = "idle";
            phase = "inhale";
            phaseElapsed = 0;
            completedRounds = 0;
            focusRemaining = focusTotal;

            drawOrb();
            $("breath-status").textContent = "Ready when you are";
            $("breath-instruction").textContent = "Settle in";
            $("breath-description").textContent = "Let your shoulders relax";
            $("breath-count").textContent = "Go at your own pace";
            $("breath-announcement").textContent = "";

            updatePhaseDots();
            updateControls();
            renderFocus();

            if (clearMessage) setFeedback("");
        }

        function validateFocusDuration() {
            const input = $("focus-duration");

            if (!input.checkValidity()) {
                input.reportValidity();
                return false;
            }

            const minutes = Number(input.value);

            if (!Number.isInteger(minutes) || minutes < 1 || minutes > 180) {
                setFeedback("Choose a whole number between 1 and 180 minutes.");
                return false;
            }

            const nextTotal = minutes * 60000;

            if (nextTotal !== focusTotal) {
                focusTotal = nextTotal;
                focusRemaining = focusTotal;
            }

            return true;
        }

        function startSession() {
            if (state === "running") {
                pauseSession();
                return;
            }

            if (mode === "focus" && !validateFocusDuration()) return;

            const resuming = state === "paused";

            if (state === "complete") resetSession();

            stopBell();
            setFeedback("");
            state = "running";
            updateControls();

            void prepareAudio();

            if (mode === "meditate") {
                pattern = patterns[$("breathing-pattern").value];
                roundLimit = Number($("breathing-rounds").value);

                if (resuming) {
                    phase = "inhale";
                    phaseElapsed = 0;
                }

                lastFrameTime = null;
                showBreathingPhase();
                drawOrb();
                frameId = requestAnimationFrame(breathingFrame);
            } else {
                focusDeadline = Date.now() + focusRemaining;
                renderFocus();
                focusInterval = setInterval(tickFocus, 200);
            }
        }

        $("start-button").addEventListener("click", startSession);
        $("reset-button").addEventListener("click", () => resetSession());

        modeButtons.forEach(button => {
            button.addEventListener("click", () => {
                const nextMode = button.dataset.mode;
                if (mode === nextMode) return;

                const wasActive = state === "running" || state === "paused";

                resetSession();
                mode = nextMode;
                renderMode();

                if (wasActive) {
                    setFeedback("Previous session reset. Ready for a new start.");
                }
            });
        });

        $("breathing-pattern").addEventListener("change", () => {
            pattern = patterns[$("breathing-pattern").value];
            $("inhale-label").textContent = `Inhale ${pattern.inhale / 1000}s`;
            $("exhale-label").textContent = `Exhale ${pattern.exhale / 1000}s`;
            resetSession();
        });

        $("breathing-rounds").addEventListener("change", () => {
            roundLimit = Number($("breathing-rounds").value);
            resetSession();
        });

        $("focus-duration").addEventListener("change", () => {
            if (validateFocusDuration()) resetSession();
        });

        presetButtons.forEach(button => {
            button.addEventListener("click", () => {
                $("focus-duration").value = button.dataset.minutes;
                if (validateFocusDuration()) resetSession();
            });
        });

        $("ambient-sound").addEventListener("change", () => {
            audioRequest++;
            stopAmbient();

            if (state === "running") void prepareAudio();
        });

        $("volume").addEventListener("input", () => {
            $("volume-value").textContent = `${$("volume").value}%`;

            if (masterGain && audioContext) {
                const now = audioContext.currentTime;
                masterGain.gain.cancelScheduledValues(now);
                masterGain.gain.setTargetAtTime(volume(), now, .04);
            }
        });

        $("completion-bell").addEventListener("change", () => {
            if (!$("completion-bell").checked) {
                stopBell();
            } else if (state === "running") {
                void prepareAudio();
            }
        });

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) {
                if (mode === "meditate" && state === "running") {
                    pauseSession(
                        "Breathing paused while you were away. Resume when you're ready."
                    );
                }
            } else if (mode === "focus") {
                tickFocus();
            }
        });

        window.addEventListener("pagehide", () => {
            if (state === "running") {
                pauseSession("Session paused while the page was away.");
            }
            stopAudio();
        });

        motionPreference.addEventListener("change", drawOrb);

        const settingsObserver = new MutationObserver(() => drawOrb());
        settingsObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ["class"]
        });

        resetSession();
        renderMode();
    })();
</script>

</body>
</html>
