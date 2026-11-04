<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="../../src/output.css">
    <script src="../javascript/theme.js"></script>
    <link rel="stylesheet" href="../css/theme.css">
</head>
<body class="antialiased">

<div class="min-h-screen flex flex-col"><?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>
    <main class="flex-1 flex items-center justify-center bg-gradient-to-br from-amber-200 to-slate-100 dark:from-gray-900 dark:to-gray-800 px-4 py-12">

    <div class="w-full max-w-md">

        <!-- Card -->
        <div class="bg-amber-100 dark:bg-gray-800 rounded-2xl shadow-xl shadow-amber-200/50 dark:shadow-black/20 border border-slate-100 dark:border-gray-700 overflow-hidden">

            <!-- Header -->
            <div class="px-8 pt-10 pb-2 text-center">
                <img src="../../media/gibLogo.png" alt="GIB Logo" class="h-16 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Sign In</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Welcome back, please enter your details</p>
            </div>

            <!-- Form -->
            <div class="px-8 py-6">
                <form action="signInPage_bewerk.php" method="post" class="space-y-5">

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Email
                        </label>
                        <input
                                id="email"
                                name="email"
                                type="email"
                                required
                                placeholder="you@example.com"
                                class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                       dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                       transition duration-200"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Password
                        </label>
                        <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                placeholder="••••••••"
                                class="block w-full px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg
                                       focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500
                                       dark:focus:ring-indigo-400 dark:focus:border-indigo-400
                                       transition duration-200"
                        >
                    </div>

                    <!-- Remember / Forgot -->
                    <div class="flex items-center justify-between">
                       
                        </label>
                        <a href="#" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Error -->
                    <?php if (isset($_GET["error"])): ?>
                        <div class="flex items-center gap-2 px-4 py-3 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800">
                            <svg class="w-4 h-4 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-red-700 dark:text-red-300"><?= htmlspecialchars($_GET["error"]) ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- Submit -->
                    <button type="submit"
                            class="w-full py-2.5 px-4 text-sm font-semibold text-white bg-indigo-600 rounded-lg
                                       hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                                       dark:focus:ring-offset-gray-800
                                       transition duration-200 active:scale-[0.98]">
                        Sign In
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="px-8 py-5 border-t border-gray-100 dark:border-gray-700 text-center">
                <span class="text-sm text-gray-500 dark:text-gray-400">Don't have an account?</span>
                <a href="../signUpPage/signUpPage.php"
                   class="ml-1 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 transition">
                    Register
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