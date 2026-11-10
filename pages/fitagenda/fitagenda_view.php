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
                    <p id="next-exercise-detail" class="mt-1 text-sm">Plan een training in</p>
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

                <div class="mt-6 border-t border-neutral-200 pt-4 dark:border-gray-600">
                    <h3 id="day-details-heading" class="mb-3 font-semibold">Gekozen dag</h3>
                    <div id="day-details-list" class="space-y-3"></div>
                </div>
            </section>

            <aside class="space-y-4">
                <?php $todayTrainings = GetTodayWorkoutSqedual((int) $_SESSION['id']); ?>
                <section id="summary" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="mb-3 font-semibold">Vandaag</h2>
                    <div id="today-list" class="space-y-2 text-sm">
                        <?php if (count($todayTrainings) === 0): ?>
                            <p class="text-neutral-600 dark:text-gray-300">Geen training gepland voor vandaag.</p>
                        <?php else: ?>
                            <?php foreach ($todayTrainings as $training): ?>
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-neutral-600 dark:text-gray-300">
                                        <?= htmlspecialchars($training['title']) ?>
                                        (<?= htmlspecialchars(substr($training['starts_at'], 11, 5)) ?>)
                                    </span>
                                    <span class="font-semibold">
                                        <?= $training['status'] === 'completed' ? 'Afgerond' : ($training['sets'] !== null ? (int) $training['sets'] . ' sets' : 'Gepland') ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <dl class="mt-4 space-y-2.5 border-t border-neutral-200 pt-4 text-sm dark:border-gray-600">
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Afgerond</dt><dd id="stat-completed" class="font-semibold">0 / 0</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Volgende herinnering</dt><dd id="stat-reminder" class="font-semibold">&ndash;</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Calorieën</dt><dd id="stat-calories" class="font-semibold">0</dd></div>
                    </dl>
                    <p id="summary-message" class="mt-3 text-sm" role="status" aria-live="polite" hidden></p>
                </section>

                <section id="upcoming" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="upcoming-heading">
                    <h2 id="upcoming-heading" class="mb-3 font-semibold">Binnenkort</h2>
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
                        <button type="button" data-open-tab="schedule-tab" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Oefening plannen</button>
                    </div>
                </div>
                <form id="create-exercise-form" class="mb-6 space-y-4 rounded-lg border border-neutral-200 bg-neutral-50 p-4 sm:p-5 dark:border-gray-600 dark:bg-gray-700" hidden>
                    <div>
                        <h3 class="font-semibold">Eigen oefening aanmaken</h3>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Voeg een oefening toe die nog niet in de lijst staat. Eigen oefeningen worden opgeslagen in je account.</p>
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
                    <div id="user-exercises" class="contents"></div>
                </div>
            </div>
        </section>

        <section id="schedule-panel" role="tabpanel" aria-labelledby="schedule-tab" tabindex="0" hidden>
            <div class="mx-auto max-w-2xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <h2 class="text-lg font-semibold">Oefening plannen</h2>
                <p class="mb-5 text-sm text-neutral-600 dark:text-gray-300">Voeg een training toe aan je schema. Je planning wordt opgeslagen in je agenda.</p>
                <form id="schedule-form" class="space-y-4">
                    <div>
                        <label for="exercise-choice" class="mb-1 block text-sm font-medium">Oefening</label>
                        <select id="exercise-choice" name="title" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            <optgroup label="Standaardoefeningen">
                                <option value="Opdrukken" data-sets="3" data-target="12 herhalingen">Opdrukken</option>
                                <option value="Kniebuigingen" data-sets="3" data-target="12 herhalingen">Kniebuigingen</option>
                                <option value="Plank" data-sets="3" data-target="45 sec.">Plank</option>
                                <option value="Uitstappen" data-sets="3" data-target="12 herhalingen">Uitstappen</option>
                                <option value="Roeien met dumbbells" data-sets="3" data-target="10 herhalingen">Roeien met dumbbells</option>
                                <option value="Spreidsprongen" data-sets="3" data-target="30 sec.">Spreidsprongen</option>
                            </optgroup>
                            <optgroup id="user-exercise-group" label="Mijn oefeningen"></optgroup>
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-date" class="mb-1 block text-sm font-medium">Datum</label>
                            <input id="exercise-date" name="date" type="date" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-time" class="mb-1 block text-sm font-medium">Tijd</label>
                            <input id="exercise-time" name="time" type="time" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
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
                    <p id="schedule-message" class="text-sm" role="status" aria-live="polite" hidden></p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Opslaan in agenda</button>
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
                    <button id="focus-reminder-form" type="button" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Herinnering toevoegen</button>
                </div>
                <form id="reminder-form" class="mb-5 grid gap-3 rounded-lg border border-neutral-200 bg-neutral-50 p-4 sm:grid-cols-4 dark:border-gray-600 dark:bg-gray-700">
                    <div class="sm:col-span-2">
                        <label for="reminder-title" class="mb-1 block text-sm font-medium">Naam</label>
                        <input id="reminder-title" name="title" type="text" maxlength="100" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="bijv. Ochtendtraining">
                    </div>
                    <div>
                        <label for="reminder-time" class="mb-1 block text-sm font-medium">Tijd</label>
                        <input id="reminder-time" name="time" type="time" value="18:00" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    </div>
                    <div>
                        <label for="reminder-weekdays" class="mb-1 block text-sm font-medium">Dagen</label>
                        <select id="reminder-weekdays" name="weekdays" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            <option value="1,2,3,4,5">Elke werkdag</option>
                            <option value="1,2,3,4,5,6,7">Elke dag</option>
                            <option value="6,7">Weekend</option>
                            <option value="1">Maandag</option>
                            <option value="2">Dinsdag</option>
                            <option value="3">Woensdag</option>
                            <option value="4">Donderdag</option>
                            <option value="5">Vrijdag</option>
                            <option value="6">Zaterdag</option>
                            <option value="7">Zondag</option>
                        </select>
                    </div>
                    <div class="sm:col-span-4">
                        <p id="reminder-message" class="mb-3 text-sm" role="status" aria-live="polite" hidden></p>
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Opslaan</button>
                    </div>
                </form>
                <div id="reminders-list" class="space-y-3"></div>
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

﻿        const createExerciseForm = document.getElementById('create-exercise-form');
        const exerciseLibrary = document.getElementById('user-exercises');
        const exerciseChoice = document.getElementById('exercise-choice');
        const userExerciseGroup = document.getElementById('user-exercise-group');
        const createExerciseMessage = document.getElementById('create-exercise-message');
        const exerciseLibraryMessage = document.getElementById('exercise-library-message');
        const scheduleForm = document.getElementById('schedule-form');
        const scheduleMessage = document.getElementById('schedule-message');
        const summaryMessage = document.getElementById('summary-message');
        const todayList = document.getElementById('today-list');
        const reminderForm = document.getElementById('reminder-form');
        const reminderMessage = document.getElementById('reminder-message');
        const API = 'fitagenda_verwerk.php';

        let csrf = '';
        let exercises = [];
        let upcomingEvents = [];
        let reminderList = [];
        let monthEvents = [];
        let stats = null;

        const pad = (value) => String(value).padStart(2, '0');
        const dateKey = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
        const nowKey = () => {
            const now = new Date();
            return `${dateKey(now)} ${pad(now.getHours())}:${pad(now.getMinutes())}:00`;
        };

        function showMessage(element, text, ok) {
            element.textContent = text;
            element.className = ok
                ? 'text-sm text-green-800 dark:text-green-300'
                : 'text-sm text-red-700 dark:text-red-400';
            element.hidden = false;
        }

        async function apiRequest(action, options = {}) {
            const params = new URLSearchParams({ action });
            Object.entries(options.query ?? {}).forEach(([key, value]) => params.set(key, value));

            const response = await fetch(`${API}?${params}`, {
                method: options.body ? 'POST' : 'GET',
                body: options.body,
                credentials: 'same-origin',
            });

            if (response.status === 401) {
                window.location.href = '../signInPage/signInPage.php';
                throw new Error('Niet ingelogd');
            }

            return response.json();
        }

        function postData(action, data) {
            const body = new FormData();
            Object.entries(data).forEach(([key, value]) => body.append(key, value ?? ''));
            body.append('action', action);
            body.append('csrf', csrf);
            return body;
        }

        async function mutate(action, data, messageElement) {
            try {
                const result = await apiRequest(action, { body: postData(action, data) });

                if (messageElement) {
                    showMessage(messageElement, result.message, result.ok);
                }

                if (result.ok) {
                    await loadAll();
                }

                return result;
            } catch (error) {
                if (messageElement) {
                    showMessage(messageElement, 'Opslaan is mislukt. Probeer het opnieuw.', false);
                }
                return { ok: false, message: '', data: {} };
            }
        }

        function exerciseCard(exercise) {
            const card = document.createElement('article');
            card.className = 'rounded-lg bg-neutral-100 p-4 dark:bg-gray-700';

            const category = document.createElement('p');
            category.className = 'mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300';
            category.textContent = exercise.category;

            const title = document.createElement('h3');
            title.className = 'font-semibold';
            title.textContent = exercise.name;

            const description = document.createElement('p');
            description.className = 'mt-2 text-sm text-neutral-600 dark:text-gray-300';
            description.textContent = exercise.description || 'Eigen oefening';

            const target = document.createElement('p');
            target.className = 'mt-3 text-sm';
            target.textContent = `${exercise.sets} sets · ${exercise.target}`;

            card.append(category, title, description, target);

            return card;
        }

        function renderExercises() {
            exerciseLibrary.replaceChildren();
            userExerciseGroup.replaceChildren();

            exercises.forEach((exercise) => {
                exerciseLibrary.append(exerciseCard(exercise));

                const option = document.createElement('option');
                option.value = exercise.name;
                option.textContent = exercise.name;
                option.dataset.sets = exercise.sets;
                option.dataset.target = exercise.target;
                userExerciseGroup.append(option);
            });
        }

        function renderToday() {
            const key = dateKey(new Date());
            const items = upcomingEvents
                .filter((event) => event.date === key)
                .sort((a, b) => a.time.localeCompare(b.time));

            todayList.replaceChildren();

            if (items.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-neutral-600 dark:text-gray-300';
                empty.textContent = 'Geen training gepland voor vandaag.';
                todayList.append(empty);
                return;
            }

            items.forEach((event) => {
                const row = document.createElement('div');
                row.className = 'flex items-center justify-between gap-3 rounded-lg border border-neutral-200 px-3 py-2 dark:border-gray-600';

                const info = document.createElement('div');
                info.className = 'min-w-0';

                const title = document.createElement('p');
                title.className = 'truncate font-medium';
                title.textContent = event.title;

                const detail = document.createElement('p');
                detail.className = 'text-xs text-neutral-500 dark:text-gray-400';
                const parts = [event.time];
                if (event.sets !== null) {
                    parts.push(`${event.sets} sets`);
                }
                if (event.target) {
                    parts.push(event.target);
                }
                detail.textContent = parts.join(' \u00b7 ');

                info.append(title, detail);

                const done = event.status === 'completed';
                const button = document.createElement('button');
                button.type = 'button';
                button.className = done
                    ? 'shrink-0 rounded-lg border border-emerald-300 bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700 hover:bg-emerald-100 dark:border-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-200 dark:hover:bg-emerald-900'
                    : 'shrink-0 rounded-lg bg-neutral-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-neutral-700';
                button.textContent = done ? 'Ongedaan maken' : 'Afronden';
                button.setAttribute('aria-label', done ? `${event.title} weer op gepland zetten` : `${event.title} afronden`);
                button.addEventListener('click', () => mutate('event-status', {
                    id: event.id,
                    status: done ? 'planned' : 'completed',
                }, summaryMessage));

                row.append(info, button);
                todayList.append(row);
            });
        }

        function renderUpcoming() {
            const list = document.getElementById('upcoming-list');
            list.replaceChildren();

            if (upcomingEvents.length === 0) {
                const empty = document.createElement('li');
                empty.className = 'rounded-lg bg-neutral-100 p-3 text-sm text-neutral-600 dark:bg-gray-700 dark:text-gray-300';
                empty.textContent = 'Nog geen trainingen ingepland.';
                list.append(empty);
                return;
            }

            upcomingEvents.slice(0, 6).forEach((event) => {
                const item = document.createElement('li');
                item.className = 'rounded-lg bg-neutral-100 p-3 dark:bg-gray-700';

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'w-full text-left';
                button.addEventListener('click', () => {
                    activateTab(document.getElementById('calendar-tab'));
                    selectDate(event.date);
                });

                const day = document.createElement('p');
                day.className = 'font-semibold';
                day.textContent = `${formatDate(new Date(event.date + 'T00:00:00'), { weekday: 'long', day: 'numeric', month: 'short' })} · ${event.time}`;

                const detail = document.createElement('p');
                detail.className = 'text-sm text-neutral-700 dark:text-gray-300';
                detail.textContent = `${event.title} · ${event.sets ?? '?'} sets · ${event.target ?? ''}${event.status === 'completed' ? ' · afgerond' : ''}`;

                button.append(day, detail);
                item.append(button);
                list.append(item);
            });
        }

        function renderReminders() {
            const list = document.getElementById('reminders-list');
            list.replaceChildren();

            if (reminderList.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-sm text-neutral-600 dark:text-gray-300';
                empty.textContent = 'Je hebt nog geen herinneringen.';
                list.append(empty);
                return;
            }

            reminderList.forEach((reminder) => {
                const item = document.createElement('article');
                item.className = 'flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700';

                const info = document.createElement('div');

                const title = document.createElement('h3');
                title.className = 'font-semibold';
                title.textContent = reminder.title;

                const detail = document.createElement('p');
                detail.className = 'text-sm text-neutral-600 dark:text-gray-300';
                detail.textContent = `${reminder.schedule} · ${reminder.time}`;

                info.append(title, detail);

                const actions = document.createElement('div');
                actions.className = 'flex flex-wrap items-center gap-2';

                const badge = document.createElement('span');
                badge.className = reminder.active
                    ? 'rounded-full bg-amber-100 px-3 py-1 text-xs font-medium dark:text-gray-900'
                    : 'rounded-full bg-neutral-200 px-3 py-1 text-xs font-medium text-neutral-600 dark:bg-gray-600 dark:text-gray-200';
                badge.textContent = reminder.active ? 'Actief' : 'Gepauzeerd';

                const toggle = document.createElement('button');
                toggle.type = 'button';
                toggle.className = 'rounded-lg border border-neutral-300 px-3 py-1 text-xs hover:bg-neutral-200 dark:border-gray-600 dark:hover:bg-gray-600';
                toggle.textContent = reminder.active ? 'Pauzeren' : 'Activeren';
                toggle.addEventListener('click', () => mutate('reminder-toggle', { id: reminder.id }, reminderMessage));

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'rounded-lg border border-red-300 px-3 py-1 text-xs text-red-700 hover:bg-red-50 dark:border-red-500 dark:text-red-300 dark:hover:bg-gray-600';
                remove.textContent = 'Verwijderen';
                remove.addEventListener('click', () => mutate('reminder-delete', { id: reminder.id }, reminderMessage));

                actions.append(badge, toggle, remove);
                item.append(info, actions);
                list.append(item);
            });
        }

        function renderStats() {
            if (!stats) {
                return;
            }

            document.getElementById('stat-completed').textContent = `${stats.today_completed} / ${stats.today_total}`;
            document.getElementById('stat-calories').textContent = String(stats.calories);
            document.getElementById('streak-days').textContent = String(stats.streak);

            const reminderCell = document.getElementById('stat-reminder');

            if (!stats.next_reminder) {
                reminderCell.textContent = '\u2013';
                return;
            }

            const moment = new Date(stats.next_reminder.replace(' ', 'T'));
            const clock = moment.toLocaleTimeString('nl-NL', { hour: '2-digit', minute: '2-digit' });

            reminderCell.textContent = dateKey(moment) === dateKey(new Date())
                ? clock
                : `${formatDate(moment, { weekday: 'short' })} ${clock}`;
        }

        function renderNextExercise() {
            const title = document.getElementById('next-exercise-title');
            const detail = document.getElementById('next-exercise-detail');
            const next = upcomingEvents.find((event) => event.status === 'planned' && event.starts_at >= nowKey())
                ?? upcomingEvents.find((event) => event.status === 'planned')
                ?? null;

            if (!next) {
                title.textContent = 'Nog niets gepland';
                detail.textContent = 'Plan een training in';
                return;
            }

            title.textContent = next.title;
            detail.textContent = `${formatDate(new Date(next.date + 'T00:00:00'), { weekday: 'short', day: 'numeric', month: 'short' })} · ${next.time} · ${next.sets ?? '?'} sets · ${next.target ?? ''}`;
        }

        function renderDayDetails() {
            const list = document.getElementById('day-details-list');
            const heading = document.getElementById('day-details-heading');
            const events = monthEvents.filter((event) => event.date === dateKey(selectedDate));

            heading.textContent = `Gekozen dag · ${formatDate(selectedDate, { weekday: 'long', day: 'numeric', month: 'long' })}`;
            list.replaceChildren();

            if (events.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-sm text-neutral-600 dark:text-gray-300';
                empty.textContent = 'Geen training gepland op deze dag.';
                list.append(empty);
                return;
            }

            events.forEach((event) => list.append(eventEditor(event)));
        }

        function eventEditor(event) {
            const form = document.createElement('form');
            form.className = 'space-y-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700';

            const header = document.createElement('div');
            header.className = 'flex flex-wrap items-center justify-between gap-2';

            const title = document.createElement('h4');
            title.className = 'font-semibold';
            title.textContent = event.title;

            const badge = document.createElement('span');
            badge.className = event.status === 'completed'
                ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-200'
                : 'rounded-full bg-amber-100 px-3 py-1 text-xs font-medium dark:text-gray-900';
            badge.textContent = event.status === 'completed' ? 'Afgerond' : 'Gepland';

            header.append(title, badge);

            const inputClass = 'mt-1 w-full rounded-lg border border-neutral-300 bg-white px-2 py-1.5 text-sm dark:border-gray-600 dark:bg-gray-800 dark:text-white';

            const field = (labelText, input) => {
                const label = document.createElement('label');
                label.className = 'block text-xs font-medium text-neutral-600 dark:text-gray-300';
                input.className = inputClass;
                label.append(labelText, input);
                return label;
            };

            const nameInput = document.createElement('input');
            nameInput.type = 'text';
            nameInput.maxLength = 200;
            nameInput.required = true;
            nameInput.value = event.title;

            const dateInput = document.createElement('input');
            dateInput.type = 'date';
            dateInput.required = true;
            dateInput.value = event.date;

            const timeInput = document.createElement('input');
            timeInput.type = 'time';
            timeInput.required = true;
            timeInput.value = event.time;

            const setsInput = document.createElement('input');
            setsInput.type = 'number';
            setsInput.min = '1';
            setsInput.max = '100';
            setsInput.required = true;
            setsInput.value = event.sets ?? 3;

            const targetInput = document.createElement('input');
            targetInput.type = 'text';
            targetInput.maxLength = 40;
            targetInput.required = true;
            targetInput.value = event.target ?? '';

            const grid = document.createElement('div');
            grid.className = 'grid gap-2 sm:grid-cols-2';
            grid.append(
                field('Oefening', nameInput),
                field('Datum', dateInput),
                field('Tijd', timeInput),
                field('Sets', setsInput),
                field('Herhalingen of duur', targetInput)
            );

            const message = document.createElement('p');
            message.className = 'text-sm';
            message.hidden = true;

            const actions = document.createElement('div');
            actions.className = 'flex flex-wrap gap-2';

            const save = document.createElement('button');
            save.type = 'submit';
            save.className = 'rounded-lg bg-neutral-800 px-3 py-1.5 text-xs font-medium text-white hover:bg-neutral-700';
            save.textContent = 'Opslaan';

            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'rounded-lg border border-neutral-300 px-3 py-1.5 text-xs hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600';
            toggle.textContent = event.status === 'completed' ? 'Terug naar gepland' : 'Afgerond';
            toggle.addEventListener('click', () => mutate('event-status', {
                id: event.id,
                status: event.status === 'completed' ? 'planned' : 'completed',
            }, message));

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'rounded-lg border border-red-300 px-3 py-1.5 text-xs text-red-700 hover:bg-red-50 dark:border-red-500 dark:text-red-300 dark:hover:bg-gray-600';
            remove.textContent = 'Verwijderen';
            remove.addEventListener('click', () => mutate('event-delete', { id: event.id }, message));

            actions.append(save, toggle, remove);
            form.append(header, grid, message, actions);

            form.addEventListener('submit', (submitEvent) => {
                submitEvent.preventDefault();

                if (!form.reportValidity()) {
                    return;
                }

                mutate('event-update', {
                    id: event.id,
                    title: nameInput.value.trim(),
                    date: dateInput.value,
                    time: timeInput.value,
                    sets: setsInput.value,
                    target: targetInput.value.trim(),
                }, message);
            });

            return form;
        }

        function selectDate(value) {
            const [year, month, day] = value.split('-').map(Number);
            selectedDate.setFullYear(year, month - 1, day);
            displayedMonth = new Date(year, month - 1, 1);
            renderCalendar();
            loadMonth();
        }

        async function loadMonth() {
            const firstDay = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth(), 1);
            const mondayOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(displayedMonth.getFullYear(), displayedMonth.getMonth() + 1, 0).getDate();
            const cellCount = Math.ceil((mondayOffset + daysInMonth) / 7) * 7;
            const from = new Date(firstDay.getFullYear(), firstDay.getMonth(), 1 - mondayOffset);
            const to = new Date(from.getFullYear(), from.getMonth(), from.getDate() + cellCount);

            try {
                const result = await apiRequest('calendar', { query: { from: dateKey(from), to: dateKey(to) } });

                if (!result.ok) {
                    return;
                }

                monthEvents = result.data.events;
                renderCalendar();
                renderDayDetails();
            } catch (error) {
                console.error(error);
            }
        }

        async function loadAll() {
            try {
                const result = await apiRequest('list');

                if (!result.ok) {
                    return;
                }

                csrf = result.data.csrf;
                exercises = result.data.exercises;
                upcomingEvents = result.data.events;
                reminderList = result.data.reminders;
                stats = result.data.stats;

                renderExercises();
                renderToday();
                renderUpcoming();
                renderReminders();
                renderStats();
                renderNextExercise();
                await loadMonth();
            } catch (error) {
                console.error(error);
            }
        }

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

        document.getElementById('focus-reminder-form').addEventListener('click', () => {
            document.getElementById('reminder-title').focus();
        });

        createExerciseForm.addEventListener('submit', async (submitEvent) => {
            submitEvent.preventDefault();
            createExerciseMessage.hidden = true;

            const name = document.getElementById('custom-exercise-name').value.trim();
            const duplicate = Array.from(exerciseChoice.options)
                .some((option) => option.value.toLowerCase() === name.toLowerCase());

            if (duplicate) {
                createExerciseMessage.textContent = 'Er staat al een oefening met deze naam in de lijst.';
                createExerciseMessage.hidden = false;
                document.getElementById('custom-exercise-name').focus();
                return;
            }

            const body = new FormData(createExerciseForm);
            body.append('action', 'exercise');
            body.append('csrf', csrf);

            try {
                const result = await apiRequest('exercise', { body });

                if (!result.ok) {
                    createExerciseMessage.textContent = result.message;
                    createExerciseMessage.hidden = false;
                    return;
                }

                const exercise = result.data.exercise;
                createExerciseForm.reset();
                createExerciseForm.hidden = true;
                exerciseLibraryMessage.textContent = result.message;

                await loadAll();

                exerciseChoice.value = exercise.name;
                document.getElementById('exercise-sets').value = exercise.sets;
                document.getElementById('exercise-reps').value = exercise.target;
            } catch (error) {
                createExerciseMessage.textContent = 'Opslaan is mislukt. Probeer het opnieuw.';
                createExerciseMessage.hidden = false;
            }
        });

        exerciseChoice.addEventListener('change', () => {
            const option = exerciseChoice.selectedOptions[0];

            if (option?.dataset.sets) {
                document.getElementById('exercise-sets').value = option.dataset.sets;
            }
            if (option?.dataset.target) {
                document.getElementById('exercise-reps').value = option.dataset.target;
            }
        });

        document.getElementById('exercise-date').value = dateKey(new Date());

        scheduleForm.addEventListener('submit', async (submitEvent) => {
            submitEvent.preventDefault();
            scheduleMessage.hidden = true;

            if (!scheduleForm.reportValidity()) {
                return;
            }

            const formData = new FormData(scheduleForm);

            await mutate('plan', {
                title: formData.get('title'),
                date: formData.get('date'),
                time: formData.get('time'),
                sets: formData.get('sets'),
                target: formData.get('target'),
            }, scheduleMessage);
        });

        reminderForm.addEventListener('submit', async (submitEvent) => {
            submitEvent.preventDefault();
            reminderMessage.hidden = true;

            if (!reminderForm.reportValidity()) {
                return;
            }

            const result = await mutate('reminder', {
                title: document.getElementById('reminder-title').value.trim(),
                time: document.getElementById('reminder-time').value,
                weekdays: document.getElementById('reminder-weekdays').value,
            }, reminderMessage);

            if (result.ok) {
                reminderForm.reset();
                document.getElementById('reminder-time').value = '18:00';
            }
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
                dayButton.className = 'flex aspect-square flex-col items-center justify-center rounded-lg text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400 dark:focus:ring-amber-300 ';
                dayButton.className += isSelected
                    ? 'bg-amber-200 font-semibold text-neutral-900 dark:bg-violet-800 dark:text-white'
                    : isCurrentMonth
                        ? 'bg-neutral-100 hover:bg-neutral-200 dark:bg-gray-700 dark:hover:bg-gray-600'
                        : 'bg-neutral-50 text-neutral-400 hover:bg-neutral-100 dark:bg-gray-800 dark:text-gray-500 dark:hover:bg-gray-700';
                if (isToday && !isSelected) {
                    dayButton.className += ' ring-1 ring-amber-400';
                }

                const dayEvents = monthEvents.filter((event) => event.date === dateKey(date));
                const dayNumber = document.createElement('span');
                dayNumber.textContent = String(date.getDate());
                dayButton.append(dayNumber);

                if (dayEvents.length > 0) {
                    const badge = document.createElement('span');
                    badge.className = 'mt-0.5 rounded-full bg-amber-500 px-1.5 text-[10px] font-semibold text-white';
                    badge.textContent = String(dayEvents.length);
                    dayButton.append(badge);
                }

                const eventLabel = dayEvents.length === 0 ? '' : `, ${dayEvents.length} training(en)`;
                dayButton.setAttribute('aria-label', formatDate(date, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' }) + eventLabel);
                dayButton.setAttribute('aria-pressed', String(isSelected));
                dayButton.addEventListener('click', () => {
                    selectedDate.setTime(date.getTime());
                    renderCalendar();
                    renderDayDetails();
                });
                calendarDays.append(dayButton);
            }
        }

        document.getElementById('today-weekday').textContent = formatDate(today, { weekday: 'long' });
        document.getElementById('today-date').textContent = formatDate(today, { day: 'numeric', month: 'short' });

        document.getElementById('previous-month').addEventListener('click', () => {
            displayedMonth.setMonth(displayedMonth.getMonth() - 1);
            renderCalendar();
            loadMonth();
        });
        document.getElementById('next-month').addEventListener('click', () => {
            displayedMonth.setMonth(displayedMonth.getMonth() + 1);
            renderCalendar();
            loadMonth();
        });
        document.getElementById('today-button').addEventListener('click', () => {
            selectedDate.setTime(today.getTime());
            displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            renderCalendar();
            loadMonth();
        });

        renderCalendar();
        loadAll();
    })();
</script>
</body>
</html>
