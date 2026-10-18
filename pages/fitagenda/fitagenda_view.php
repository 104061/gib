<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>FitAgenda | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
</head>
    <style>
    body {
        min-height: 100vh;
        min-height: 100dvh;
        display: flex;
        flex-direction: column;
    }

    body > main {
        flex: 1;
    }

    body > .footer {
        flex-shrink: 0;
        width: 100%;
        margin-top: auto;
    }

    footer {
        position: static;
        width: 100%;
        max-width: none;
        height: auto;
        min-height: 0;
        margin: 0;
        box-sizing: border-box;
    }

    .rainbow-bg{
        animation: rainbow-bg 2.5s linear;
        animation-iteration-count: infinite;
    }

    @keyframes rainbow-bg{
        100%,0%{
            background-color: rgb(255,0,0);
        }
        8%{
            background-color: rgb(255,127,0);
        }
        16%{
            background-color: rgb(255,255,0);
        }
        25%{
            background-color: rgb(127,255,0);
        }
        33%{
            background-color: rgb(0,255,0);
        }
        41%{
            background-color: rgb(0,255,127);
        }
        50%{
            background-color: rgb(0,255,255);
        }
        58%{
            background-color: rgb(0,127,255);
        }
        66%{
            background-color: rgb(0,0,255);
        }
        75%{
            background-color: rgb(127,0,255);
        }
        83%{
            background-color: rgb(255,0,255);
        }
        91%{
            background-color: rgb(255,0,127);
        }
    }
</style>
<body class="min-h-screen bg-white text-neutral-800 dark:bg-gray-900 dark:text-gray-100">
<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<main class="bg-linear-to-b from-amber-200 via-white to-white dark:from-violet-950 dark:via-gray-900 dark:to-gray-600">
    <section
            class="px-4 py-8 sm:px-6 lg:px-8"
            aria-labelledby="plan-heading"
    >
    <div class="mx-auto max-w-6xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm text-neutral-600 dark:text-gray-300">Locked view</p>
                    <h1 id="plan-heading" class="font-semibold">Today's plan</h1>
                </div>
                <a href="#calendar" class="inline-flex items-center gap-2 text-sm hover:underline">
                    <span aria-hidden="true">&times;</span>
                    View full schedule
                </a>
            </div>
            <div class="grid gap-3 md:grid-cols-3">
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Today</p>
                    <p id="today-weekday" class="font-semibold"></p>
                    <p id="today-date" class="mt-1 text-sm"></p>
                </article>
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Streak</p>
                    <p class="font-semibold">12 days</p>
                    <p class="mt-1 text-sm">Keep it going</p>
                </article>
                <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                    <p class="mb-1 text-sm text-neutral-600 dark:text-gray-300">Next exercise</p>
                    <p class="font-semibold">Squats</p>
                    <p class="mt-1 text-sm">3 sets · 12 reps</p>
                </article>
            </div>
        </div>
    </section>

    <section class=" mx-auto max-w-6xl px-4 py-7 sm:px-6 lg:px-8" aria-label="FitAgenda">
        <div class="mb-6 flex flex-wrap gap-1" role="tablist" aria-label="FitAgenda sections">
            <button id="calendar-tab" type="button" role="tab" aria-selected="true" aria-controls="calendar-panel" tabindex="0" class="rounded-lg bg-neutral-100 px-3 py-2 text-sm font-medium dark:bg-gray-700">Calendar</button>
            <button id="exercises-tab" type="button" role="tab" aria-selected="false" aria-controls="exercises-panel" tabindex="-1" class="rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700">Exercise library</button>
            <button id="schedule-tab" type="button" role="tab" aria-selected="false" aria-controls="schedule-panel" tabindex="-1" class="rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700">Schedule exercise</button>
            <button id="reminders-tab" type="button" role="tab" aria-selected="false" aria-controls="reminders-panel" tabindex="-1" class="rounded-lg px-3 py-2 text-sm hover:bg-neutral-100 dark:hover:bg-gray-700">Reminders</button>
        </div>

        <section id="calendar-panel" role="tabpanel" aria-labelledby="calendar-tab" tabindex="0">
            <div class="grid items-start gap-5 lg:grid-cols-3">
            <section id="calendar" class="rounded-lg border border-neutral-200 bg-white p-4 sm:p-6 lg:col-span-2 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="calendar-heading">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 id="calendar-heading" class="font-semibold">Calendar</h2>
                        <p id="calendar-month" class="text-neutral-600 dark:text-gray-300" aria-live="polite"></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button id="previous-month" type="button" class="rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Previous</button>
                        <button id="today-button" type="button" class="rounded-lg bg-neutral-800 px-3 py-1.5 text-sm text-white hover:bg-neutral-700">Today</button>
                        <button id="next-month" type="button" class="rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Next</button>
                    </div>
                </div>
                <div class="grid grid-cols-7 gap-2 text-center text-sm text-neutral-600 dark:text-gray-300" aria-hidden="true">
                    <span class="py-1">Mon</span>
                    <span class="py-1">Tue</span>
                    <span class="py-1">Wed</span>
                    <span class="py-1">Thu</span>
                    <span class="py-1">Fri</span>
                    <span class="py-1">Sat</span>
                    <span class="py-1">Sun</span>
                </div>
                <div id="calendar-days" class="mt-2 grid grid-cols-7 gap-2" role="group" aria-label="Choose a date"></div>
            </section>

            <aside class="space-y-4">
                <section id="summary" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="summary-heading">
                    <h2 id="summary-heading" class="mb-3 font-semibold">Today's summary</h2>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Completed</dt><dd class="font-semibold">1 / 3</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Next reminder</dt><dd class="font-semibold">6:30 PM</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-neutral-600 dark:text-gray-300">Calories</dt><dd class="font-semibold">420</dd></div>
                    </dl>
                    <button type="button" class="mt-4 w-full rounded-lg bg-neutral-800 px-4 py-2.5 text-sm font-medium text-white hover:bg-neutral-700">Log workout</button>
                </section>

                <section id="upcoming" class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="upcoming-heading">
                    <h2 id="upcoming-heading" class="mb-3 font-semibold">Upcoming</h2>
                    <ul class="space-y-3">
                        <li class="rounded-xs bg-neutral-100 p-3 dark:bg-gray-700">
                            <p class="font-semibold">Tuesday</p>
                            <p class="text-sm text-neutral-700 dark:text-gray-300">Push-ups · 3 sets · 12 reps</p>
                        </li>
                        <li class="rounded-xs bg-neutral-100 p-3 dark:bg-gray-700">
                            <p class="font-semibold">Wednesday</p>
                            <p class="text-sm text-neutral-700 dark:text-gray-300">Lunges · 3 sets · 12 reps</p>
                        </li>
                        <li class="rounded-xs bg-neutral-100 p-3 dark:bg-gray-700">
                            <p class="font-semibold">Thursday</p>
                            <p class="text-sm text-neutral-700 dark:text-gray-300">Plank · 3 sets · 45 sec</p>
                        </li>
                    </ul>
                </section>

                <section class="rounded-lg border border-neutral-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-800" aria-labelledby="quick-actions-heading">
                    <h2 id="quick-actions-heading" class="mb-3 font-semibold">Quick actions</h2>
                    <div class="space-y-2">
                        <button type="button" data-open-tab="schedule-tab" class="block w-full rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-center text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Schedule exercise</button>
                        <button type="button" data-open-tab="reminders-tab" class="block w-full rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-center text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">Add reminder</button>
                        <button type="button" data-open-tab="exercises-tab" class="block w-full rounded-lg border border-neutral-300 bg-neutral-100 px-3 py-1.5 text-center text-sm hover:bg-neutral-200 dark:border-gray-600 dark:bg-gray-700 dark:hover:bg-gray-600">View library</button>
                    </div>
                </section>
            </aside>
            </div>
        </section>

        <section id="exercises-panel" role="tabpanel" aria-labelledby="exercises-tab" tabindex="0" hidden>
            <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Exercise library</h2>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Browse exercises to add to your fitness routine.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button id="show-create-exercise" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-neutral-100 dark:border-gray-600 dark:hover:bg-gray-700">Create exercise</button>
                        <button type="button" data-open-tab="schedule-tab" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Schedule exercise</button>
                    </div>
                </div>
                <form id="create-exercise-form" class="mb-6 space-y-4 rounded-lg border border-neutral-200 bg-neutral-50 p-4 sm:p-5 dark:border-gray-600 dark:bg-gray-700" hidden>
                    <div>
                        <h3 class="font-semibold">Create a custom exercise</h3>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Add an exercise that isn't in the library yet. Custom exercises are temporary until database support is added.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="custom-exercise-name" class="mb-1 block text-sm font-medium">Exercise name</label>
                            <input id="custom-exercise-name" name="name" type="text" maxlength="100" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="e.g. Mountain climbers">
                        </div>
                        <div>
                            <label for="custom-exercise-category" class="mb-1 block text-sm font-medium">Category</label>
                            <select id="custom-exercise-category" name="category" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                                <option>Upper body</option>
                                <option>Lower body</option>
                                <option>Core</option>
                                <option>Cardio</option>
                                <option>Flexibility</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="custom-exercise-description" class="mb-1 block text-sm font-medium">Description <span class="font-normal text-neutral-500 dark:text-gray-400">(optional)</span></label>
                        <textarea id="custom-exercise-description" name="description" rows="2" maxlength="300" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="How do you do this exercise?"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="custom-exercise-sets" class="mb-1 block text-sm font-medium">Sets</label>
                            <input id="custom-exercise-sets" name="sets" type="number" min="1" max="100" value="3" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="custom-exercise-target" class="mb-1 block text-sm font-medium">Reps or duration</label>
                            <input id="custom-exercise-target" name="target" type="text" maxlength="40" value="12 reps" required class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white" placeholder="e.g. 12 reps or 30 sec">
                        </div>
                    </div>
                    <p id="create-exercise-message" class="text-sm text-red-700" role="alert" hidden></p>
                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Add to library</button>
                        <button id="cancel-create-exercise" type="button" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-white dark:border-gray-600 dark:hover:bg-gray-600">Cancel</button>
                    </div>
                </form>
                <p id="exercise-library-message" class="mb-4 text-sm text-green-800 dark:text-green-300" role="status" aria-live="polite"></p>
                <div id="exercise-library-list" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Upper body</p>
                        <h3 class="font-semibold">Push-ups</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">A bodyweight exercise for your chest, shoulders, and arms.</p>
                        <p class="mt-3 text-sm">3 sets · 12 reps</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Lower body</p>
                        <h3 class="font-semibold">Squats</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">A simple strength exercise for your legs and glutes.</p>
                        <p class="mt-3 text-sm">3 sets · 12 reps</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Core</p>
                        <h3 class="font-semibold">Plank</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">Hold a steady position to work your core muscles.</p>
                        <p class="mt-3 text-sm">3 sets · 45 sec</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Lower body</p>
                        <h3 class="font-semibold">Lunges</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">A single-leg exercise for balance and lower-body strength.</p>
                        <p class="mt-3 text-sm">3 sets · 12 reps</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Upper body</p>
                        <h3 class="font-semibold">Dumbbell rows</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">A pulling movement to strengthen your back and arms.</p>
                        <p class="mt-3 text-sm">3 sets · 10 reps</p>
                    </article>
                    <article class="rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <p class="mb-1 text-xs font-medium uppercase tracking-wide text-neutral-500 dark:text-gray-300">Cardio</p>
                        <h3 class="font-semibold">Jumping jacks</h3>
                        <p class="mt-2 text-sm text-neutral-600 dark:text-gray-300">A full-body movement to get your heart rate up.</p>
                        <p class="mt-3 text-sm">3 sets · 30 sec</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="schedule-panel" role="tabpanel" aria-labelledby="schedule-tab" tabindex="0" hidden>
            <div class="mx-auto max-w-2xl rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <h2 class="text-lg font-semibold">Schedule an exercise</h2>
                <p class="mb-5 text-sm text-neutral-600 dark:text-gray-300">Add a workout to your plan. Scheduling will be connected later.</p>
                <form class="space-y-4" onsubmit="return false;">
                    <div>
                        <label for="exercise-choice" class="mb-1 block text-sm font-medium">Exercise</label>
                        <select id="exercise-choice" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                            <option>Push-ups</option>
                            <option>Squats</option>
                            <option>Plank</option>
                            <option>Lunges</option>
                            <option>Dumbbell rows</option>
                            <option>Jumping jacks</option>
                        </select>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-date" class="mb-1 block text-sm font-medium">Date</label>
                            <input id="exercise-date" type="date" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-time" class="mb-1 block text-sm font-medium">Time</label>
                            <input id="exercise-time" type="time" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="exercise-sets" class="mb-1 block text-sm font-medium">Sets</label>
                            <input id="exercise-sets" type="number" min="1" value="3" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                        <div>
                            <label for="exercise-reps" class="mb-1 block text-sm font-medium">Reps or duration</label>
                            <input id="exercise-reps" type="text" value="12 reps" class="w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="button" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Save to schedule</button>
                        <button type="button" data-open-tab="calendar-tab" class="rounded-lg border border-neutral-300 px-4 py-2 text-sm hover:bg-neutral-100 dark:border-gray-600 dark:hover:bg-gray-700">Back to calendar</button>
                    </div>
                </form>
            </div>
        </section>

        <section id="reminders-panel" role="tabpanel" aria-labelledby="reminders-tab" tabindex="0" hidden>
            <div class="rounded-lg border border-neutral-200 bg-white p-5 sm:p-6 dark:border-gray-600 dark:bg-gray-800">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-semibold">Reminders</h2>
                        <p class="text-sm text-neutral-600 dark:text-gray-300">Keep your workouts on track with a reminder.</p>
                    </div>
                    <button type="button" class="rounded-lg bg-neutral-800 px-4 py-2 text-sm font-medium text-white hover:bg-neutral-700">Add reminder</button>
                </div>
                <div class="space-y-3">
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <div>
                            <h3 class="font-semibold">Morning workout</h3>
                            <p class="text-sm text-neutral-600 dark:text-gray-300">Every weekday · 6:30 AM</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium dark:text-gray-900">Active</span>
                    </article>
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <div>
                            <h3 class="font-semibold">Evening stretch</h3>
                            <p class="text-sm text-neutral-600 dark:text-gray-300">Every day · 8:00 PM</p>
                        </div>
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium dark:text-gray-900">Active</span>
                    </article>
                    <article class="flex flex-wrap items-center justify-between gap-3 rounded-lg bg-neutral-100 p-4 dark:bg-gray-700">
                        <div>
                            <h3 class="font-semibold">Weekly activity check-in</h3>
                            <p class="text-sm text-neutral-600 dark:text-gray-300">Every Sunday · 5:00 PM</p>
                        </div>
                        <span class="rounded-full bg-neutral-200 px-3 py-1 text-xs font-medium text-neutral-600 dark:bg-gray-600 dark:text-gray-200">Paused</span>
                    </article>
                </div>
            </div>
        </section>
    </section>
</main>

<div class="footer w-full shrink-0">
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
                createExerciseMessage.textContent = 'An exercise with this name is already in your library.';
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
            descriptionText.textContent = description || 'Custom exercise';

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
            exerciseLibraryMessage.textContent = `${name} was added to your exercise library.`;
        });

        const calendarMonth = document.getElementById('calendar-month');
        const calendarDays = document.getElementById('calendar-days');
        const today = new Date();
        const selectedDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        let displayedMonth = new Date(today.getFullYear(), today.getMonth(), 1);

        const formatDate = (date, options) => new Intl.DateTimeFormat('en', options).format(date);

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
                dayButton.className = 'flex aspect-square items-center justify-center shadow-xs shadow-purple-100 text-sm transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400 dark:focus:ring-amber-300 ';
                dayButton.className += isSelected
                    ? 'bg-amber-200 font-semibold text-neutral-900 dark:bg-violet-800 dark:text-white'
                    : isCurrentMonth
                        ? 'bg-neutral-200 hover:bg-neutral-300 dark:bg-gray-700 dark:hover:bg-gray-600'
                        : 'bg-neutral-50 text-neutral-400 hover:bg-neutral-200 dark:bg-gray-800 dark:text-gray-500 dark:hover:bg-gray-700';
                if (isToday && !isSelected) {
                    dayButton.className += ' ring-1 ring-purple-400 rainbow-bg';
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
