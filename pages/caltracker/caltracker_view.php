<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackCal | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
</head>
<body class="flex min-h-screen flex-col bg-stone-50 text-stone-900 dark:bg-gray-900 dark:text-gray-100">
<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
    <header class="mb-7 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="mb-1 text-sm font-medium text-violet-700 dark:text-violet-300">TrackCal</p>
            <h1 class="text-3xl font-bold tracking-tight">Mijn eetdagboek</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-gray-300">Een handig overzicht van je dagelijkse voeding.</p>
        </div>
        <div class="flex items-center gap-2 rounded-xl border border-stone-200 bg-white p-1.5 dark:border-gray-700 dark:bg-gray-800">
            <button id="previous-day" type="button" aria-label="Vorige dag" class="rounded-lg px-3 py-2 text-stone-600 hover:bg-stone-100 dark:text-gray-200 dark:hover:bg-gray-700">&larr;</button>
            <button id="date-button" type="button" class="min-w-36 rounded-lg px-3 py-2 text-sm font-semibold hover:bg-stone-100 dark:hover:bg-gray-700" aria-live="polite"></button>
            <button id="next-day" type="button" aria-label="Volgende dag" class="rounded-lg px-3 py-2 text-stone-600 hover:bg-stone-100 dark:text-gray-200 dark:hover:bg-gray-700">&rarr;</button>
            <button id="today-button" type="button" class="rounded-lg bg-violet-100 px-3 py-2 text-sm font-semibold text-violet-900 hover:bg-violet-200 dark:bg-violet-900 dark:text-violet-100 dark:hover:bg-violet-800">Vandaag</button>
        </div>
    </header>

    <p id="tracker-message" class="mb-5 text-sm text-violet-800 dark:text-violet-200" role="status" aria-live="polite"></p>

    <div class="grid items-start gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:p-6 dark:border-gray-700 dark:bg-gray-800" aria-labelledby="calories-heading">
                <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="calories-heading" class="text-lg font-semibold">Calorieën</h2>
                        <p class="mt-1 text-sm text-stone-500 dark:text-gray-400">Je dagelijkse energie-inname</p>
                    </div>
                    <span id="calorie-remaining" class="rounded-full bg-violet-50 px-3 py-1 text-sm font-semibold text-violet-800 dark:bg-violet-950 dark:text-violet-200"></span>
                </div>
                <div class="flex items-end gap-2">
                    <p id="calorie-total" class="text-4xl font-bold tracking-tight">0</p>
                    <p class="pb-1 text-sm text-stone-500 dark:text-gray-400">kcal gegeten</p>
                    <p class="ml-auto pb-1 text-sm text-stone-500 dark:text-gray-400">Doel: <span id="calorie-goal-label" class="font-semibold text-stone-800 dark:text-gray-100"></span> kcal</p>
                </div>
                <div class="mt-4 h-3 overflow-hidden rounded-full bg-stone-100 dark:bg-gray-700" role="progressbar" aria-label="Dagelijks caloriedoel" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                    <div id="calorie-progress" class="h-full rounded-full bg-violet-600 transition-all duration-500 dark:bg-violet-400" style="width: 0%"></div>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3 border-t border-stone-100 pt-5 dark:border-gray-700">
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
                    <button id="show-food-form" type="button" class="rounded-lg bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-violet-800 focus:outline-none focus:ring-2 focus:ring-violet-500 focus:ring-offset-2 dark:bg-violet-600 dark:hover:bg-violet-500">
                        <span aria-hidden="true">+</span> Voeding toevoegen
                    </button>
                </div>

                <form id="food-form" class="mb-4 space-y-4 rounded-2xl border border-violet-200 bg-violet-50 p-4 sm:p-5 dark:border-violet-900 dark:bg-gray-800" hidden>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold">Voeding toevoegen</h3>
                            <p class="text-sm text-stone-600 dark:text-gray-300">De voedingswaarden zijn voorbeeldgegevens totdat de database is gekoppeld.</p>
                        </div>
                        <button id="cancel-food-form" type="button" class="rounded-lg px-2 py-1 text-stone-500 hover:bg-white dark:text-gray-300 dark:hover:bg-gray-700" aria-label="Formulier sluiten">&times;</button>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="food-name" class="mb-1 block text-sm font-medium">Naam van het product</label>
                            <input id="food-name" name="food_name" type="text" maxlength="200" required list="food-suggestions" placeholder="bijv. Griekse yoghurt" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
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
                            <select id="meal-type" name="meal_type" required class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                                <option value="breakfast">Ontbijt</option>
                                <option value="lunch">Lunch</option>
                                <option value="dinner">Avondeten</option>
                                <option value="snack">Snack</option>
                            </select>
                        </div>
                        <div>
                            <label for="serving-description" class="mb-1 block text-sm font-medium">Portie</label>
                            <input id="serving-description" name="serving_description" type="text" maxlength="100" placeholder="bijv. 1 kom (150 g)" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-calories" class="mb-1 block text-sm font-medium">Calorieën (kcal)</label>
                            <input id="food-calories" name="calories" type="number" min="0" max="10000" step="1" required placeholder="0" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-protein" class="mb-1 block text-sm font-medium">Eiwitten (g) <span class="font-normal text-stone-500">optioneel</span></label>
                            <input id="food-protein" name="protein_g" type="number" min="0" max="1000" step="0.1" placeholder="0" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-carbs" class="mb-1 block text-sm font-medium">Koolhydraten (g) <span class="font-normal text-stone-500">optioneel</span></label>
                            <input id="food-carbs" name="carbs_g" type="number" min="0" max="1000" step="0.1" placeholder="0" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                        <div>
                            <label for="food-fat" class="mb-1 block text-sm font-medium">Vetten (g) <span class="font-normal text-stone-500">optioneel</span></label>
                            <input id="food-fat" name="fat_g" type="number" min="0" max="1000" step="0.1" placeholder="0" class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit" class="rounded-lg bg-violet-700 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-800 dark:bg-violet-600 dark:hover:bg-violet-500">Toevoegen aan dagboek</button>
                        <button id="cancel-food-entry" type="button" class="rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-medium hover:bg-stone-100 dark:border-gray-600 dark:bg-gray-900 dark:hover:bg-gray-700">Annuleren</button>
                    </div>
                </form>

                <div id="meal-list" class="space-y-4"></div>
            </section>
        </div>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800" aria-labelledby="goal-heading">
                <div class="mb-4">
                    <h2 id="goal-heading" class="font-semibold">Dagelijks doel</h2>
                    <p class="mt-1 text-sm text-stone-500 dark:text-gray-400">Stel je persoonlijke caloriedoel in.</p>
                </div>
                <form id="goal-form" class="flex items-end gap-2">
                    <div class="min-w-0 flex-1">
                        <label for="goal-input" class="mb-1 block text-xs font-medium text-stone-600 dark:text-gray-300">Calorieën per dag</label>
                        <input id="goal-input" type="number" min="500" max="10000" step="50" required class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm focus:border-violet-500 focus:outline-none focus:ring-2 focus:ring-violet-200 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                    </div>
                    <button type="submit" class="rounded-lg border border-stone-300 px-3 py-2 text-sm font-semibold hover:bg-stone-100 dark:border-gray-600 dark:hover:bg-gray-700">Opslaan</button>
                </form>
            </section>

            <section class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800" aria-labelledby="week-heading">
                <div class="mb-5 flex items-start justify-between gap-2">
                    <div>
                        <h2 id="week-heading" class="font-semibold">Deze week</h2>
                        <p class="mt-1 text-sm text-stone-500 dark:text-gray-400">Overzicht van calorieën per dag</p>
                    </div>
                    <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-medium text-stone-600 dark:bg-gray-700 dark:text-gray-300">Voorbeeld</span>
                </div>
                <div id="weekly-chart" class="grid h-36 grid-cols-7 items-end gap-2" aria-label="Calorieën per dag deze week"></div>
                <div class="mt-3 flex items-center justify-between text-xs text-stone-500 dark:text-gray-400">
                    <span>Ma</span><span>Di</span><span>Wo</span><span>Do</span><span>Vr</span><span>Za</span><span>Zo</span>
                </div>
                <p class="mt-4 border-t border-stone-100 pt-3 text-xs leading-relaxed text-stone-500 dark:border-gray-700 dark:text-gray-400">De weekwaarden zijn voorbeelden. Je opgeslagen invoer werkt de balk van vandaag bij.</p>
            </section>

            <section class="rounded-2xl bg-violet-50 p-5 dark:bg-violet-950">
                <h2 class="font-semibold">Een vriendelijke herinnering</h2>
                <p class="mt-2 text-sm leading-relaxed text-stone-600 dark:text-gray-300">Voedingswaarden zijn richtlijnen, geen regels. Wat je nodig hebt kan per dag verschillen.</p>
            </section>
        </aside>
    </div>
</main>

<?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>

<script>
    (() => {
        const storageKey = 'gib-trackcal-demo-v1';
        const today = new Date();
        const todayKey = toDateKey(today);
        let selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        let storageAvailable = true;

        const sampleEntries = [
            { id: 'sample-oatmeal', meal: 'breakfast', name: 'Havermout met bessen', serving: '1 kom', calories: 320, protein: 12, carbs: 54, fat: 7 },
            { id: 'sample-yogurt', meal: 'breakfast', name: 'Griekse yoghurt', serving: '150 g', calories: 130, protein: 17, carbs: 8, fat: 3 },
            { id: 'sample-salad', meal: 'lunch', name: 'Kipsalade', serving: '1 portie', calories: 420, protein: 36, carbs: 28, fat: 18 },
            { id: 'sample-apple', meal: 'snack', name: 'Appel', serving: '1 middelgrote', calories: 95, protein: 0.5, carbs: 25, fat: 0.3 }
        ];
        const defaultState = { goal: 2000, entriesByDate: { [todayKey]: sampleEntries } };
        const validMeals = ['breakfast', 'lunch', 'dinner', 'snack'];

        function toDateKey(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function isValidEntry(entry) {
            return entry
                && typeof entry === 'object'
                && typeof entry.id === 'string'
                && typeof entry.name === 'string'
                && typeof entry.serving === 'string'
                && validMeals.includes(entry.meal)
                && Number.isFinite(entry.calories)
                && entry.calories >= 0
                && ['protein', 'carbs', 'fat'].every((macro) => (
                    Number.isFinite(entry[macro]) && entry[macro] >= 0
                ));
        }

        function loadState() {
            try {
                const saved = localStorage.getItem(storageKey);
                if (!saved) {
                    return defaultState;
                }
                const parsed = JSON.parse(saved);
                const hasValidEntries = parsed
                    && parsed.entriesByDate
                    && typeof parsed.entriesByDate === 'object'
                    && !Array.isArray(parsed.entriesByDate)
                    && Object.values(parsed.entriesByDate).every((entries) => (
                        Array.isArray(entries) && entries.every(isValidEntry)
                    ));
                if (!parsed
                    || typeof parsed !== 'object'
                    || !Number.isFinite(parsed.goal)
                    || parsed.goal < 500
                    || parsed.goal > 10000
                    || !hasValidEntries) {
                    throw new Error('De opgeslagen TrackCal-gegevens hebben een ongeldig formaat.');
                }
                return parsed;
            } catch (error) {
                storageAvailable = false;
                console.error('TrackCal-gegevens konden niet worden geladen:', error);
                document.getElementById('tracker-message').textContent = 'Lokale opslag is niet beschikbaar of bevat ongeldige gegevens. Wijzigingen worden niet bewaard nadat je deze pagina verlaat.';
                return defaultState;
            }
        }

        const state = loadState();

        function saveState() {
            if (!storageAvailable) {
                return;
            }
            try {
                localStorage.setItem(storageKey, JSON.stringify(state));
            } catch (error) {
                storageAvailable = false;
                console.error('TrackCal-gegevens konden niet worden opgeslagen:', error);
                document.getElementById('tracker-message').textContent = 'De gegevens konden niet worden opgeslagen. Wijzigingen worden niet bewaard nadat je deze pagina verlaat.';
            }
        }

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
            chart: document.getElementById('weekly-chart')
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

        function currentEntries() {
            return state.entriesByDate[toDateKey(selectedDate)] || [];
        }

        function renderMeals() {
            const entries = currentEntries();
            elements.mealList.replaceChildren();

            mealOrder.forEach((meal) => {
                const mealEntries = entries.filter((entry) => entry.meal === meal);
                const section = document.createElement('section');
                section.className = 'overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800';

                const heading = document.createElement('div');
                heading.className = 'flex items-center justify-between border-b border-stone-100 px-4 py-3.5 dark:border-gray-700';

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
                    list.className = 'divide-y divide-stone-100 dark:divide-gray-700';

                    mealEntries.forEach((entry) => {
                        const row = document.createElement('li');
                        row.className = 'flex items-center justify-between gap-3 px-4 py-3.5';

                        const details = document.createElement('div');
                        details.className = 'min-w-0';
                        const name = document.createElement('p');
                        name.className = 'truncate text-sm font-medium';
                        name.textContent = entry.name;
                        const serving = document.createElement('p');
                        serving.className = 'mt-0.5 text-xs text-stone-500 dark:text-gray-400';
                        serving.textContent = entry.serving || 'Geen portie opgegeven';
                        details.append(name, serving);

                        const values = document.createElement('div');
                        values.className = 'flex shrink-0 items-center gap-3';
                        const calories = document.createElement('span');
                        calories.className = 'text-sm font-semibold';
                        calories.textContent = `${numberFormat.format(entry.calories)} kcal`;
                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className = 'rounded-lg p-1.5 text-stone-400 hover:bg-red-50 hover:text-red-700 dark:hover:bg-red-950 dark:hover:text-red-300';
                        remove.setAttribute('aria-label', `${entry.name} verwijderen`);
                        remove.textContent = 'Verwijderen';
                        remove.addEventListener('click', () => removeEntry(entry.id));
                        values.append(calories, remove);
                        row.append(details, values);
                        list.append(row);
                    });
                    section.append(list);
                }
                elements.mealList.append(section);
            });
        }

        function renderSummary() {
            const entries = currentEntries();
            const totals = entries.reduce((sum, entry) => ({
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
            const isToday = toDateKey(selectedDate) === todayKey;
            const formatted = new Intl.DateTimeFormat('nl-NL', {
                weekday: 'short',
                month: 'short',
                day: 'numeric'
            }).format(selectedDate);
            elements.dateButton.textContent = isToday ? `Vandaag · ${formatted}` : formatted;
            elements.foodLogDate.textContent = new Intl.DateTimeFormat('nl-NL', {
                month: 'long',
                day: 'numeric',
                year: 'numeric'
            }).format(selectedDate);
        }

        function renderWeeklyChart() {
            elements.chart.replaceChildren();
            const monday = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            monday.setDate(monday.getDate() - ((monday.getDay() + 6) % 7));
            const demoValues = [1680, 1920, 1540, 2100, 1760, 2250, 0];
            const days = ['Ma', 'Di', 'Wo', 'Do', 'Vr', 'Za', 'Zo'];
            const todayIndex = (today.getDay() + 6) % 7;

            days.forEach((day, index) => {
                const date = new Date(monday);
                date.setDate(monday.getDate() + index);
                const isSelectedDay = toDateKey(date) === toDateKey(selectedDate);
                const value = toDateKey(date) === todayKey
                    ? currentEntries().reduce((sum, entry) => sum + entry.calories, 0)
                    : index < todayIndex ? demoValues[index] : 0;
                const column = document.createElement('div');
                column.className = 'flex h-full flex-col items-center justify-end gap-1';
                const bar = document.createElement('div');
                bar.className = `w-full max-w-8 rounded-t-md transition-all ${isSelectedDay ? 'bg-violet-600 dark:bg-violet-400' : 'bg-violet-200 dark:bg-violet-900'}`;
                bar.style.height = `${Math.max(4, Math.min(100, (value / 2500) * 100))}%`;
                bar.title = `${day}: ${numberFormat.format(value)} kcal${index < todayIndex ? ' · voorbeeld' : ''}`;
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
        }

        function removeEntry(id) {
            const key = toDateKey(selectedDate);
            state.entriesByDate[key] = currentEntries().filter((entry) => entry.id !== id);
            saveState();
            render();
            elements.message.textContent = 'Voedingsinvoer verwijderd.';
        }

        function closeFoodForm() {
            elements.foodForm.hidden = true;
            elements.foodForm.reset();
        }

        document.getElementById('previous-day').addEventListener('click', () => {
            selectedDate.setDate(selectedDate.getDate() - 1);
            render();
        });
        document.getElementById('next-day').addEventListener('click', () => {
            selectedDate.setDate(selectedDate.getDate() + 1);
            render();
        });
        document.getElementById('today-button').addEventListener('click', () => {
            selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            render();
        });
        elements.dateButton.addEventListener('click', () => {
            const picker = document.createElement('input');
            picker.type = 'date';
            picker.value = toDateKey(selectedDate);
            picker.setAttribute('aria-label', 'Kies een datum voor je dagboek');
            picker.className = 'fixed left-1/2 top-20 z-50 -translate-x-1/2 rounded-lg border border-stone-300 bg-white p-3 shadow-xl dark:border-gray-600 dark:bg-gray-800 dark:text-white';
            picker.addEventListener('change', () => {
                if (picker.value) {
                    const [year, month, day] = picker.value.split('-').map(Number);
                    selectedDate = new Date(year, month - 1, day);
                    render();
                }
                picker.remove();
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

        elements.foodForm.addEventListener('submit', (event) => {
            event.preventDefault();
            if (!elements.foodForm.reportValidity()) {
                return;
            }

            const form = new FormData(elements.foodForm);
            const entry = {
                id: `food-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`,
                meal: form.get('meal_type'),
                name: form.get('food_name').trim(),
                serving: form.get('serving_description').trim(),
                calories: Number(form.get('calories')),
                protein: Number(form.get('protein_g')) || 0,
                carbs: Number(form.get('carbs_g')) || 0,
                fat: Number(form.get('fat_g')) || 0
            };
            const key = toDateKey(selectedDate);
            if (!state.entriesByDate[key]) {
                state.entriesByDate[key] = [];
            }
            state.entriesByDate[key].push(entry);
            saveState();
            closeFoodForm();
            render();
            elements.message.textContent = `${entry.name} toegevoegd aan je dagboek.`;
        });

        document.getElementById('goal-form').addEventListener('submit', (event) => {
            event.preventDefault();
            const goal = Number(elements.goalInput.value);
            if (!Number.isFinite(goal) || goal < 500 || goal > 10000) {
                elements.goalInput.setCustomValidity('Kies een dagelijks doel tussen 500 en 10.000 calorieën.');
                elements.goalInput.reportValidity();
                return;
            }
            elements.goalInput.setCustomValidity('');
            state.goal = goal;
            saveState();
            render();
            elements.message.textContent = 'Dagelijks caloriedoel bijgewerkt.';
        });
        elements.goalInput.addEventListener('input', () => elements.goalInput.setCustomValidity(''));

        render();
    })();
</script>
</body>
</html>
