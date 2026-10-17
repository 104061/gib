<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account settings</title>

    <link rel="stylesheet" href="../../src/output.css">
    <script src="script/settings.js" defer></script>
    <link rel="stylesheet" href="css/settings.css">


</head>

<body class="m-0 flex min-h-screen flex-col bg-amber-100 dark:bg-gray-800 font-sans text-stone-900">

<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>

<section class="flex flex-1 flex-col">
    <main class="flex flex-1 items-center justify-center px-5 py-12 sm:px-8 md:py-20">
        <div class="grid w-full max-w-4xl items-center gap-8 md:grid-cols-[210px_minmax(0,1fr)] md:gap-10">

            <!-- Sidebar -->
            <aside aria-label="Account sections" class="md:self-center">
                <div role="tablist"
                     aria-label="Account settings"
                     class="flex flex-col gap-6">
                    <button
                            id="settings-tab"
                            type="button"
                            role="tab"
                            aria-selected="false"
                            aria-controls="settings-panel"
                            class="account-tab btn h-10 min-h-0 w-full rounded-2xl border border-transparent bg-[#fff3ad] text-xs font-normal  text-black shadow-sm hover:bg-[#ffed91] dark:text-white dark:hover:bg-violet-900 dark:bg-violet-950">
                        Settings
                    </button>

                    <button
                            id="preferences-tab"
                            type="button"
                            role="tab"
                            aria-selected="false"
                            aria-controls="preferences-panel"
                            tabindex="-1"
                            class="account-tab btn h-10 min-h-0 w-full rounded-2xl border border-transparent bg-[#fff3ad]  text-xs font-normal text-black shadow-sm hover:bg-[#ffed91] dark:text-white dark:hover:bg-violet-900 dark:bg-violet-950">
                        Preferences
                    </button>
                </div>

                <button
                        id="logout-button"
                        type="button"
                        class="btn mt-6 h-10 min-h-0 w-full rounded-2xl border-0 bg-[#fff3ad] text-xs font-normal  text-black shadow-sm dark:text-white dark:hover:bg-violet-900 dark:bg-violet-950 hover:bg-[#ffed91]">
                    Log out
                </button>
            </aside>
            <section
                    id="settings-panel"
                    role="tabpanel"
                    aria-labelledby="settings-tab"
                    tabindex="0"
                    class="card w-full rounded-lg bg-[#fff3ad] dark:bg-gray-900 shadow-md dark:text-white">

                <div class="card-body block p-5 sm:p-6">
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


                    <div class="grid gap-6 sm:grid-cols-2 sm:gap-10">

                        <form id="account-form" class="flex flex-col gap-5">
                            <div>
                                <label for="display-name" class="mb-1.5 block text-xs">
                                    Display Name
                                </label>
                                <input
                                        id="display-name"
                                        name="display_name"
                                        type="text"
                                        autocomplete="nickname"
                                        placeholder="Value"
                                        class="input input-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 dark:text-white dark:placeholder:text-stone-900 dark:border-stone-900 px-3 text-xs text-stone-900 placeholder:text-stone-400 focus:outline-purple-900">
                            </div>

                            <div>
                                <label for="timezone" class="mb-1.5 block text-xs">
                                    Time Zones
                                </label>
                                <select
                                        id="timezone"
                                        name="timezone"
                                        class="select select-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 px-3 text-xs font-normal text-stone-900 focus:outline-purple-900">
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

                            <button
                                    type="submit"
                                    class="btn mt-3 h-9 min-h-0 w-full rounded-md border-0 bg-[#4b0076] text-xs font-normal text-white hover:bg-[#65009c]">
                                Save
                            </button>
                        </form>

                        <form id="profile-form" class="flex flex-col gap-5">
                            <div>
                                <label for="password" class="mb-1.5 block text-xs">
                                    Wachtwoord
                                </label>
                                <input
                                        id="password"
                                        name="password"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Value"
                                        minlength="8"
                                        class="input input-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 dark:text-white dark:placeholder:text-stone-900 dark:border-stone-900 px-3 text-xs text-stone-900 placeholder:text-stone-400 focus:outline-purple-900">
                            </div>

                            <div>
                                <label for="confirm-password" class="mb-1.5 block text-xs">
                                    Herhaal Wachtwoord
                                </label>
                                <input
                                        id="confirm-password"
                                        name="confirm_password"
                                        type="password"
                                        autocomplete="new-password"
                                        placeholder="Value"
                                        class="input input-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 px-3 text-xs dark:text-white dark:placeholder:text-stone-900 dark:border-stone-900 placeholder:text-stone-400 text-stone-900 focus:outline-purple-900">
                            </div>

                            <button
                                    type="submit"
                                    class="btn mt-3 h-9 min-h-0 w-full rounded-md border-0 bg-[#4b0076] text-xs font-normal text-white hover:bg-[#65009c]">
                                Submit
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <section
                    id="preferences-panel"
                    role="tabpanel"
                    aria-labelledby="preferences-tab"
                    tabindex="0"
                    hidden
                    class="card w-full max-w-72 rounded-lg bg-[#fff3ad] shadow-md dark:text-white dark:bg-gray-900">

                <form id="preferences-form" class="card-body block space-y-4 p-5">
                    <div>
                        <label for="weight" class="mb-1.5 block text-xs">Weight</label>
                        <input
                                id="weight"
                                name="weight"
                                type="number"
                                min="1"
                                step="0.1"
                                placeholder="Value"
                                class="input input-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 dark:text-white dark:placeholder:text-stone-900 dark:border-stone-900 px-3 text-xs text-stone-900 placeholder:text-stone-400 focus:outline-purple-900">
                    </div>

                    <div>
                        <label for="calorie-goal" class="mb-1.5 block text-xs">
                            Daily calorie goal
                        </label>
                        <input
                                id="calorie-goal"
                                name="calorie_goal"
                                type="number"
                                min="1"
                                step="1"
                                placeholder="Value"
                                class="input input-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 dark:text-white dark:placeholder:text-stone-900 dark:border-stone-900 px-3 text-xs text-stone-900 placeholder:text-stone-400 focus:outline-purple-900">
                    </div>

                    <div>
                        <label for="workout-goal" class="mb-1.5 block text-xs">
                            Weekly workout goal
                        </label>
                        <input
                                id="workout-goal"
                                name="workout_goal"
                                type="number"
                                min="0"
                                step="1"
                                placeholder="Value"
                                class="input input-bordered h-9 min-h-0 w-full rounded-md border-stone-200 bg-white dark:bg-gray-400 dark:text-white dark:placeholder:text-stone-900 dark:border-stone-900 px-3 text-xs text-stone-900 placeholder:text-stone-400 focus:outline-purple-900">
                    </div>

                    <label for="dark-mode" class="flex cursor-pointer flex-col items-start gap-2 text-xs">
                        Dark Mode
                        <input
                                id="dark-mode"
                                name="dark_mode"
                                type="checkbox"
                                class="checkbox checkbox-xs rounded-none border-stone-200 bg-white dark:bg-gray-400 dark:text-pink text-purple-900">
                    </label>

                    <label for="animations" class="flex cursor-pointer flex-col items-start gap-2 text-xs">
                        Animations
                        <input
                                id="animations"
                                name="animations"
                                type="checkbox"
                                class="checkbox checkbox-xs rounded-none border-stone-200 bg-white dark:bg-gray-400 dark:text-pink text-purple-900">
                    </label>

                    <button
                            type="submit"
                            class="btn h-9 min-h-0 w-full rounded-md border-0 bg-[#4b0076] text-xs font-normal text-white hover:bg-[#65009c]">
                        Save
                    </button>
                </form>
            </section>
        </div>
    </main>

    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</section>
<div class="toast toast-end z-50">
    <div id="feedback"
         role="status"
         aria-live="polite"
         hidden
         class="alert max-w-sm border border-purple-200 bg-white text-sm text-stone-900 shadow-lg">
        <span id="feedback-message"></span>
    </div>
</div>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>

</body>
</html>
