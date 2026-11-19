<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['loggedIn']) || empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}
?>
<!doctype html>
<html lang="nl" data-logged-in="<?php echo !empty($_SESSION['loggedIn']) ? '1' : '0'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FitAgenda | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
    <script src="../javascript/theme.js"></script>
    <link rel="stylesheet" href="../css/theme.css">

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
                    <p class="font-semibold"><span id="streak-days">0</span> dagen</p>
                    <p class="mt-1 text-sm">Houd het vol!</p>
                </article>
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Volgende oefening</p>
                    <p id="next-exercise-title" class="font-semibold">Nog niets gepland</p>
                    <p id="next-exercise-details" class="mt-1 text-sm">Plan je eerste training</p>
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

        <p id="fitagenda-alert" class="mb-4 rounded-lg border px-4 py-3 text-sm" role="status" aria-live="polite" hidden></p>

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
                        <button id="today-button" type="button" class="rounded-lg bg-neutral-800 px-3 py-1.5 text-sm text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Vandaag</button>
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

                <section id="selected-day" class="mt-6 border-t border-neutral-200 pt-5 dark:border-gray-600" aria-labelledby="selected-day-heading">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 id="selected-day-heading" class="font-semibold">Gekozen dag</h3>
                        <p id="selected-day-label" class="text-sm text-neutral-600 dark:text-gray-300" aria-live="polite"></p>
                    </div>
                    <p id="selected-day-empty" class="text-sm text-neutral-600 dark:text-gray-300">Geen trainingen op deze dag.</p>
                    <ul id="selected-day-events" class="space-y-2"></ul>
                </section>
            </section>

            <aside class="space-y-4">
                <section id="summary" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="mb-3 font-semibold">Samenvatting van vandaag</h2>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Afgerond</dt><dd id="stat-completed" class="font-semibold">0 / 0</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Volgende herinnering</dt><dd id="stat-reminder" class="font-semibold">—</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Calorieën</dt><dd id="stat-calories" class="font-semibold">0</dd></div>
                    </dl>
                    <button id="register-workout" type="button" class="mt-4 w-full rounded-lg bg-neutral-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Training registreren</button>
                </section>

                <section id="upcoming" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="upcoming-heading">
                    <h2 id="upcoming-heading" class="mb-3 font-semibold">Binnenkort</h2>
                    <p id="upcoming-empty" class="text-sm text-neutral-600 dark:text-gray-300">Nog geen trainingen gepland.</p>
                    <ul id="upcoming-list" class="space-y-3"></ul>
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
                        <button id="restore-preset-exercises" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-neutral-100 dark:border-gray-600 dark:hover:bg-gray-700">Standaardoefeningen herstellen</button>
                        <button type="button" data-open-tab="schedule-tab" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Oefening plannen</button>
                    </div>
                </div>
                <form id="create-exercise-form" class="mb-6 space-y-4 rounded-lg border border-neutral-200 bg-neutral-50 p-4 sm:p-5 dark:border-gray-600 dark:bg-gray-700" hidden>
                    <div>
                        <h3 class="font-semibold">Eigen oefening aanmaken</h3>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Voeg een oefening toe die nog niet in de lijst staat. Eigen oefeningen worden opgeslagen en kun je later weer verwijderen.</p>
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
                    <p id="create-exercise-message" class="text-sm text-red-700 dark:text-red-300" role="alert" hidden></p>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Toevoegen aan oefeningen</button>
                        <button id="cancel-create-exercise" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600">Annuleren</button>
                    </div>
                </form>
                <div id="exercise-library-list" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"></div>
                <p id="exercise-library-empty" class="text-sm text-neutral-600 dark:text-gray-300">Je hebt nog geen oefeningen. Maak er een aan om te beginnen.</p>
            </div>
        </section>

        <section id="schedule-panel" role="tabpanel" aria-labelledby="schedule-tab" tabindex="0" hidden>
            <div class="mx-auto max-w-2xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <h2 class="text-lg font-semibold">Oefening plannen</h2>
                <p class="mb-5 text-sm text-neutral-600 dark:text-gray-300">Kies een oefening en een moment. Je kunt een geplande training later altijd afvinken of verwijderen.</p>
                <form id="plan-form" class="space-y-4">
                    <div>
                        <label for="exercise-choice" class="mb-1 block text-sm font-medium">Oefening</label>
                        <select id="exercise-choice" name="title" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            <option value="">Kies een oefening</option>
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-date" class="mb-1 block text-sm font-medium">Datum</label>
                            <input id="exercise-date" name="date" type="date" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-time" class="mb-1 block text-sm font-medium">Tijd</label>
                            <input id="exercise-time" name="time" type="time" value="18:00" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-sets" class="mb-1 block text-sm font-medium">Sets</label>
                            <input id="exercise-sets" name="sets" type="number" min="1" max="100" value="3" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-reps" class="mb-1 block text-sm font-medium">Herhalingen of duur</label>
                            <input id="exercise-reps" name="target" type="text" maxlength="40" value="12 herhalingen" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <p id="plan-message" class="text-sm text-red-700 dark:text-red-300" role="alert" hidden></p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Opslaan in agenda</button>
                        <button type="button" data-open-tab="calendar-tab" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-neutral-100 dark:border-gray-600 dark:hover:bg-gray-700">Terug naar agenda</button>
                    </div>
                </form>

                <section class="mt-8 border-t border-neutral-200 pt-5 dark:border-gray-600" aria-labelledby="planned-heading">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h3 id="planned-heading" class="font-semibold">Geplande trainingen</h3>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Verwijder wat je niet meer wilt doen.</p>
                    </div>
                    <p id="planned-empty" class="text-sm text-neutral-600 dark:text-gray-300">Je hebt nog geen trainingen gepland.</p>
                    <ul id="planned-list" class="space-y-2"></ul>
                </section>
            </div>
        </section>

        <section id="reminders-panel" role="tabpanel" aria-labelledby="reminders-tab" tabindex="0" hidden>
            <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Herinneringen</h2>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Stel een herinnering in en zet hem aan of uit wanneer je wilt.</p>
                    </div>
                    <button id="show-create-reminder" type="button" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Herinnering toevoegen</button>
                </div>
                <form id="reminder-form" class="mb-6 space-y-4 rounded-lg border border-neutral-200 bg-neutral-50 p-4 sm:p-5 dark:border-gray-600 dark:bg-gray-700" hidden>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reminder-title" class="mb-1 block text-sm font-medium">Naam</label>
                            <input id="reminder-title" name="title" type="text" maxlength="100" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="bijv. Ochtendtraining">
                        </div>
                        <div>
                            <label for="reminder-time" class="mb-1 block text-sm font-medium">Tijd</label>
                            <input id="reminder-time" name="time" type="time" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <fieldset>
                        <legend class="mb-2 block text-sm font-medium">Dagen</legend>
                        <div class="flex flex-wrap gap-3">
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="1" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> ma</label>
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="2" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> di</label>
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="3" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> wo</label>
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="4" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> do</label>
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="5" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> vr</label>
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="6" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> za</label>
                            <label class="inline-flex items-center gap-1.5 text-sm"><input type="checkbox" name="weekdays" value="7" class="h-4 w-4 rounded border-neutral-300 dark:border-gray-500 dark:bg-gray-800"> zo</label>
                        </div>
                    </fieldset>
                    <p id="reminder-message" class="text-sm text-red-700 dark:text-red-300" role="alert" hidden></p>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500">Herinnering opslaan</button>
                        <button id="cancel-create-reminder" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600">Annuleren</button>
                    </div>
                </form>
                <p id="reminder-list-message" class="mb-4 text-sm text-green-800 dark:text-green-300" role="status" aria-live="polite"></p>
                <p id="reminders-empty" class="text-sm text-neutral-600 dark:text-gray-300">Je hebt nog geen herinneringen.</p>
                <div id="reminder-list" class="space-y-3"></div>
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
        const exerciseLibraryEmpty = document.getElementById('exercise-library-empty');
        const exerciseChoice = document.getElementById('exercise-choice');
        const createExerciseMessage = document.getElementById('create-exercise-message');
        const planForm = document.getElementById('plan-form');
        const planMessage = document.getElementById('plan-message');
        const plannedList = document.getElementById('planned-list');
        const plannedEmpty = document.getElementById('planned-empty');
        const reminderForm = document.getElementById('reminder-form');
        const reminderMessage = document.getElementById('reminder-message');
        const reminderList = document.getElementById('reminder-list');
        const reminderListMessage = document.getElementById('reminder-list-message');
        const remindersEmpty = document.getElementById('reminders-empty');
        const upcomingList = document.getElementById('upcoming-list');
        const upcomingEmpty = document.getElementById('upcoming-empty');
        const selectedDayEvents = document.getElementById('selected-day-events');
        const selectedDayEmpty = document.getElementById('selected-day-empty');
        const selectedDayLabel = document.getElementById('selected-day-label');
        const alertBox = document.getElementById('fitagenda-alert');

        const calendarMonth = document.getElementById('calendar-month');
        const calendarDays = document.getElementById('calendar-days');
        const today = new Date();
        const selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        let displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);

        const state = { exercises: [], events: [], reminders: [], stats: null };
        const eventsByDate = new Map();
        let csrf = '';

        const formatDate = (date, options) => new Intl.DateTimeFormat('nl-NL', options).format(date);
        const pad = (value) => String(value).padStart(2, '0');
        const isoDate = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
        const parseIso = (value) => new Date(value.slice(0, 10) + 'T00:00:00');

        function showAlert(message, type = 'success') {
            alertBox.textContent = message || '';
            alertBox.hidden = !message;
            alertBox.className = 'mb-4 rounded-lg border px-4 py-3 text-sm ' + (type === 'error'
                ? 'border-red-300 bg-red-50 text-red-800 dark:border-red-700 dark:bg-red-950 dark:text-red-200'
                : 'border-green-300 bg-green-50 text-green-800 dark:border-green-700 dark:bg-green-950 dark:text-green-200');
        }

        function setMessage(element, message) {
            element.textContent = message || '';
            element.hidden = !message;
        }

        async function api(action, params = {}, method = 'GET') {
            let url = 'fitagenda_verwerk.php?action=' + encodeURIComponent(action);
            const options = { headers: { Accept: 'application/json' } };

            if (method === 'POST') {
                const body = new FormData();
                body.set('action', action);
                body.set('csrf', csrf);
                Object.entries(params).forEach(([key, value]) => body.set(key, value === null ? '' : value));
                options.method = 'POST';
                options.body = body;
            } else {
                Object.entries(params).forEach(([key, value]) => {
                    url += '&' + encodeURIComponent(key) + '=' + encodeURIComponent(value);
                });
            }

            const response = await fetch(url, options);
            const payload = await response.json().catch(() => ({ ok: false, message: 'Onbekende fout.' }));

            if (!response.ok || !payload.ok) {
                throw new Error(payload.message || 'Er ging iets mis.');
            }

            return payload;
        }

        function createEventItem(event, showDate) {
            const item = document.createElement('li');
            item.className = 'flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-3 dark:bg-gray-700';

            const info = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'font-semibold';
            title.textContent = event.title;

            const meta = document.createElement('p');
            meta.className = 'text-sm text-neutral-600 dark:text-gray-300';
            const parts = [];
            if (showDate) {
                parts.push(formatDate(parseIso(event.date), { weekday: 'short', day: 'numeric', month: 'short' }));
            }
            parts.push(event.time);
            if (event.sets) {
                parts.push(`${event.sets} sets`);
            }
            if (event.target) {
                parts.push(event.target);
            }
            meta.textContent = parts.join(' · ');
            info.append(title, meta);

            const actions = document.createElement('div');
            actions.className = 'flex flex-wrap items-center gap-2';

            const badge = document.createElement('span');
            const isCompleted = event.status === 'completed';
            badge.className = isCompleted
                ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-100'
                : 'rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-900 dark:bg-amber-900 dark:text-amber-100';
            badge.textContent = isCompleted ? 'Afgerond' : 'Gepland';

            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.dataset.eventToggle = String(event.id);
            toggle.dataset.nextStatus = isCompleted ? 'planned' : 'completed';
            toggle.className = 'rounded-lg border border-neutral-300 px-3 py-1.5 text-xs hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600';
            toggle.textContent = isCompleted ? 'Zet terug' : 'Afvinken';

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.dataset.eventDelete = String(event.id);
            remove.dataset.eventTitle = event.title;
            remove.className = 'rounded-lg border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-700 dark:text-red-300 dark:hover:bg-red-950';
            remove.textContent = 'Verwijderen';

            actions.append(badge, toggle, remove);
            item.append(info, actions);

            return item;
        }

        function renderExercises() {
            exerciseLibrary.replaceChildren();
            exerciseLibraryEmpty.hidden = state.exercises.length > 0;

            exerciseChoice.replaceChildren(new Option('Kies een oefening', ''));
            state.exercises.forEach((exercise) => exerciseChoice.append(new Option(exercise.name, exercise.name)));

            state.exercises.forEach((exercise) => {
                const card = document.createElement('article');
                card.className = 'flex flex-col rounded-lg bg-neutral-100 p-4 dark:bg-gray-700';

                const category = document.createElement('p');
                category.className = 'mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300';
                category.textContent = exercise.category;

                const title = document.createElement('h3');
                title.className = 'font-semibold';
                title.textContent = exercise.name;

                const description = document.createElement('p');
                description.className = 'mt-2 text-sm text-neutral-600 dark:text-gray-300';
                description.textContent = exercise.description || 'Eigen oefening';

                const details = document.createElement('p');
                details.className = 'mt-3 text-sm';
                details.textContent = `${exercise.sets} sets · ${exercise.target}`;

                const actions = document.createElement('div');
                actions.className = 'mt-4 flex flex-wrap gap-2';

                const plan = document.createElement('button');
                plan.type = 'button';
                plan.dataset.planExercise = exercise.name;
                plan.className = 'rounded-lg bg-neutral-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-neutral-700 dark:bg-violet-600 dark:hover:bg-violet-500';
                plan.textContent = 'Plannen';

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.dataset.exerciseDelete = String(exercise.id);
                remove.dataset.exerciseName = exercise.name;
                remove.className = 'rounded-lg border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-700 dark:text-red-300 dark:hover:bg-red-950';
                remove.textContent = 'Verwijderen';

                actions.append(plan, remove);
                card.append(category, title, description, details, actions);
                exerciseLibrary.append(card);
            });
        }

        function renderStats() {
            const stats = state.stats || {};

            document.getElementById('stat-completed').textContent =
                `${stats.today_completed || 0} / ${stats.today_total || 0}`;
            document.getElementById('stat-calories').textContent = String(stats.calories || 0);
            document.getElementById('streak-days').textContent = String(stats.streak || 0);

            const reminderElement = document.getElementById('stat-reminder');
            if (stats.next_reminder) {
                const [datePart, timePart] = stats.next_reminder.split(' ');
                const reminderDate = parseIso(datePart);
                reminderElement.textContent = isoDate(reminderDate) === isoDate(today)
                    ? timePart
                    : `${formatDate(reminderDate, { weekday: 'short' })} ${timePart}`;
            } else {
                reminderElement.textContent = '—';
            }
        }

        function renderUpcoming() {
            upcomingList.replaceChildren();
            const upcoming = state.events.slice(0, 3);
            upcomingEmpty.hidden = upcoming.length > 0;
            upcoming.forEach((event) => {
                const item = document.createElement('li');
                item.className = 'rounded-lg bg-neutral-100 p-3 dark:bg-gray-700';

                const day = document.createElement('p');
                day.className = 'font-semibold';
                day.textContent = formatDate(parseIso(event.date), { weekday: 'long' });

                const details = document.createElement('p');
                details.className = 'text-sm text-neutral-700 dark:text-gray-300';
                details.textContent = [event.time, event.title, event.sets ? `${event.sets} sets` : '', event.target]
                    .filter(Boolean)
                    .join(' · ');

                item.append(day, details);
                upcomingList.append(item);
            });

            const nextTitle = document.getElementById('next-exercise-title');
            const nextDetails = document.getElementById('next-exercise-details');

            if (state.events.length > 0) {
                const next = state.events[0];
                nextTitle.textContent = next.title;
                nextDetails.textContent = `${formatDate(parseIso(next.date), { weekday: 'long' })} · ${next.time}`;
            } else {
                nextTitle.textContent = 'Nog niets gepland';
                nextDetails.textContent = 'Plan je eerste training';
            }
        }

        function renderPlanned() {
            plannedList.replaceChildren();
            plannedEmpty.hidden = state.events.length > 0;
            state.events.forEach((event) => plannedList.append(createEventItem(event, true)));
        }

        function renderSelectedDay() {
            const key = isoDate(selectedDate);
            const events = eventsByDate.get(key) || [];

            selectedDayLabel.textContent = formatDate(selectedDate, { weekday: 'long', day: 'numeric', month: 'long' });
            selectedDayEvents.replaceChildren();
            selectedDayEmpty.hidden = events.length > 0;
            events.forEach((event) => selectedDayEvents.append(createEventItem(event, false)));
        }

        function renderReminders() {
            reminderList.replaceChildren();
            remindersEmpty.hidden = state.reminders.length > 0;

            state.reminders.forEach((reminder) => {
                const item = document.createElement('article');
                item.className = 'flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700';

                const info = document.createElement('div');
                const title = document.createElement('h3');
                title.className = 'font-semibold';
                title.textContent = reminder.title;

                const meta = document.createElement('p');
                meta.className = 'text-sm text-neutral-600 dark:text-gray-300';
                meta.textContent = `${reminder.schedule} · ${reminder.time}`;

                info.append(title, meta);

                const actions = document.createElement('div');
                actions.className = 'flex flex-wrap items-center gap-2';

                const badge = document.createElement('span');
                badge.className = reminder.active
                    ? 'rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-900 dark:bg-amber-900 dark:text-amber-100'
                    : 'rounded-full bg-neutral-200 px-3 py-1 text-xs font-medium text-neutral-600 dark:bg-gray-600 dark:text-gray-200';
                badge.textContent = reminder.active ? 'Actief' : 'Gepauzeerd';

                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.dataset.reminderToggle = String(reminder.id);
                toggle.className = 'rounded-lg border border-neutral-300 px-3 py-1.5 text-xs hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600';
                toggle.textContent = reminder.active ? 'Pauzeren' : 'Activeren';

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.dataset.reminderDelete = String(reminder.id);
                remove.dataset.reminderTitle = reminder.title;
                remove.className = 'rounded-lg border border-red-300 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50 dark:border-red-700 dark:text-red-300 dark:hover:bg-red-950';
                remove.textContent = 'Verwijderen';

                actions.append(badge, toggle, remove);
                item.append(info, actions);
                reminderList.append(item);
            });
        }

        function calendarRange() {
            const firstDay = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth(), 1);
            const daysInMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + 1, 0).getDate();
            const mondayOffset = (firstDay.getDay() + 6) % 7;
            const cellCount = Math.ceil((mondayOffset + daysInMonth) / 7) * 7;
            const gridStart = new Date(firstDay.getFullYear(), firstDay.getMonth(), 1 - mondayOffset);
            const gridEnd = new Date(gridStart.getFullYear(), gridStart.getMonth(), gridStart.getDate() + cellCount);

            return { firstDay, daysInMonth, mondayOffset, cellCount, gridStart, gridEnd };
        }

        async function loadMonth() {
            const { gridStart, gridEnd } = calendarRange();
            const from = isoDate(gridStart);
            const to = isoDate(gridEnd);

            const payload = await api('calendar', { from, to });
            const grouped = new Map();
            payload.data.events.forEach((event) => {
                const list = grouped.get(event.date) || [];
                list.push(event);
                grouped.set(event.date, list);
            });

            Array.from(eventsByDate.keys()).forEach((key) => {
                if (key >= from && key < to) {
                    eventsByDate.delete(key);
                }
            });
            grouped.forEach((list, key) => eventsByDate.set(key, list));
        }

        function renderCalendar() {
            const { firstDay, daysInMonth, mondayOffset, cellCount } = calendarRange();

            calendarMonth.textContent = formatDate(displayedMonth, { month: 'long', year: 'numeric' });
            calendarDays.replaceChildren();

            for (let index = 0; index < cellCount; index += 1) {
                const date = new Date(firstDay.getFullYear(), firstDay.getMonth(), index - mondayOffset + 1);
                const dayEvents = eventsByDate.get(isoDate(date)) || [];
                const isSelected = isoDate(date) === isoDate(selectedDate);
                const isCurrentMonth = date.getMonth() === displayedMonth.getMonth();
                const isToday = isoDate(date) === isoDate(today);

                const dayButton = document.createElement('button');
                dayButton.type = 'button';
                dayButton.setAttribute('aria-label', formatDate(date, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' }));
                dayButton.setAttribute('aria-pressed', String(isSelected));
                dayButton.className = 'flex aspect-square flex-col items-center justify-center rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400 dark:focus:ring-amber-300 ';
                dayButton.className += isSelected
                    ? 'bg-amber-200 font-semibold text-neutral-900 dark:bg-violet-800 dark:text-white'
                    : isCurrentMonth
                        ? 'bg-neutral-100 hover:bg-neutral-200 dark:bg-gray-700 dark:hover:bg-gray-600'
                        : 'bg-neutral-50 text-neutral-500 hover:bg-neutral-100 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700';
                if (isToday && !isSelected) {
                    dayButton.className += ' ring-1 ring-amber-400';
                }
                if (dayEvents.length > 0) {
                    dayButton.title = `${dayEvents.length} training(en)`;
                }

                const label = document.createElement('span');
                label.textContent = String(date.getDate());
                dayButton.append(label);

                if (dayEvents.length > 0) {
                    const dot = document.createElement('span');
                    dot.className = 'mt-0.5 h-1.5 w-1.5 rounded-full bg-amber-500 dark:bg-amber-300';
                    dot.setAttribute('aria-hidden', 'true');
                    dayButton.append(dot);
                }

                dayButton.addEventListener('click', () => {
                    selectedDate.setTime(date.getTime());
                    renderCalendar();
                    renderSelectedDay();
                });
                calendarDays.append(dayButton);
            }

            renderSelectedDay();
        }

        async function refresh() {
            const payload = await api('list');
            csrf = payload.data.csrf;
            state.exercises = payload.data.exercises;
            state.events = payload.data.events;
            state.reminders = payload.data.reminders;
            state.stats = payload.data.stats;

            renderExercises();
            renderUpcoming();
            renderPlanned();
            renderReminders();
            renderStats();

            await loadMonth();
            renderCalendar();
        }

        async function changeMonth(offset) {
            displayedMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + offset, 1);
            await loadMonth();
            renderCalendar();
        }

        document.getElementById('show-create-exercise').addEventListener('click', () => {
            createExerciseForm.hidden = false;
            document.getElementById('custom-exercise-name').focus();
        });

        document.getElementById('cancel-create-exercise').addEventListener('click', () => {
            createExerciseForm.hidden = true;
            setMessage(createExerciseMessage, '');
            createExerciseForm.reset();
        });

        createExerciseForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            setMessage(createExerciseMessage, '');

            const formData = new FormData(createExerciseForm);
            const name = String(formData.get('name') || '').trim();

            try {
                await api('exercise', {
                    name,
                    category: formData.get('category'),
                    description: String(formData.get('description') || '').trim(),
                    sets: formData.get('sets'),
                    target: String(formData.get('target') || '').trim(),
                }, 'POST');

                createExerciseForm.reset();
                createExerciseForm.hidden = true;
                await refresh();
                showAlert(`${name} is toegevoegd aan je oefeningen.`);
            } catch (error) {
                setMessage(createExerciseMessage, error.message);
            }
        });

        document.getElementById('restore-preset-exercises').addEventListener('click', async () => {
            if (!window.confirm('De standaardoefeningen terugzetten? Wat je al hebt blijft staan.')) {
                return;
            }

            try {
                await api('exercise-restore-presets', {}, 'POST');
                await refresh();
                showAlert('De standaardoefeningen staan weer in je bibliotheek.');
            } catch (error) {
                showAlert(error.message, 'error');
            }
        });

        exerciseChoice.addEventListener('change', () => {
            const exercise = state.exercises.find((item) => item.name === exerciseChoice.value);
            if (!exercise) {
                return;
            }

            document.getElementById('exercise-sets').value = exercise.sets;
            document.getElementById('exercise-reps').value = exercise.target;
        });

        planForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            setMessage(planMessage, '');

            const formData = new FormData(planForm);

            try {
                await api('plan', {
                    title: formData.get('title'),
                    date: formData.get('date'),
                    time: formData.get('time') || '00:00',
                    sets: formData.get('sets'),
                    target: formData.get('target'),
                }, 'POST');

                const plannedDate = String(formData.get('date'));
                selectedDate.setTime(parseIso(plannedDate).getTime());
                displayedMonth = new Date(selectedDate.getFullYear(), selectedDate.getMonth(), 1);

                planForm.reset();
                document.getElementById('exercise-time').value = '18:00';
                document.getElementById('exercise-sets').value = '3';
                document.getElementById('exercise-reps').value = '12 herhalingen';

                await refresh();
                activateTab(document.getElementById('calendar-tab'));
                showAlert(`${formData.get('title')} is ingepland op ${formatDate(selectedDate, { day: 'numeric', month: 'long' })}.`);
            } catch (error) {
                setMessage(planMessage, error.message);
            }
        });

        document.getElementById('show-create-reminder').addEventListener('click', () => {
            reminderForm.hidden = false;
            reminderListMessage.textContent = '';
            document.getElementById('reminder-title').focus();
        });

        document.getElementById('cancel-create-reminder').addEventListener('click', () => {
            reminderForm.hidden = true;
            setMessage(reminderMessage, '');
            reminderForm.reset();
        });

        reminderForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            setMessage(reminderMessage, '');

            const formData = new FormData(reminderForm);
            const weekdays = formData.getAll('weekdays').join(',');

            if (weekdays === '') {
                setMessage(reminderMessage, 'Kies minstens één dag.');
                return;
            }

            const title = String(formData.get('title') || '').trim();

            try {
                await api('reminder', {
                    title,
                    time: formData.get('time'),
                    weekdays,
                }, 'POST');

                reminderForm.reset();
                reminderForm.hidden = true;
                await refresh();
                showAlert(`${title} is toegevoegd.`);
            } catch (error) {
                setMessage(reminderMessage, error.message);
            }
        });

        document.getElementById('register-workout').addEventListener('click', async () => {
            const todayKey = isoDate(today);
            const event = state.events.find((item) => item.date === todayKey && item.status === 'planned');

            if (!event) {
                showAlert('Er staat vandaag geen open training in je agenda.', 'error');
                return;
            }

            try {
                await api('event-status', { id: event.id, status: 'completed' }, 'POST');
                await refresh();
                showAlert(`${event.title} is geregistreerd als afgerond.`);
            } catch (error) {
                showAlert(error.message, 'error');
            }
        });

        document.addEventListener('click', async (event) => {
            const eventToggle = event.target.closest('[data-event-toggle]');
            if (eventToggle) {
                try {
                    await api('event-status', {
                        id: eventToggle.dataset.eventToggle,
                        status: eventToggle.dataset.nextStatus,
                    }, 'POST');
                    await refresh();
                } catch (error) {
                    showAlert(error.message, 'error');
                }
                return;
            }

            const eventDelete = event.target.closest('[data-event-delete]');
            if (eventDelete) {
                if (!window.confirm(`Weet je zeker dat je "${eventDelete.dataset.eventTitle}" uit je agenda wilt verwijderen?`)) {
                    return;
                }

                try {
                    await api('event-delete', { id: eventDelete.dataset.eventDelete }, 'POST');
                    await refresh();
                    showAlert('Training is verwijderd uit je agenda.');
                } catch (error) {
                    showAlert(error.message, 'error');
                }
                return;
            }

            const exerciseDelete = event.target.closest('[data-exercise-delete]');
            if (exerciseDelete) {
                if (!window.confirm(`Weet je zeker dat je de oefening "${exerciseDelete.dataset.exerciseName}" wilt verwijderen?`)) {
                    return;
                }

                try {
                    await api('exercise-delete', { id: exerciseDelete.dataset.exerciseDelete }, 'POST');
                    await refresh();
                    showAlert('Oefening is verwijderd.');
                } catch (error) {
                    showAlert(error.message, 'error');
                }
                return;
            }

            const planExercise = event.target.closest('[data-plan-exercise]');
            if (planExercise) {
                exerciseChoice.value = planExercise.dataset.planExercise;
                exerciseChoice.dispatchEvent(new Event('change'));
                document.getElementById('exercise-date').value = isoDate(selectedDate);
                activateTab(document.getElementById('schedule-tab'));
                exerciseChoice.focus();
                return;
            }

            const reminderToggle = event.target.closest('[data-reminder-toggle]');
            if (reminderToggle) {
                try {
                    await api('reminder-toggle', { id: reminderToggle.dataset.reminderToggle }, 'POST');
                    await refresh();
                } catch (error) {
                    showAlert(error.message, 'error');
                }
                return;
            }

            const reminderDelete = event.target.closest('[data-reminder-delete]');
            if (reminderDelete) {
                if (!window.confirm(`Weet je zeker dat je de herinnering "${reminderDelete.dataset.reminderTitle}" wilt verwijderen?`)) {
                    return;
                }

                try {
                    await api('reminder-delete', { id: reminderDelete.dataset.reminderDelete }, 'POST');
                    await refresh();
                    showAlert('Herinnering is verwijderd.');
                } catch (error) {
                    showAlert(error.message, 'error');
                }
            }
        });

        document.getElementById('today-weekday').textContent = formatDate(today, { weekday: 'long' });
        document.getElementById('today-date').textContent = formatDate(today, { day: 'numeric', month: 'short' });
        document.getElementById('exercise-date').value = isoDate(today);

        document.getElementById('previous-month').addEventListener('click', () => {
            changeMonth(-1).catch((error) => showAlert(error.message, 'error'));
        });
        document.getElementById('next-month').addEventListener('click', () => {
            changeMonth(1).catch((error) => showAlert(error.message, 'error'));
        });
        document.getElementById('today-button').addEventListener('click', () => {
            selectedDate.setTime(today.getTime());
            displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            loadMonth()
                .then(renderCalendar)
                .catch((error) => showAlert(error.message, 'error'));
        });

        refresh().catch((error) => showAlert(error.message, 'error'));
    })();
</script>
</body>
</html>
