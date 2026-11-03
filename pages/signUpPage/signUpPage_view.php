<?php    session_start();   ?>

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
    <link rel="stylesheet" href="../css/theme.css">

</head>
<body>



<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>
<section class="bg-amber-100 flex flex-col h-screen items-center justify-center">

    <div>
        <h3 class="mt-3 text-9xl font-large text-center text-gray-600 dark:text-gray-200">Sign UP</h3>



    </div>
    <br>
    <br>



<div class="w-full max-w-sm mx-auto overflow-hidden bg-amber-200 rounded-lg shadow-md dark:bg-gray-800">
    <div class="px-6 py-4">




        <form action="signUpPage_bewerk.php" method="post">
            <div class="w-full mt-4">
                <label>voornaam</label>
                <input name="voornaam" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="text" placeholder="Email Address" aria-label="Email Address" />
            </div>
            <div class="w-full mt-4">
                <label>achternaam</label>
                <input name="achternaam" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="text" placeholder="Email Address" aria-label="Email Address" />
            </div>
            <div class="w-full mt-4">
                <label>displayName</label>
                <input name="displayName" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="text" placeholder="Email Address" aria-label="Email Address" />
            </div>
            <div class="w-full mt-4">
                <label>email</label>
                <input name="email" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="email" placeholder="Email Address" aria-label="Email Address" />
            </div>
            <div class="w-full mt-4">
                <label>password</label>
                <input name="password" class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="password" placeholder="Password" aria-label="Password" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <a href="#" class="text-sm text-gray-600 dark:text-gray-200 hover:text-gray-500">Forget Password?</a>

                <button class="px-6 py-2 text-sm font-medium tracking-wide text-white capitalize transition-colors duration-300 transform bg-violet-950 rounded-lg hover:bg-violet-900 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-50">
                    Sign In
                </button>

            </div>



            <div class="  items-center justify-center  text-center">

                <?php



                if (($_GET["error"] ?? '') === 'signup_failed') {
    ?>
                    <span class="text-sm text-red-600 dark:text-red-600">Could not create your account. The email may already be registered; please try again.</span>

   <?php }?>







            </div>
        </form>
    </div>

    <div class=" border-amber-50 border-solid items-center justify-center py-4 text-center bg-amber-200 dark:bg-gray-700">
        <span class="text-sm text-gray-600 dark:text-gray-200">Already have an account? </span>

        <a href="../signInPage/signInPage.php" class="mx-2 text-sm font-bold text-blue-500 dark:text-blue-400 hover:underline">login</a>
    </div>
</div>






</section>
<?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>
</body>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>
</html>