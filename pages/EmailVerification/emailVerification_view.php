<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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


<body>

<section class="max-w-2xl px-6 py-8 mx-auto bg-white dark:bg-gray-900">
    <header>
        <a href="#">
            <img class="w-auto h-7 sm:h-8" src="https://merakiui.com/images/full-logo.svg" alt="">
        </a>
    </header>

    <main class="mt-8">
        <h1 class="text-xl font-semibold text-gray-700 dark:text-gray-200">Verify your email address</h1>

        <p class="mt-2 leading-loose text-gray-600 dark:text-gray-300">
            Enter the six-digit verification code sent to
            <strong><?= htmlspecialchars($_SESSION['email'] ?? 'your email address', ENT_QUOTES, 'UTF-8') ?></strong>.
        </p>

        <?php if (($_GET['error'] ?? '') === 'invalid'): ?>
            <p class="mt-4 text-sm text-red-600" role="alert">
                That code is invalid or expired. Please check the code and try again.
            </p>
        <?php endif; ?>

        <form action="emailVerification_bewerk.php" method="post">
            <label for="verificationCode" class="block mt-4 text-sm font-medium text-gray-700 dark:text-gray-200">
                Verification code
            </label>
            <input
                id="verificationCode"
                name="verificationCode"
                type="text"
                inputmode="numeric"
                autocomplete="one-time-code"
                pattern="[0-9]{6}"
                maxlength="6"
                required
                class="mt-2 block w-48 rounded-md border border-gray-300 bg-gray-50 p-3 text-center text-2xl tracking-widest text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                This code is valid for 5 minutes.
            </p>
            <button type="submit" class="px-6 py-2 mt-6 text-sm font-medium tracking-wider text-white capitalize transition-colors duration-300 transform bg-blue-600 rounded-lg hover:bg-blue-500 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-80">
                Verify email
            </button>
        </form>

        <p class="mt-8 text-gray-600 dark:text-gray-300">Thanks, <br>GIB-FIT team</p>
    </main>


    <footer class="mt-8">
        <p class="text-gray-500 dark:text-gray-400">
            This email was sent to <a href="#" class="text-blue-600 hover:underline dark:text-blue-400" target="_blank">contact@merakiui.com</a>.
            If you'd rather not receive this kind of email, you can <a href="#" class="text-blue-600 hover:underline dark:text-blue-400">unsubscribe</a> or <a href="#" class="text-blue-600 hover:underline dark:text-blue-400">manage your email preferences</a>.
        </p>

        <p class="mt-3 text-gray-500 dark:text-gray-400">© 2025 Meraki UI. All Rights Reserved.</p>
    </footer>
</section>
</body>
</html>