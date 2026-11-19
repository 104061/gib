<!doctype html>
<html lang="nl" data-logged-in="<?php echo !empty($_SESSION['loggedIn']) ? '1' : '0'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackCal | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
    <script src="../javascript/theme.js"></script>


    <style>

        .trackcal-page {
            --tc-bg: #fffbeb;
            --tc-text: #292524;
            --tc-surface: #ffffff;
            --tc-border: #fde68a;
            --tc-muted: #78716c;
            --tc-subtle: #fef3c7;
            --tc-accent: #b45309;
            --tc-accent-light: #f59e0b;
            --tc-shadow: 0 18px 45px rgb(146 64 14 / 8%);

            background: var(--tc-bg);
            color: var(--tc-text);
            transition: background .2s ease, color .2s ease;
        }

        /* Dark theme */

        .dark .trackcal-page,
        .trackcal-page.dark {
            --tc-bg: #17141b;
            --tc-text: #f4eff8;
            --tc-surface: #24202a;
            --tc-border: #403847;
            --tc-muted: #aaa1b3;
            --tc-subtle: #39323f;
            --tc-accent: #d4b3f0;
            --tc-accent-light: #b18bd5;
            --tc-shadow: none;
        }

        /* ========================================
           HERO
        ======================================== */

        .trackcal-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(3rem, 7vw, 5rem)
            max(1rem, calc((100vw - 72rem) / 2));
            color: #451a03;
            background: linear-gradient(
                    112deg,
                    #fffbeb 0%,
                    #fef3c7 56%,
                    #fde68a 100%
            );
        }

        .trackcal-hero::before,
        .trackcal-hero::after {
            position: absolute;
            z-index: -1;
            content: "";
            border: 1px solid rgb(69 26 3 / 15%);
            border-radius: 50%;
        }

        .trackcal-hero::before {
            width: 34rem;
            height: 34rem;
            top: -24rem;
            right: 12%;
            box-shadow:
                    0 0 0 3rem rgb(69 26 3 / 6%),
                    0 0 0 7rem rgb(69 26 3 / 4%);
        }

        .trackcal-hero::after {
            width: 15rem;
            height: 15rem;
            right: -3rem;
            bottom: -11rem;
            background: rgb(69 26 3 / 7%);
        }

        .trackcal-hero-content {
            position: relative;
            display: flex;
            width: 100%;
            max-width: 72rem;
            margin-inline: auto;
            align-items: end;
            justify-content: space-between;
            gap: 1.5rem;
        }

        .trackcal-hero h1 {
            margin: .35rem 0;
            font-size: clamp(2.25rem, 5vw, 3.75rem);
            line-height: 1;
            letter-spacing: -.045em;
        }

        .trackcal-hero p {
            color: rgb(69 26 3 / 76%);
        }

        .dark .trackcal-hero {
            color: #fff;
            background: linear-gradient(
                    112deg,
                    #251c46 0%,
                    #542b84 56%,
                    #8048b9 100%
            );
        }

        .dark .trackcal-hero::before,
        .dark .trackcal-hero::after {
            border-color: rgb(255 255 255 / 15%);
        }

        .dark .trackcal-hero::before {
            box-shadow:
                    0 0 0 3rem rgb(255 255 255 / 4%),
                    0 0 0 7rem rgb(255 255 255 / 3%);
        }

        .dark .trackcal-hero::after {
            background: rgb(255 255 255 / 7%);
        }

        .dark .trackcal-hero p {
            color: rgb(255 255 255 / 76%);
        }

        .trackcal-hero-content > div:first-child > p:first-child {
            letter-spacing: .22em;
        }

        /* ========================================
           DATE NAVIGATION
        ======================================== */

        .trackcal-date-nav {
            flex-shrink: 0;
            border: 1px solid rgb(180 83 9 / 22%) !important;
            background: rgb(255 255 255 / 70%) !important;
            backdrop-filter: blur(12px);
        }

        .trackcal-date-nav button {
            color: #78350f !important;
        }

        .trackcal-date-nav button:hover {
            background: rgb(255 255 255 / 90%) !important;
        }

        .trackcal-date-nav #today-button {
            color: #fff !important;
            background: #b45309 !important;
        }

        .dark .trackcal-date-nav {
            border-color: rgb(255 255 255 / 24%) !important;
            background: rgb(255 255 255 / 10%) !important;
        }

        .dark .trackcal-date-nav button {
            color: #fff !important;
        }

        .dark .trackcal-date-nav button:hover {
            background: rgb(255 255 255 / 14%) !important;
        }

        .dark .trackcal-date-nav #today-button {
            color: #2f1d47 !important;
            background: #f4cb75 !important;
        }

        /* ========================================
           SUMMARY
        ======================================== */

        .trackcal-summary {
            border: 0 !important;
            border-left: 4px solid var(--tc-accent-light) !important;
            border-radius: 0 1.5rem 1.5rem 0 !important;
            background: var(--tc-surface) !important;
            box-shadow: var(--tc-shadow) !important;
        }

        .trackcal-summary #calorie-total {
            color: var(--tc-accent);
            font-size: clamp(3.25rem, 7vw, 5rem);
            line-height: .95;
            letter-spacing: -.06em;
        }

        .trackcal-summary > div:last-child > div {
            border-left: 2px solid var(--tc-border);
            padding-left: .75rem;
        }

        .trackcal-summary > div:last-child > div:nth-child(2) {
            border-color: #e7d8a7;
        }

        .trackcal-summary > div:last-child > div:nth-child(3) {
            border-color: #c8d9d6;
        }

        /* ========================================
           MEALS
        ======================================== */

        .trackcal-meal {
            overflow: visible !important;
            border: 0 !important;
            border-top: 1px solid var(--tc-border) !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .trackcal-meal-heading {
            padding-inline: 0 !important;
            border: 0 !important;
        }

        .trackcal-meal-list {
            border-color: var(--tc-border) !important;
        }

        .trackcal-meal-row {
            padding-inline: 0 !important;
        }

        /* ========================================
           SIDEBAR
        ======================================== */

        .trackcal-side-section {
            border-top: 1px solid var(--tc-border);
            padding-top: 1.25rem;
        }

        .trackcal-week {
            padding: 1.25rem 0;
            border-top: 1px solid var(--tc-border);
            border-bottom: 1px solid var(--tc-border);
        }

        .trackcal-reminder {
            border-left: 3px solid #d9a94e;
            padding: .25rem 0 .25rem 1rem;
        }

        /* ========================================
           PROGRESS
        ======================================== */

        .trackcal-progress {
            height: .6rem !important;
            background: var(--tc-subtle) !important;
        }

        .trackcal-progress-fill {
            background: linear-gradient(
                    90deg,
                    #d97706,
                    #92400e
            ) !important;
        }

        .dark .trackcal-progress-fill {
            background: linear-gradient(
                    90deg,
                    #7450a4,
                    #d6a749
            ) !important;
        }

        /* ========================================
           CHART
        ======================================== */

        .trackcal-chart-column {
            min-width: 0;
        }

        .trackcal-chart-bar {
            min-height: .2rem;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 640px) {
            .trackcal-hero {
                padding-top: 3rem;
                padding-bottom: 3rem;
            }

            .trackcal-hero-content {
                align-items: stretch;
                flex-direction: column;
            }

            .trackcal-date-nav {
                align-self: flex-start;
                max-width: 100%;
                gap: 0 !important;
            }
        }
    </style>   <link rel="stylesheet" href="../css/theme.css">
</head>
<body class="trackcal-page flex min-h-screen flex-col bg-amber-50 text-stone-800 dark:bg-gray-900 dark:text-gray-100">
<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<main class="w-full flex-1">
    <header class="trackcal-hero">
        <div class="trackcal-hero-content">
            <div>
                <p class="text-sm font-semibold uppercase">TrackCal</p>
                <h1 class="font-bold">Mijn eetdagboek</h1>
                <p class="mt-3 text-sm sm:text-base">Een helder overzicht van je dagelijkse voeding.</p>
            </div>
            <div class="trackcal-date-nav flex items-center gap-2 rounded-xl border border-amber-200 bg-white p-1.5 dark:border-gray-700 dark:bg-gray-800">
                <button id="previous-day" type="button" aria-label="Vorige dag" class="rounded-lg px-3 py-2 text-stone-600 hover:bg-amber-100 dark:text-gray-200 dark:hover:bg-gray-700">&larr;</button>
                <button id="date-button" type="button" class="min-w-36 rounded-lg px-3 py-2 text-sm font-semibold hover:bg-amber-100 dark:hover:bg-gray-700" aria-live="polite"></button>
                <button id="next-day" type="button" aria-label="Volgende dag" class="rounded-lg px-3 py-2 text-stone-600 hover:bg-amber-100 dark:text-gray-200 dark:hover:bg-gray-700">&rarr;</button>
                <button id="today-button" type="button" class="rounded-lg bg-amber-100 px-3 py-2 text-sm font-semibold text-amber-900 hover:bg-amber-200 dark:bg-violet-900 dark:text-violet-100 dark:hover:bg-violet-800">Vandaag</button>
            </div>
        </div>
    </header>

    <div class="mx-auto w-full max-w-6xl px-4 py-7 sm:px-6 lg:px-8">
    <p id="tracker-message" class="mb-5 text-sm text-amber-800 dark:text-violet-200" role="status" aria-live="polite"><?php echo htmlspecialchars($message ?? '', ENT_QUOTES, 'UTF-8'); ?></p>

    <div class="grid items-start gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            <section class="trackcal-summary rounded-2xl border border-amber-200 bg-white p-5 shadow-sm sm:p-6 dark:border-gray-700 dark:bg-gray-800" aria-labelledby="calories-heading">
                <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="calories-heading" class="text-lg font-semibold">Calorieën</h2>
                        <p class="mt-1 text-sm text-stone-500 dark:text-gray-400">Je dagelijkse energie-inname</p>
                    </div>
                    <span id="calorie-remaining" class="rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-900 dark:bg-violet-950 dark:text-violet-200"></span>
                </div>
                <div class="flex items-end gap-2">
                    <p id="calorie-total" class="text-4xl font-bold tracking-tight">0</p>
                    <p class="pb-1 text-sm text-stone-500 dark:text-gray-400">kcal gegeten</p>
                    <p class="ml-auto pb-1 text-sm text-stone-500 dark:text-gray-400">Doel: <span id="calorie-goal-label" class="font-semibold text-stone-800 dark:text-gray-100"></span> kcal</p>
                </div>
                <div class="trackcal-progress mt-4 h-3 overflow-hidden rounded-full bg-amber-100 dark:bg-gray-700" role="progressbar" aria-label="Dagelijks caloriedoel" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                    <div id="calorie-progress" class="trackcal-progress-fill h-full rounded-full bg-amber-500 transition-all duration-500 dark:bg-violet-400" style="width: 0%"></div>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3 border-t border-amber-100 pt-5 dark:border-gray-700">
                    <div>
                        <p class="text-xs text-stone-500 dark:text-gray-400">Eiwitten</p>
                        <p class="mt-1 font-semibold"><span id="protein-total">0</span><span class="ml-1 text-xs font-normal text-stone-500 dark:text-gray-400">g</span></p>
                    </div>
                    <div>
                        <p class="text-xs text-stone-500 dark:text-gray-400">Koolhydraten</p>
                        <p class="mt-1 font-semibold"><span id="carbs-total">0</span><span class="ml-1 text-xs font-normal text-stone-500 dark:text-gray-400">g</span></p>
                    </div>
                    <div>
                        <p class="text-xs text-stone-500 dark:text-gray-400">Vetten</p>
                        <p class="mt-1 font-semibold"><span id="fat-total">0</span><span class="ml-1 text-xs font-normal text-stone-500 dark:text-gray-400">g</span></p>
                    </div>
                </div>
            </section>

            <section aria-labelledby="food-log-heading">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 id="food-log-heading" class="text-lg font-semibold">Voedingsdagboek</h2>
                        <p class="text-sm text-stone-500 dark:text-gray-400">Invoer voor <span id="food-log-date"></span></p>
                    </div>
                    <button id="show-food-form" type="button" class="rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-amber-700 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-violet-500 dark:bg-violet-600 dark:hover:bg-violet-500">
                        <span aria-hidden="true">+</span> Voeding toevoegen
                    </button>
                </div>

                <form id="food-form" method="post" action="caltracker.php" class="mb-4 space-y-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5 dark:border-violet-900 dark:bg-gray-800" hidden>
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="date" value="<?php echo htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold">Voeding toevoegen</h3>
                            <p class="text-sm text-stone-600 dark:text-gray-300">Vul de macro's van je maaltijd in, wij berekenen de calorieën.</p>
                        </div>
                        <button id="cancel-food-form" type="button" class="rounded-lg px-2 py-1 text-stone-500 hover:bg-white dark:text-gray-300 dark:hover:bg-gray-700" aria-label="Formulier sluiten">&times;</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="food-name" class="mb-1 block text-sm font-medium">Naam van het product</label>
                            <input id="food-name" name="food_name" type="text" maxlength="200" required list="food-suggestions" placeholder="bijv. Griekse yoghurt" class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                            <datalist id="food-suggestions">
                                <option value="Havermout"></option>
                                <option value="Griekse yoghurt"></option>
                                <option value="Banaan"></option>
                                <option value="Kipfilet"></option>
                                <option value="Zilvervliesrijst"></option>
                                <option value="Avocadotoast"></option>
                                <option value="Gemengde salade"></option>
                                <option value="Amandelen"></option>
                            </datalist>
                        </div>
                        <div>
                            <label for="meal-type" class="mb-1 block text-sm font-medium">Maaltijd</label>
                            <select id="meal-type" name="meal_type" required class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                <option value="breakfast">Ontbijt</option>
                                <option value="lunch">Lunch</option>
                                <option value="dinner">Avondeten</option>
                                <option value="snack">Snack</option>
                            </select>
                        </div>
                        <div>
                            <label for="serving-description" class="mb-1 block text-sm font-medium">Portie</label>
                            <input id="serving-description" name="serving_description" type="text" maxlength="100" placeholder="bijv. 1 kom (150 g)" class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-protein" class="mb-1 block text-sm font-medium">Eiwitten (g)</label>
                            <input id="food-protein" name="protein_g" type="number" min="0" max="1000" step="0.1" placeholder="0" required class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-carbs" class="mb-1 block text-sm font-medium">Koolhydraten (g)</label>
                            <input id="food-carbs" name="carbs_g" type="number" min="0" max="1000" step="0.1" placeholder="0" required class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-fat" class="mb-1 block text-sm font-medium">Vetten (g)</label>
                            <input id="food-fat" name="fat_g" type="number" min="0" max="1000" step="0.1" placeholder="0" required class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <span class="mb-1 block text-sm font-medium">Calorieën (berekend)</span>
                            <p class="flex items-baseline gap-1 rounded-lg border border-dashed border-amber-300 bg-white px-3 py-2 text-sm font-semibold text-amber-900 dark:border-violet-700 dark:bg-gray-900 dark:text-violet-200" role="status" aria-live="polite"><span id="food-calories-value">0</span><span class="text-xs font-normal text-stone-500 dark:text-gray-400">kcal</span></p>
                            <p class="mt-1 text-xs text-stone-500 dark:text-gray-400">Automatisch berekend: eiwitten &times; 4 + koolhydraten &times; 4 + vetten &times; 9.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit" class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700 dark:bg-violet-600 dark:hover:bg-violet-500">Toevoegen aan dagboek</button>
                        <button id="cancel-food-entry" type="button" class="rounded-lg border border-amber-200 bg-white px-4 py-2 text-sm font-medium hover:bg-amber-100 dark:border-gray-600 dark:bg-gray-900 dark:hover:bg-gray-700">Annuleren</button>
                    </div>
                </form>

                <div id="meal-list" class="space-y-4"></div>
            </section>
        </div>

        <aside class="space-y-5">
            <section class="trackcal-side-section" aria-labelledby="goal-heading">
                <div class="mb-4">
                    <h2 id="goal-heading" class="font-semibold">Dagelijks doel</h2>
                    <p class="mt-1 text-sm text-stone-500 dark:text-gray-400">Stel je persoonlijke caloriedoel in.</p>
                </div>
                <form id="goal-form" method="post" action="caltracker.php" class="flex items-end gap-2">
                    <input type="hidden" name="action" value="goal">
                    <input type="hidden" name="date" value="<?php echo htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="min-w-0 flex-1">
                        <label for="goal-input" class="mb-1 block text-xs font-medium text-stone-600 dark:text-gray-300">Calorieën per dag</label>
                        <input id="goal-input" name="goal" type="number" min="500" max="10000" step="50" required class="w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:focus:border-violet-500 dark:focus:ring-violet-900 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </div>
                    <button type="submit" class="rounded-lg border border-amber-300 px-3 py-2 text-sm font-semibold hover:bg-amber-100 dark:border-gray-600 dark:hover:bg-gray-700">Opslaan</button>
                </form>
            </section>

            <section class="trackcal-week" aria-labelledby="week-heading">
                <div class="mb-5 flex items-start justify-between gap-2">
                    <div>
                        <h2 id="week-heading" class="font-semibold">Deze week</h2>
                        <p class="mt-1 text-sm text-stone-500 dark:text-gray-400">Overzicht van calorieën per dag</p>
                    </div>
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-900 dark:bg-gray-700 dark:text-gray-300">Uit database</span>
                </div>
                <div id="weekly-chart" class="grid h-36 grid-cols-7 items-end gap-2" aria-label="Calorieën per dag deze week"></div>
                <div class="mt-3 flex items-center justify-between text-xs text-stone-500 dark:text-gray-400">
                    <span>Ma</span><span>Di</span><span>Wo</span><span>Do</span><span>Vr</span><span>Za</span><span>Zo</span>
                </div>
                <p class="mt-4 border-t border-amber-100 pt-3 text-xs leading-relaxed text-stone-500 dark:border-gray-700 dark:text-gray-400">De balken tonen je opgeslagen invoer per dag.</p>
            </section>

            <section class="trackcal-reminder">
                <h2 class="font-semibold">Een vriendelijke herinnering</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600 dark:text-gray-300">Voedingswaarden zijn richtlijnen, geen regels. Wat je nodig hebt kan per dag verschillen.</p>
            </section>
        </aside>
    </div>
    </div>
</main>

<?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>

<script>
    window.trackcalData = <?php echo json_encode($trackcalData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script>
    (() => {
        const data = window.trackcalData || {};
        const state = {
            selectedDate: data.selectedDate || '',
            today: data.today || '',
            goal: Number(data.goal) || 2000,
            entries: Array.isArray(data.entries) ? data.entries : [],
            weeklyTotals: data.weeklyTotals && typeof data.weeklyTotals === 'object'
                ? data.weeklyTotals
                : {}
        };

        const elements = {
            dateButton: document.getElementById('date-button'),
            foodLogDate: document.getElementById('food-log-date'),
            calories: document.getElementById('calorie-total'),
            remaining: document.getElementById('calorie-remaining'),
            goalLabel: document.getElementById('calorie-goal-label'),
            progress: document.getElementById('calorie-progress'),
            progressBar: document.querySelector('[role="progressbar"]'),
            protein: document.getElementById('protein-total'),
            carbs: document.getElementById('carbs-total'),
            fat: document.getElementById('fat-total'),
            goalInput: document.getElementById('goal-input'),
            mealList: document.getElementById('meal-list'),
            foodForm: document.getElementById('food-form'),
            message: document.getElementById('tracker-message'),
            chart: document.getElementById('weekly-chart'),
            calculatedCalories: document.getElementById('food-calories-value'),
            macroInputs: [
                document.getElementById('food-protein'),
                document.getElementById('food-carbs'),
                document.getElementById('food-fat')
            ]
        };

        const mealLabels = {
            breakfast: 'Ontbijt',
            lunch: 'Lunch',
            dinner: 'Avondeten',
            snack: 'Snacks'
        };
        const mealOrder = ['breakfast', 'lunch', 'dinner', 'snack'];
        const numberFormat = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 0 });
        const macroFormat = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 1 });

        function parseDateKey(key) {
            const [year, month, day] = key.split('-').map(Number);
            return new Date(year, month - 1, day);
        }

        function toDateKey(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function goToDate(date) {
            window.location.href = `caltracker.php?date=${toDateKey(date)}`;
        }

        function createHiddenInput(name, value) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            return input;
        }

        function createDeleteForm(entry) {
            const form = document.createElement('form');
            form.method = 'post';
            form.action = 'caltracker.php';
            form.className = 'shrink-0';
            form.append(
                createHiddenInput('action', 'delete'),
                createHiddenInput('entry_id', entry.id),
                createHiddenInput('date', state.selectedDate)
            );

            const button = document.createElement('button');
            button.type = 'submit';
            button.className = 'rounded-lg p-1.5 text-stone-400 hover:bg-red-50 hover:text-red-700 dark:hover:bg-red-950 dark:hover:text-red-300';
            button.setAttribute('aria-label', `${entry.name} verwijderen`);
            button.textContent = 'Verwijderen';
            form.append(button);

            return form;
        }

        function renderMeals() {
            elements.mealList.replaceChildren();

            mealOrder.forEach((meal) => {
                const mealEntries = state.entries.filter((entry) => entry.meal === meal);
                const section = document.createElement('section');
                section.className = 'trackcal-meal overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800';

                const heading = document.createElement('div');
                heading.className = 'trackcal-meal-heading flex items-center justify-between border-b border-amber-100 px-4 py-3.5 dark:border-gray-700';

                const title = document.createElement('h3');
                title.className = 'font-semibold';
                title.textContent = mealLabels[meal];

                const mealCalories = mealEntries.reduce((sum, entry) => sum + entry.calories, 0);
                const subtotal = document.createElement('span');
                subtotal.className = 'text-sm text-stone-500 dark:text-gray-400';
                subtotal.textContent = `${numberFormat.format(mealCalories)} kcal`;
                heading.append(title, subtotal);
                section.append(heading);

                if (mealEntries.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'px-4 py-4 text-sm text-stone-500 dark:text-gray-400';
                    empty.textContent = 'Nog niets toegevoegd.';
                    section.append(empty);
                } else {
                    const list = document.createElement('ul');
                    list.className = 'trackcal-meal-list divide-y divide-amber-100 dark:divide-gray-700';

                    mealEntries.forEach((entry) => {
                        const row = document.createElement('li');
                        row.className = 'trackcal-meal-row flex items-center justify-between gap-3 px-4 py-3.5';

                        const details = document.createElement('div');
                        details.className = 'min-w-0';
                        const name = document.createElement('p');
                        name.className = 'truncate text-sm font-medium';
                        name.textContent = entry.name;
                        const serving = document.createElement('p');
                        serving.className = 'mt-0.5 text-xs text-stone-500 dark:text-gray-400';
                        serving.textContent = entry.serving || 'Geen portie opgegeven';

                        const macros = document.createElement('p');
                        macros.className = 'mt-0.5 text-xs text-stone-500 dark:text-gray-400';
                        macros.textContent = `E ${macroFormat.format(entry.protein || 0)} g · K ${macroFormat.format(entry.carbs || 0)} g · V ${macroFormat.format(entry.fat || 0)} g`;

                        details.append(name, serving);

                        if ((entry.protein || 0) + (entry.carbs || 0) + (entry.fat || 0) > 0) {
                            details.append(macros);
                        }

                        const values = document.createElement('div');
                        values.className = 'flex shrink-0 items-center gap-3';
                        const calories = document.createElement('span');
                        calories.className = 'text-sm font-semibold';
                        calories.textContent = `${numberFormat.format(entry.calories)} kcal`;
                        values.append(calories, createDeleteForm(entry));
                        row.append(details, values);
                        list.append(row);
                    });
                    section.append(list);
                }
                elements.mealList.append(section);
            });
        }
        function renderSummary() {
            const totals = state.entries.reduce((sum, entry) => ({
                calories: sum.calories + entry.calories,
                protein: sum.protein + (entry.protein || 0),
                carbs: sum.carbs + (entry.carbs || 0),
                fat: sum.fat + (entry.fat || 0)
            }), { calories: 0, protein: 0, carbs: 0, fat: 0 });

            const goal = state.goal;
            const percentage = goal > 0 ? Math.min(100, Math.round((totals.calories / goal) * 100)) : 0;
            elements.calories.textContent = numberFormat.format(totals.calories);
            elements.remaining.textContent = totals.calories > goal
                ? `${numberFormat.format(totals.calories - goal)} kcal boven doel`
                : `${numberFormat.format(goal - totals.calories)} kcal over`;
            elements.goalLabel.textContent = numberFormat.format(goal);
            elements.goalInput.value = String(goal);
            elements.progress.style.width = `${percentage}%`;
            elements.progressBar.setAttribute('aria-valuenow', String(percentage));
            elements.protein.textContent = macroFormat.format(totals.protein);
            elements.carbs.textContent = macroFormat.format(totals.carbs);
            elements.fat.textContent = macroFormat.format(totals.fat);
        }

        function renderDate() {
            const selected = parseDateKey(state.selectedDate || state.today);
            const isToday = state.selectedDate === state.today;
            const formatted = new Intl.DateTimeFormat('nl-NL', {
                weekday: 'short',
                month: 'short',
                day: 'numeric'
            }).format(selected);
            elements.dateButton.textContent = isToday ? `Vandaag · ${formatted}` : formatted;
            elements.foodLogDate.textContent = new Intl.DateTimeFormat('nl-NL', {
                month: 'long',
                day: 'numeric',
                year: 'numeric'
            }).format(selected);
        }

        function renderWeeklyChart() {
            elements.chart.replaceChildren();
            const today = parseDateKey(state.today);
            const monday = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            monday.setDate(monday.getDate() - ((monday.getDay() + 6) % 7));
            const days = ['Ma', 'Di', 'Wo', 'Do', 'Vr', 'Za', 'Zo'];

            days.forEach((day, index) => {
                const date = new Date(monday);
                date.setDate(monday.getDate() + index);
                const key = toDateKey(date);
                const value = Number(state.weeklyTotals[key] || 0);
                const isSelectedDay = key === state.selectedDate;
                const column = document.createElement('div');
                column.className = 'trackcal-chart-column flex h-full flex-col items-center justify-end gap-1';
                const bar = document.createElement('div');
                bar.className = `trackcal-chart-bar w-full max-w-8 rounded-t-md transition-all ${isSelectedDay ? 'bg-amber-500 dark:bg-violet-400' : 'bg-amber-200 dark:bg-violet-900'}`;
                bar.style.height = `${Math.max(4, Math.min(100, (value / 2500) * 100))}%`;
                bar.title = `${day}: ${numberFormat.format(value)} kcal`;
                bar.setAttribute('aria-label', bar.title);
                column.append(bar);
                elements.chart.append(column);
            });
        }

        function render() {
            renderDate();
            renderSummary();
            renderMeals();
            renderWeeklyChart();
            updateCalculatedCalories();
        }

        function closeFoodForm() {
            elements.foodForm.hidden = true;
            elements.foodForm.reset();
            updateCalculatedCalories();
        }

        function macroValue(input) {
            const value = Number(input.value);

            return Number.isFinite(value) && value > 0 ? value : 0;
        }

        function updateCalculatedCalories() {
            const [protein, carbs, fat] = elements.macroInputs;
            const calories = Math.round(
                macroValue(protein) * 4 + macroValue(carbs) * 4 + macroValue(fat) * 9
            );

            elements.calculatedCalories.textContent = numberFormat.format(calories);
        }

        elements.macroInputs.forEach((input) => {
            input.addEventListener('input', updateCalculatedCalories);
            input.addEventListener('change', updateCalculatedCalories);
        });

        document.getElementById('previous-day').addEventListener('click', () => {
            const date = parseDateKey(state.selectedDate || state.today);
            date.setDate(date.getDate() - 1);
            goToDate(date);
        });
        document.getElementById('next-day').addEventListener('click', () => {
            const date = parseDateKey(state.selectedDate || state.today);
            date.setDate(date.getDate() + 1);
            goToDate(date);
        });
        document.getElementById('today-button').addEventListener('click', () => {
            goToDate(parseDateKey(state.today));
        });
        elements.dateButton.addEventListener('click', () => {
            const picker = document.createElement('input');
            picker.type = 'date';
            picker.value = state.selectedDate || state.today;
            picker.setAttribute('aria-label', 'Kies een datum voor je dagboek');
            picker.className = 'fixed left-1/2 top-20 z-50 -translate-x-1/2 rounded-lg border border-amber-200 bg-white p-3 shadow-xl dark:border-gray-600 dark:bg-gray-800 dark:text-white';
            picker.addEventListener('change', () => {
                if (picker.value) {
                    goToDate(parseDateKey(picker.value));
                }
            }, { once: true });
            picker.addEventListener('blur', () => picker.remove(), { once: true });
            document.body.append(picker);
            if (typeof picker.showPicker === 'function') {
                picker.showPicker();
            } else {
                picker.focus();
                picker.click();
            }
        });
        document.getElementById('show-food-form').addEventListener('click', () => {
            elements.foodForm.hidden = false;
            document.getElementById('food-name').focus();
        });
        document.getElementById('cancel-food-form').addEventListener('click', closeFoodForm);
        document.getElementById('cancel-food-entry').addEventListener('click', closeFoodForm);
        elements.goalInput.addEventListener('input', () => elements.goalInput.setCustomValidity(''));

        render();
    })();
</script>
</body>
</html>
