<?php    session_start();   ?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FitAgenda | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
    <script src="../javascript/theme.js"></script>
    <link rel="stylesheet" href="../css/theme.css">

    <style>
        .fitagenda-page {
            background: #f7f5f0;
            color: #24211d;
        }

        .agenda-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(2rem, 5vw, 4rem) 1rem;
            background: linear-gradient(115deg, #f4c84b 0%, #f6dc91 52%, #f7f5f0 100%) !important;
        }

        .agenda-hero::after {
            position: absolute;
            z-index: -1;
            content: "";
            width: 34rem;
            height: 34rem;
            right: max(-8rem, calc((100vw - 80rem) / 2));
            top: -25rem;
            border: 1px solid rgb(94 65 14 / 16%);
            border-radius: 50%;
            box-shadow: 0 0 0 3rem rgb(94 65 14 / 5%), 0 0 0 7rem rgb(94 65 14 / 4%);
        }

        .agenda-hero-content {
            position: relative;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none;
            padding: 0 !important;
        }

        .agenda-hero-content #plan-heading {
            margin-top: .35rem;
            font-size: clamp(2rem, 4vw, 3.25rem);
            line-height: 1.05;
            letter-spacing: -.04em;
        }

        .agenda-hero-content > div:first-child > p:first-child {
            text-transform: uppercase;
            letter-spacing: .2em;
            font-size: .72rem;
            font-weight: 700;
        }

        .agenda-hero-content > div:last-child {
            gap: 0 !important;
            border-top: 1px solid rgb(94 65 14 / 24%);
        }

        .agenda-hero-content > div:last-child article {
            min-height: 6.5rem;
            padding: 1rem 1.25rem;
            border-radius: 0 !important;
            border-right: 1px solid rgb(94 65 14 / 20%);
            background: transparent !important;
        }

        .agenda-hero-content > div:last-child article:last-child {
            border-right: 0;
        }

        .agenda-content {
            width: min(100%, 88rem);
            padding-top: 2rem;
            padding-bottom: 4rem;
        }

        .fitagenda-page [role="tablist"] {
            gap: 1.5rem;
            border-bottom: 1px solid #d8d2c5;
        }

        .fitagenda-page [role="tab"] {
            position: relative;
            border-radius: 0 !important;
            padding: .75rem .1rem !important;
        }

        .fitagenda-page [role="tab"][aria-selected="true"] {
            color: #8b5e06;
            background: transparent !important;
        }

        .fitagenda-page [role="tab"][aria-selected="true"]::after {
            position: absolute;
            right: 0;
            bottom: -1px;
            left: 0;
            height: 3px;
            content: "";
            background: #c68c14;
        }

        .fitagenda-page #calendar {
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            padding: .75rem 0 !important;
        }

        .fitagenda-page #calendar-heading {
            font-size: 1.4rem;
            letter-spacing: -.025em;
        }

        .fitagenda-page .calendar-weekdays,
        .fitagenda-page #calendar-days {
            display: grid;
            width: 100%;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: .5rem;
        }

        .fitagenda-page #calendar-days button {
            width: 100%;
            max-width: none;
            justify-self: stretch;
            aspect-ratio: 1;
            border: 1px solid #e4dfd4 !important;
            border-radius: 0 !important;
            background: #efede7 !important;
            color: #38332b;
            font-size: clamp(.95rem, 1.15vw, 1.1rem);
            font-weight: 500;
        }

        @media (min-width: 1024px) {
            .fitagenda-page #calendar-panel > div {
                grid-template-columns: minmax(0, 2.2fr) minmax(18rem, 1fr);
                gap: 2.5rem;
            }

            .fitagenda-page #calendar {
                grid-column: span 1;
            }
        }

        .fitagenda-page #calendar-days button:hover {
            border-color: #c69a37 !important;
            background: #e8d7a7 !important;
        }

        .fitagenda-page #calendar-days button[aria-pressed="true"] {
            color: #fff !important;
            border-color: #312b24 !important;
            background: #312b24 !important;
            box-shadow: inset 0 -3px 0 #d8aa43;
        }

        .fitagenda-page #summary {
            border: 0 !important;
            border-radius: .25rem !important;
            background: #2a252f !important;
            padding: 1.4rem !important;
            color: #fff !important;
        }

        .fitagenda-page #summary dt {
            color: #c9c1ce !important;
        }

        .fitagenda-page #summary button {
            background: #f0c75e !important;
            color: #28211b !important;
        }

        .fitagenda-page #upcoming,
        .fitagenda-page [aria-labelledby="quick-actions-heading"] {
            border: 0 !important;
            border-top: 1px solid #d8d2c5 !important;
            border-radius: 0 !important;
            background: transparent !important;
            padding: 1.25rem 0 !important;
        }

        .fitagenda-page #upcoming li {
            border-left: 2px solid #d4a12d;
            border-radius: 0 !important;
            background: transparent !important;
            padding: .25rem 0 .25rem .9rem !important;
        }

        .fitagenda-page [data-open-tab] {
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            padding-inline: 0 !important;
            text-align: left !important;
            text-decoration: underline;
            text-decoration-color: #c8b98d;
            text-underline-offset: .25rem;
        }

        .fitagenda-page #exercises-panel > div,
        .fitagenda-page #schedule-panel > div,
        .fitagenda-page #reminders-panel > div {
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            padding: 1rem 0 !important;
        }

        .fitagenda-page #exercise-library-list article {
            border: 0 !important;
            border-top: 2px solid #d7a631;
            border-radius: 0 !important;
            background: #efede7 !important;
            padding: 1.25rem !important;
        }

        .fitagenda-page #exercise-library-list article h3 {
            font-size: 1.15rem;
            letter-spacing: -.02em;
        }

        .fitagenda-page #reminders-panel article {
            border-radius: 0 !important;
            border-bottom: 1px solid #d8d2c5;
            background: transparent !important;
            padding: 1rem 0 !important;
        }

        .fitagenda-page #create-exercise-form {
            border-left: 3px solid #d7a631 !important;
            border-radius: 0 !important;
        }

        @media (prefers-color-scheme: dark) {
            .fitagenda-page {
                background: #17151a;
                color: #f4f0e8;
            }

            .fitagenda-page main {
                background: #17151a !important;
            }

            .agenda-hero {
                background: linear-gradient(115deg, #30251a 0%, #28212a 58%, #17151a 100%) !important;
                color: #f7f0e5;
            }

            .agenda-hero-content > div:last-child {
                border-color: rgb(255 255 255 / 18%);
            }

            .agenda-hero-content > div:last-child article {
                border-color: rgb(255 255 255 / 15%);
            }

            .fitagenda-page [role="tablist"],
            .fitagenda-page #upcoming,
            .fitagenda-page [aria-labelledby="quick-actions-heading"],
            .fitagenda-page #reminders-panel article {
                border-color: #403a40 !important;
            }

            .fitagenda-page [role="tab"][aria-selected="true"] {
                color: #f4cd70;
            }

            .fitagenda-page [role="tablist"] {
                border-color: #403a40;
            }

            .fitagenda-page #calendar-heading,
            .fitagenda-page #calendar-month {
                color: #f4f0e8;
            }

            .fitagenda-page #calendar-days button:hover {
                border-color: #927442 !important;
                background: #39323d !important;
            }

            .fitagenda-page #calendar-days button {
                color: #e7e0e9;
            }

            .fitagenda-page #calendar-days button:not([aria-pressed="true"]):not(.bg-neutral-50) {
                background: #29252e !important;
            }

            .fitagenda-page #calendar-days button.bg-neutral-50 {
                color: #827a87 !important;
                border-color: #38323d !important;
                background: #211e26 !important;
            }

            .fitagenda-page #calendar-days button[aria-pressed="true"] {
                color: #211b12 !important;
                border-color: #f0c75e !important;
                background: #f0c75e !important;
            }

            .fitagenda-page #upcoming li {
                color: #f4f0e8;
            }

            .fitagenda-page #upcoming li p:last-child,
            .fitagenda-page #upcoming li p.text-sm {
                color: #c9c1ce !important;
            }

            .fitagenda-page #exercises-panel,
            .fitagenda-page #schedule-panel,
            .fitagenda-page #reminders-panel {
                color: #f4f0e8;
            }

            .fitagenda-page #exercises-panel p.text-sm,
            .fitagenda-page #schedule-panel p.text-sm,
            .fitagenda-page #reminders-panel p.text-sm {
                color: #c9c1ce !important;
            }

            .fitagenda-page #exercise-library-list article {
                background: #242128 !important;
                color: #f4f0e8;
            }

            .fitagenda-page #reminders-panel article {
                color: #f4f0e8;
            }

            .fitagenda-page input,
            .fitagenda-page select,
            .fitagenda-page textarea {
                border-color: #514958 !important;
                background: #24202a !important;
                color: #f4f0e8 !important;
            }

            .fitagenda-page #create-exercise-form {
                border-color: #514958 !important;
                border-left-color: #d7a631 !important;
                background: #211e25 !important;
            }

            .fitagenda-page #create-exercise-message {
                color: #fca5a5;
            }

            .fitagenda-page [data-open-tab] {
                color: #e9c66d;
                text-decoration-color: #8e7541;
            }

            .fitagenda-page #schedule-panel button.bg-neutral-800,
            .fitagenda-page #exercises-panel button.bg-neutral-800,
            .fitagenda-page #reminders-panel button.bg-neutral-800 {
                background: #e5bc57 !important;
                color: #241d14 !important;
            }
        }

        @media (max-width: 640px) {
            .agenda-hero-content > div:last-child article {
                padding-inline: .6rem;
            }

            .fitagenda-page .calendar-weekdays,
            .fitagenda-page #calendar-days {
                gap: .25rem;
            }

            .fitagenda-page #calendar-days button {
                font-size: .95rem;
            }
        }
    </style>
</head>
<body class="fitagenda-page flex min-h-screen flex-col bg-white text-neutral-800 transition-colors duration-300 dark:bg-gray-900 dark:text-gray-100">
<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<main class="flex flex-1 flex-col bg-white dark:bg-gray-900">
    <section
            class="agenda-hero bg-amber-50 px-4 py-8 sm:px-6 lg:px-8 dark:bg-violet-950"
            aria-labelledby="plan-heading"
    >
    <div class="agenda-hero-content mx-auto max-w-6xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm text-neutral-600 dark:text-gray-300">Overzicht</p>
                    <h1 id="plan-heading" class="font-semibold">Het plan van vandaag</h1>
                </div>
                <a href="#calendar" class="inline-flex items-center gap-2 text-sm hover:underline">
                    <span aria-hidden="true">&darr;</span>
                    Bekijk volledige agenda
                </a>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Vandaag</p>
                    <p id="today-weekday" class="font-semibold"></p>
                    <p id="today-date" class="mt-1 text-sm"></p>
                </article>
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Trainingsreeks</p>
                    <p class="font-semibold">12 dagen</p>
                    <p class="mt-1 text-sm">Houd het vol!</p>
                </article>
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Volgende oefening</p>
                    <p class="font-semibold">Kniebuigingen</p>
                    <p class="mt-1 text-sm">3 sets · 12 herhalingen</p>
                </article>
            </div>
        </div>
    </section>

    <section class="agenda-content mx-auto w-full max-w-7xl flex-1 px-4 py-7 sm:px-6 lg:px-8" aria-label="FitAgenda">
        <div class="mb-6 flex flex-wrap gap-1" role="tablist" aria-label="Onderdelen van FitAgenda">
            <button id="calendar-tab" type="button" role="tab" aria-selected="true" aria-controls="calendar-panel" tabindex="0" class="rounded-lg bg-neutral-100 px-3 py-2 text-sm font-medium dark:bg-gray-700">Agenda</button>
            <button id="exercises-tab" type="button" role="tab" aria-selected="false" aria-controls="exercises-panel" tabindex="-1" class="rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700">Oefeningen</button>
            <button id="schedule-tab" type="button" role="tab" aria-selected="false" aria-controls="schedule-panel" tabindex="-1" class="rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700">Oefening plannen</button>
            <button id="reminders-tab" type="button" role="tab" aria-selected="false" aria-controls="reminders-panel" tabindex="-1" class="rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700">Herinneringen</button>
        </div>

        <section id="calendar-panel" role="tabpanel" aria-labelledby="calendar-tab" tabindex="0">
            <div class="grid items-start gap-5 lg:grid-cols-3">
            <section id="calendar" class="rounded-lg border border-neutral-200 bg-white p-4 sm:p-6 lg:col-span-2 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="calendar-heading">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 id="calendar-heading" class="font-semibold">Agenda</h2>
                        <p id="calendar-month" class="text-neutral-600 dark:text-gray-300" aria-live="polite"></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button id="previous-month" type="button" class="rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Vorige</button>
                        <button id="today-button" type="button" class="rounded-lg bg-neutral-800 px-3 py-1.5 text-sm text-white hover:bg-neutral-700">Vandaag</button>
                        <button id="next-month" type="button" class="rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Volgende</button>
                    </div>
                </div>
                <div class="calendar-weekdays grid grid-cols-7 gap-2 text-center text-sm text-neutral-600 dark:text-gray-300" aria-hidden="true">
                    <span class="py-1">Ma</span>
                    <span class="py-1">Di</span>
                    <span class="py-1">Wo</span>
                    <span class="py-1">Do</span>
                    <span class="py-1">Vr</span>
                    <span class="py-1">Za</span>
                    <span class="py-1">Zo</span>
                </div>
                <div id="calendar-days" class="mt-2 grid grid-cols-7 gap-2" role="group" aria-label="Kies een datum"></div>
            </section>

            <aside class="space-y-4">
                <section id="summary" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="mb-3 font-semibold">Samenvatting van vandaag</h2>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Afgerond</dt><dd class="font-semibold">1 / 3</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Volgende herinnering</dt><dd class="font-semibold">18:30</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Calorieën</dt><dd class="font-semibold">420</dd></div>
                    </dl>
                    <button type="button" class="mt-4 w-full rounded-lg bg-neutral-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-neutral-700">Training registreren</button>
                </section>

                <section id="upcoming" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="upcoming-heading">
                    <h2 id="upcoming-heading" class="mb-3 font-semibold">Binnenkort</h2>
                    <ul class="space-y-3">
                        <li class="rounded-lg bg-neutral-100 p-3 dark:bg-gray-700">
                            <p class="font-semibold">Dinsdag</p>
                            <p class="text-sm text-neutral-700 dark:text-gray-300">Opdrukken · 3 sets · 12 herhalingen</p>
                        </li>
                        <li class="rounded-lg bg-neutral-100 p-3 dark:bg-gray-700">
                            <p class="font-semibold">Woensdag</p>
                            <p class="text-sm text-neutral-700 dark:text-gray-300">Uitstappen · 3 sets · 12 herhalingen</p>
                        </li>
                        <li class="rounded-lg bg-neutral-100 p-3 dark:bg-gray-700">
                            <p class="font-semibold">Donderdag</p>
                            <p class="text-sm text-neutral-700 dark:text-gray-300">Plank · 3 sets · 45 sec.</p>
                        </li>
                    </ul>
                </section>

                <section class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="quick-actions-heading">
                    <h2 id="quick-actions-heading" class="mb-3 font-semibold">Snelle acties</h2>
                    <div class="space-y-2">
                        <button type="button" data-open-tab="schedule-tab" class="block w-full rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-center text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Oefening plannen</button>
                        <button type="button" data-open-tab="reminders-tab" class="block w-full rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-center text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Herinnering toevoegen</button>
                        <button type="button" data-open-tab="exercises-tab" class="block w-full rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-center text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Bekijk oefeningen</button>
                    </div>
                </section>
            </aside>
            </div>
        </section>

        <section id="exercises-panel" role="tabpanel" aria-labelledby="exercises-tab" tabindex="0" hidden>
            <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Oefeningen</h2>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Bekijk oefeningen om aan je trainingsschema toe te voegen.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button id="show-create-exercise" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-neutral-100 dark:border-gray-600 dark:hover:bg-gray-700">Oefening aanmaken</button>
                        <button type="button" data-open-tab="schedule-tab" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Oefening plannen</button>
                    </div>
                </div>
                <form id="create-exercise-form" class="mb-6 space-y-4 rounded-lg border border-neutral-200 bg-neutral-50 p-4 sm:p-5 dark:border-gray-600 dark:bg-gray-700" hidden>
                    <div>
                        <h3 class="font-semibold">Eigen oefening aanmaken</h3>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Voeg een oefening toe die nog niet in de lijst staat. Eigen oefeningen worden nog niet opgeslagen en verdwijnen zodra je de pagina verlaat.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="custom-exercise-name" class="mb-1 block text-sm font-medium">Naam van de oefening</label>
                            <input id="custom-exercise-name" name="name" type="text" maxlength="100" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="bijv. Bergbeklimmers">
                        </div>
                        <div>
                            <label for="custom-exercise-category" class="mb-1 block text-sm font-medium">Categorie</label>
                            <select id="custom-exercise-category" name="category" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                <option>Bovenlichaam</option>
                                <option>Onderlichaam</option>
                                <option>Buikspieren</option>
                                <option>Cardio</option>
                                <option>Lenigheid</option>
                                <option>Overig</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="custom-exercise-description" class="mb-1 block text-sm font-medium">Beschrijving <span class="font-normal text-neutral-500 dark:text-gray-400">(optioneel)</span></label>
                        <textarea id="custom-exercise-description" name="description" rows="2" maxlength="300" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="Hoe voer je deze oefening uit?"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="custom-exercise-sets" class="mb-1 block text-sm font-medium">Sets</label>
                            <input id="custom-exercise-sets" name="sets" type="number" min="1" max="100" value="3" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="custom-exercise-target" class="mb-1 block text-sm font-medium">Herhalingen of duur</label>
                            <input id="custom-exercise-target" name="target" type="text" maxlength="40" value="12 herhalingen" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="bijv. 12 herhalingen of 30 sec.">
                        </div>
                    </div>
                    <p id="create-exercise-message" class="text-sm text-red-700" role="alert" hidden></p>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Toevoegen aan oefeningen</button>
                        <button id="cancel-create-exercise" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600">Annuleren</button>
                    </div>
                </form>
                <p id="exercise-library-message" class="mb-4 text-sm text-green-800 dark:text-green-300" role="status" aria-live="polite"></p>
                <div id="exercise-library-list" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Bovenlichaam</p>
                        <h3 class="font-semibold">Opdrukken</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Een oefening met je eigen lichaamsgewicht voor je borst, schouders en armen.</p>
                        <p class="mt-3 text-sm">3 sets · 12 herhalingen</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Onderlichaam</p>
                        <h3 class="font-semibold">Kniebuigingen</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Een eenvoudige krachtoefening voor je benen en billen.</p>
                        <p class="mt-3 text-sm">3 sets · 12 herhalingen</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Buikspieren</p>
                        <h3 class="font-semibold">Plank</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Houd deze houding vast om je romp- en buikspieren te trainen.</p>
                        <p class="mt-3 text-sm">3 sets · 45 sec.</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Onderlichaam</p>
                        <h3 class="font-semibold">Uitstappen</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Een oefening op één been voor je balans en beenkracht.</p>
                        <p class="mt-3 text-sm">3 sets · 12 herhalingen</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Bovenlichaam</p>
                        <h3 class="font-semibold">Roeien met dumbbells</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Een trekoefening om je rug en armen sterker te maken.</p>
                        <p class="mt-3 text-sm">3 sets · 10 herhalingen</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Cardio</p>
                        <h3 class="font-semibold">Spreidsprongen</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Een oefening voor je hele lichaam die je hartslag verhoogt.</p>
                        <p class="mt-3 text-sm">3 sets · 30 sec.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="schedule-panel" role="tabpanel" aria-labelledby="schedule-tab" tabindex="0" hidden>
            <div class="mx-auto max-w-2xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <h2 class="text-lg font-semibold">Oefening plannen</h2>
                <p class="mb-5 text-sm text-neutral-600 dark:text-gray-300">Voeg een training toe aan je schema. Het opslaan van de planning wordt later gekoppeld.</p>
                <form class="space-y-4" onsubmit="return false;">
                    <div>
                        <label for="exercise-choice" class="mb-1 block text-sm font-medium">Oefening</label>
                        <select id="exercise-choice" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            <option>Opdrukken</option>
                            <option>Kniebuigingen</option>
                            <option>Plank</option>
                            <option>Uitstappen</option>
                            <option>Roeien met dumbbells</option>
                            <option>Spreidsprongen</option>
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-date" class="mb-1 block text-sm font-medium">Datum</label>
                            <input id="exercise-date" type="date" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-time" class="mb-1 block text-sm font-medium">Tijd</label>
                            <input id="exercise-time" type="time" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-sets" class="mb-1 block text-sm font-medium">Sets</label>
                            <input id="exercise-sets" type="number" min="1" value="3" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-reps" class="mb-1 block text-sm font-medium">Herhalingen of duur</label>
                            <input id="exercise-reps" type="text" value="12 herhalingen" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="button" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Opslaan in agenda</button>
                        <button type="button" data-open-tab="calendar-tab" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-neutral-100 dark:border-gray-600 dark:hover:bg-gray-700">Terug naar agenda</button>
                    </div>
                </form>
            </div>
        </section>

        <section id="reminders-panel" role="tabpanel" aria-labelledby="reminders-tab" tabindex="0" hidden>
            <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Herinneringen</h2>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Houd je trainingen bij met een herinnering.</p>
                    </div>
                    <button type="button" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Herinnering toevoegen</button>
                </div>
                <div class="space-y-3">
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <div>
                            <h3 class="font-semibold">Ochtendtraining</h3>
                            <p class="text-sm text-neutral-600 dark:text-gray-300">Elke werkdag · 06:30</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium dark:text-gray-900">Actief</span>
                    </article>
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <div>
                            <h3 class="font-semibold">Avondstretch</h3>
                            <p class="text-sm text-neutral-600 dark:text-gray-300">Elke dag · 20:00</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium dark:text-gray-900">Actief</span>
                    </article>
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <div>
                            <h3 class="font-semibold">Wekelijkse activiteitscheck</h3>
                            <p class="text-sm text-neutral-600 dark:text-gray-300">Elke zondag · 17:00</p>
                        </div>
                        <span class="rounded-full bg-neutral-200 px-3 py-1 text-xs font-medium text-neutral-600 dark:bg-gray-600 dark:text-gray-200">Gepauzeerd</span>
                    </article>
                </div>
            </div>
        </section>
    </section>
</main>

<div class="w-full shrink-0">
    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</div>
<script>
    (() => {
        const tabs = Array.from(document.querySelectorAll('[role="tab"]'));
        const tabPanels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));

        function activateTab(tab, moveFocus = false) {
            tabs.forEach((candidate, index) => {
                const isActive = candidate === tab;
                candidate.setAttribute('aria-selected', String(isActive));
                candidate.tabIndex = isActive ? 0 : -1;
                candidate.className = isActive
                    ? 'rounded-lg bg-neutral-100 px-3 py-2 text-sm font-medium dark:bg-gray-700'
                    : 'rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700';
                tabPanels[index].hidden = !isActive;
            });

            if (moveFocus) {
                tab.focus();
            }
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab));
            tab.addEventListener('keydown', (event) => {
                let nextIndex;
                if (event.key === 'ArrowRight') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (event.key === 'ArrowLeft') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = tabs.length - 1;
                } else {
                    return;
                }

                event.preventDefault();
                activateTab(tabs[nextIndex], true);
            });
        });

        document.querySelectorAll('[data-open-tab]').forEach((button) => {
            button.addEventListener('click', () => {
                const tab = document.getElementById(button.dataset.openTab);
                if (tab) {
                    activateTab(tab);
                }
            });
        });

        const createExerciseForm = document.getElementById('create-exercise-form');
        const exerciseLibrary = document.getElementById('exercise-library-list');
        const exerciseChoice = document.getElementById('exercise-choice');
        const createExerciseMessage = document.getElementById('create-exercise-message');
        const exerciseLibraryMessage = document.getElementById('exercise-library-message');

        document.getElementById('show-create-exercise').addEventListener('click', () => {
            createExerciseForm.hidden = false;
            exerciseLibraryMessage.textContent = '';
            document.getElementById('custom-exercise-name').focus();
        });

        document.getElementById('cancel-create-exercise').addEventListener('click', () => {
            createExerciseForm.hidden = true;
            createExerciseMessage.hidden = true;
            createExerciseForm.reset();
        });

        createExerciseForm.addEventListener('submit', (event) => {
            event.preventDefault();
            createExerciseMessage.hidden = true;

            const formData = new FormData(createExerciseForm);
            const name = formData.get('name').trim();
            const category = formData.get('category');
            const description = formData.get('description').trim();
            const sets = formData.get('sets');
            const target = formData.get('target').trim();
            const duplicate = Array.from(exerciseChoice.options)
                .some((option) => option.value.toLocaleLowerCase() === name.toLocaleLowerCase());

            if (duplicate) {
                createExerciseMessage.textContent = 'Er staat al een oefening met deze naam in de lijst.';
                createExerciseMessage.hidden = false;
                document.getElementById('custom-exercise-name').focus();
                return;
            }

            const card = document.createElement('article');
            card.className = 'rounded-lg bg-neutral-100 p-4 dark:bg-gray-700';

            const categoryLabel = document.createElement('p');
            categoryLabel.className = 'mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300';
            categoryLabel.textContent = category;

            const title = document.createElement('h3');
            title.className = 'font-semibold';
            title.textContent = name;

            const descriptionText = document.createElement('p');
            descriptionText.className = 'mt-2 text-sm text-neutral-600 dark:text-gray-300';
            descriptionText.textContent = description || 'Eigen oefening';

            const targetText = document.createElement('p');
            targetText.className = 'mt-3 text-sm';
            targetText.textContent = `${sets} sets · ${target}`;

            card.append(categoryLabel, title, descriptionText, targetText);
            exerciseLibrary.append(card);

            const option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            exerciseChoice.append(option);
            exerciseChoice.value = name;
            document.getElementById('exercise-sets').value = sets;
            document.getElementById('exercise-reps').value = target;

            createExerciseForm.reset();
            createExerciseForm.hidden = true;
            exerciseLibraryMessage.textContent = `${name} is toegevoegd aan je oefeningen.`;
        });

        const calendarMonth = document.getElementById('calendar-month');
        const calendarDays = document.getElementById('calendar-days');
        const today = new Date();
        const selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        let displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);

        const formatDate = (date, options) => new Intl.DateTimeFormat('nl-NL', options).format(date);

        function renderCalendar() {
            calendarMonth.textContent = formatDate(displayedMonth, { month: 'long', year: 'numeric' });
            calendarDays.replaceChildren();

            const firstDay = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth(), 1);
            const daysInMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + 1, 0).getDate();
            const mondayOffset = (firstDay.getDay() + 6) % 7;
            const cellCount = Math.ceil((mondayOffset + daysInMonth) / 7) * 7;

            for (let index = 0; index < cellCount; index += 1) {
                const date = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth(), index - mondayOffset + 1);
                const dayButton = document.createElement('button');
                const isSelected = date.toDateString() === selectedDate.toDateString();
                const isCurrentMonth = date.getMonth() === displayedMonth.getMonth();
                const isToday = date.toDateString() === today.toDateString();

                dayButton.type = 'button';
                dayButton.textContent = String(date.getDate());
                dayButton.setAttribute('aria-label', formatDate(date, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' }));
                dayButton.setAttribute('aria-pressed', String(isSelected));
                dayButton.className = 'flex aspect-square items-center justify-center rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400 dark:focus:ring-amber-300 ';
                dayButton.className += isSelected
                    ? 'bg-amber-200 font-semibold text-neutral-900 dark:bg-violet-800 dark:text-white'
                    : isCurrentMonth
                        ? 'bg-neutral-100 hover:bg-neutral-200 dark:bg-gray-700 dark:hover:bg-gray-600'
                        : 'bg-neutral-50 text-neutral-400 hover:bg-neutral-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:bg-gray-700';
                if (isToday && !isSelected) {
                    dayButton.className += ' ring-1 ring-amber-400';
                }
                dayButton.addEventListener('click', () => {
                    selectedDate.setTime(date.getTime());
                    renderCalendar();
                });
                calendarDays.append(dayButton);
            }
        }

        document.getElementById('today-weekday').textContent = formatDate(today, { weekday: 'long' });
        document.getElementById('today-date').textContent = formatDate(today, { day: 'numeric', month: 'short' });

        document.getElementById('previous-month').addEventListener('click', () => {
            displayedMonth.setMonth(displayedMonth.getMonth() - 1);
            renderCalendar();
        });
        document.getElementById('next-month').addEventListener('click', () => {
            displayedMonth.setMonth(displayedMonth.getMonth() + 1);
            renderCalendar();
        });
        document.getElementById('today-button').addEventListener('click', () => {
            selectedDate.setTime(today.getTime());
            displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            renderCalendar();
        });

        renderCalendar();
    })();
</script>
</body>
</html>
