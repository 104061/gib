<?php session_start(); ?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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
    <link rel="stylesheet" href="css/signIn.css">

</head>
<div class="min-h-screen flex flex-col"><?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>




    <div class="contact-background  bg-gradient-to-br from-amber-200 to-slate-100   dark:from-gray-900  dark:to-gray-700"  aria-hidden="true">
        <svg width="0" height="0" style="position:absolute" focusable="false">
            <defs>
                <symbol id="contact-envelope-symbol" viewBox="0 0 100 100">
                    <g fill="none" stroke="currentColor" stroke-width="5"
                       stroke-linecap="round" stroke-linejoin="round">
                        <rect x="10" y="26" width="80" height="52" rx="8"/>
                        <path d="M12 31l38 26 38-26"/>
                    </g>
                </symbol>
                <symbol id="contact-plane-symbol" viewBox="0 0 100 100">
                    <g fill="none" stroke="currentColor" stroke-width="5"
                       stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 52L92 12 62 92 44 60 8 52Z"/>
                        <path d="M44 60L92 12"/>
                    </g>
                </symbol>
                <symbol id="contact-pin-symbol" viewBox="0 0 100 100">
                    <g fill="none" stroke="currentColor" stroke-width="5"
                       stroke-linejoin="round">
                        <path d="M50 8c17 0 30 13 30 30 0 22-30 54-30 54S20 60 20 38C20 21 33 8 50 8Z"/>
                        <circle cx="50" cy="38" r="11"/>
                    </g>
                </symbol>
                <symbol id="contact-bubble-symbol" viewBox="0 0 100 100">
                    <g fill="none" stroke="currentColor" stroke-width="5"
                       stroke-linejoin="round">
                        <path d="M14 26h72v40H44L26 82V66H14V26Z"/>
                    </g>
                    <g fill="currentColor">
                        <circle cx="34" cy="46" r="5"/>
                        <circle cx="50" cy="46" r="5"/>
                        <circle cx="66" cy="46" r="5"/>
                    </g>
                </symbol>
                <symbol id="contact-pigeon-symbol" viewBox="0 0 64 64">
                    <path d="M21 33 4 24l4 7-3 8z" fill="var(--contact-pigeon-wing)"/>
                    <path d="M21 33 4 24m17 9L5 39" stroke="var(--contact-pigeon-wing-line)" stroke-width="1" opacity=".5" fill="none"/>
                    <ellipse cx="31" cy="35" rx="15" ry="11" transform="rotate(-8 31 35)" fill="currentColor"/>
                    <ellipse cx="33" cy="39" rx="9" ry="6" transform="rotate(-8 33 39)" fill="var(--contact-pigeon-belly)" opacity=".5"/>
                    <circle cx="43" cy="22" r="8" fill="currentColor"/>
                    <path d="M38 27c1-4 4-6 8-7" stroke="var(--contact-pigeon-belly)" stroke-width="2" opacity=".45" stroke-linecap="round" fill="none"/>
                    <path d="M49.5 21 57 23.5 49.5 26z" fill="var(--contact-pigeon-beak)"/>
                    <circle cx="46" cy="20" r="1.8" fill="var(--contact-pigeon-eye)"/>
                    <g transform="rotate(-16 55 25)">
                        <rect x="49" y="24.5" width="12" height="8.5" rx="1.2" fill="var(--contact-pigeon-mail)" stroke="var(--contact-pigeon-mail-line)" stroke-width=".9"/>
                        <path d="M49.8 25.6 55 29.6l5.2-4" stroke="var(--contact-pigeon-mail-line)" stroke-width=".9" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <path d="M29 45l-1.5 4M35 46l.5 4" stroke="var(--contact-pigeon-foot)" stroke-width="1.8" stroke-linecap="round"/>
                    <path d="M26.2 49.8l1.3-.8m0 .8 1.2-.8m6 .8 1.2-.8m0 .8 1.2-.8" stroke="var(--contact-pigeon-foot)" stroke-width="1.2" stroke-linecap="round"/>
                    <path d="M38 29C32 22 23 20 15 24c4 8 12 13 20 11z" fill="var(--contact-pigeon-wing)"/>
                    <path d="M35 33c-6-2-11-5-15-8" stroke="var(--contact-pigeon-wing-line)" stroke-width="1.2" stroke-linecap="round" fill="none" opacity=".65"/>
                </symbol>
            </defs>
        </svg>

        <div class="contact-background__grid"></div>
        <div class="contact-background__glow contact-background__glow--one"></div>
        <div class="contact-background__glow contact-background__glow--two"></div>

        <div class="contact-motif contact-motif--envelope-one">
            <svg viewBox="0 0 100 100" focusable="false"><use href="#contact-envelope-symbol"/></svg>
        </div>

        <div class="contact-motif contact-motif--envelope-two">
            <svg viewBox="0 0 100 100" focusable="false"><use href="#contact-envelope-symbol"/></svg>
        </div>

        <div class="contact-motif contact-motif--plane">
            <svg viewBox="0 0 100 100" focusable="false"><use href="#contact-plane-symbol"/></svg>
        </div>

        <div class="contact-motif contact-motif--pin">
            <svg viewBox="0 0 100 100" focusable="false"><use href="#contact-pin-symbol"/></svg>
        </div>

        <div class="contact-motif contact-motif--bubble">
            <svg viewBox="0 0 100 100" focusable="false"><use href="#contact-bubble-symbol"/></svg>
        </div>

        <span class="contact-spark contact-spark--one"></span>
        <span class="contact-spark contact-spark--two"></span>
        <span class="contact-spark contact-spark--three"></span>
    </div>



    <main class="flex-1 flex items-center justify-center dark:from-gray-900 dark:to-gray-800 px-4 py-12">

        <div class="w-full max-w-md">
        <div class="w-full max-w-md">

            <!-- Card -->
            <div class="bg-amber-100 dark:bg-gray-800 rounded-2xl shadow-xl shadow-amber-200/50 dark:shadow-black/20 border border-slate-100 dark:border-gray-700 overflow-hidden">

                <!-- Header -->
                <div class="px-8 pt-10 pb-2 text-center">
                    <img src="../../media/gibLogo.png" alt="GIB Logo" class="h-16 mx-auto mb-4">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Sign Up</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Create your account to get started</p>
                </div>

                <!-- Form -->
                <div class="px-8 py-6">
                    <form action="signUpPage_bewerk.php" method="post" class="space-y-5">

                        <!-- First Name -->
                        <div>
                            <label for="voornaam" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                First Name
                            </label>
                            <input id="voornaam" name="voornaam" type="text" required placeholder="John"
                                   class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                          dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                          transition duration-200">
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label for="achternaam" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Last Name
                            </label>
                            <input id="achternaam" name="achternaam" type="text" required placeholder="Doe"
                                   class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                          dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                          transition duration-200">
                        </div>

                        <!-- Display Name -->
                        <div>
                            <label for="displayName" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Display Name
                            </label>
                            <input id="displayName" name="displayName" type="text" required placeholder="johndoe"
                                   class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                          dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                          transition duration-200">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Email
                            </label>
                            <input id="email" name="email" type="email" required placeholder="you@example.com"
                                   class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                          dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                          transition duration-200">
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Password
                            </label>
                            <input id="password" name="password" type="password" required minlength="8" placeholder="••••••••"
                                   class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                          dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                          transition duration-200">
                        </div>

                        <!-- Error -->
                        <?php if (($_GET["error"] ?? '') === 'signup_failed'): ?>
                            <div class="flex items-center gap-2 px-4 py-3 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                                <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm text-red-700 dark:text-red-300">Could not create your account. The email may already be registered.</span>
                            </div>
                        <?php endif; ?>

                        <!-- Submit -->
                        <button type="submit"
                                class="w-full py-2.5 px-4 text-sm font-semibold text-white bg-indigo-600 rounded-lg
                                       hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                       dark:focus:ring-offset-gray-800
                                       transition duration-200 active:scale-[0.98]">
                            Sign Up
                        </button>
                    </form>
                </div>

                <!-- Footer -->
                <div class="px-8 py-5 border-t border-gray-100 dark:border-gray-700 text-center">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Already have an account?</span>
                    <a href="../signInPage/signInPage.php"
                       class="ml-1 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                        Sign In
                    </a>
                </div>
            </div>

            <!-- Subtle footer text -->
            <p class="mt-6 text-center text-xs text-gray-400 dark:text-gray-500">
                &copy; <?= date('Y') ?> GIB. All rights reserved.
            </p>
        </div>
    </main>

    <?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</div>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>
</body>
</html>