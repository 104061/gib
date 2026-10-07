<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="../../src/output.css">
</head>
<body >
<nav class="bg-yellow-400 fixed w-full z-20 top-0 start-0 border-b border-amber-200">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between  mx-auto p-4">
        <a href="../../index.php" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="media/gibLogo.png" class="h-18" alt="Flowbite Logo" />
            <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">GIB</span>
        </a>
        <div class="flex items-center md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
            <button type="button" class="flex text-sm bg-neutral-primary rounded-full md:me-0 focus:ring-4 focus:ring-neutral-tertiary" id="user-menu-button" aria-expanded="false" data-dropdown-toggle="user-dropdown" data-dropdown-placement="bottom">
                <span class="sr-only">Open user menu</span>
                <img class="w-8 h-8 rounded-full" src="/docs/images/people/profile-picture-5.jpg" alt="user photo">
            </button>
            <!-- Dropdown menu -->
            <div class="z-50 hidden bg-amber-200 border border-black rounded-base shadow-lg w-44" id="user-dropdown">
                <div class="px-4 py-3 text-sm border-b border-black">
                    <span class="block text-heading font-medium">Joseph McFall</span>
                    <span class="block text-body truncate">name@flowbite.com</span>
                </div>
                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="user-menu-button">
                    <li>
                        <a href="../Settings/Settings.php" class="inline-flex items-center w-full p-2 hover:bg-amber-100 hover:text-heading rounded">Settings</a>
                    </li>
                    <li>
                        <a href="" class="inline-flex items-center w-full p-2 hover:bg-amber-100 hover:text-heading rounded">Sign out</a>
                    </li>
                </ul>
            </div>
            <button data-collapse-toggle="navbar-user" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-body rounded-base md:hidden hover:bg-neutral-secondary-soft hover:text-heading focus:outline-none focus:ring-2 focus:ring-neutral-tertiary" aria-controls="navbar-user" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/></svg>
            </button>
        </div>
        <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-user">
            <ul class="font-medium flex flex-col p-4 md:p-0 mt-4 border  rounded-base bg-amber-100 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-transparent ">
                <li>
                    <a href="../../index.php#membership-holder" class="block py-2 px-3 text-heading rounded bg-amber-400 rounded md:bg-amber-100 md:pl-3 md:pr-3" aria-current="page">Membership</a>
                </li>
                <li>
                    <a href="../zenmode/zenmode.php" class="block py-2 px-3 text-heading rounded md:hover:bg-amber-100 md:pl-3 md:pr-3">Zenmode</a>
                </li>
                <li>
                    <a href="../fitagenda/fitagenda.php" class="block py-2 px-3 text-heading rounded md:hover:bg-amber-100 md:pl-3 md:pr-3">FiTrack</a>
                </li>
                <li>
                    <a href="../caltracker/caltracker.php" class="block py-2 px-3 text-heading rounded md:hover:bg-amber-100 md:pl-3 md:pr-3">TracKcal</a>
                </li>
                <li>
                    <a href="../contact/contact.php" class="block py-2 px-3 text-heading rounded md:hover:bg-amber-100 md:pl-3 md:pr-3">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<section class="bg-amber-100 flex h-screen items-center justify-center">
<div class="w-full max-w-sm mx-auto overflow-hidden bg-amber-200 rounded-lg shadow-md dark:bg-gray-800">
    <div class="px-6 py-4">
        <div class="flex justify-center mx-auto">
            <img class="w-auto h-7 sm:h-8" src="https://merakiui.com/images/logo.svg" alt="">
        </div>

        <h3 class="mt-3 text-xl font-medium text-center text-gray-600 dark:text-gray-200">Welcome Back</h3>

        <p class="mt-1 text-center text-gray-500 dark:text-gray-400">Login or create account</p>

        <form>
            <div class="w-full mt-4">
                <input class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="email" placeholder="Email Address" aria-label="Email Address" />
            </div>

            <div class="w-full mt-4">
                <input class="block w-full px-4 py-2 mt-2 text-gray-700 placeholder-gray-500 bg-white border rounded-lg dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400 focus:border-blue-400 dark:focus:border-blue-300 focus:ring-opacity-40 focus:outline-none focus:ring focus:ring-blue-300" type="password" placeholder="Password" aria-label="Password" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <a href="#" class="text-sm text-gray-600 dark:text-gray-200 hover:text-gray-500">Forget Password?</a>

                <button class="px-6 py-2 text-sm font-medium tracking-wide text-white capitalize transition-colors duration-300 transform bg-violet-950 rounded-lg hover:bg-violet-900 focus:outline-none focus:ring focus:ring-blue-300 focus:ring-opacity-50">
                    Sign In
                </button>
            </div>
        </form>
    </div>

    <div class="flex items-center justify-center py-4 text-center bg-gray-50 dark:bg-gray-700">
        <span class="text-sm text-gray-600 dark:text-gray-200">Don't have an account? </span>

        <a href="#" class="mx-2 text-sm font-bold text-blue-500 dark:text-blue-400 hover:underline">Register</a>
    </div>
</div>






</section>
</body>

<script src="../../node_modules/flowbite/dist/flowbite.min.js" defer></script>
</html>