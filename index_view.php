<?php    session_start();   ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="./src/output.css">
    <link rel="stylesheet" href="./pages/css/global.css">
    <script src="pages/javascript/theme.js"></script>
    <link rel="stylesheet" href="pages/css/theme.css" id="rainbow-theme" media="not all">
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
<?php include __DIR__ . '/ui/navigation.php'; ?>
<section class="bg-amber-100" id="hero">
    <hero>
        <div
                class="hero min-h-screen"
                style="background-image: url(https://64.media.tumblr.com/ec11704b90f11a614ad5308c462c2590/tumblr_p9grwmjsg71uruo10o1_500.gifv)"
        >
            <div class="hero-overlay"></div>
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <h1 class="mb-5 text-8xl text-green-200 dark:text-yellow-300 font-bold">GIB-FIT</h1>
                    <p class="mb-5">
                        De ruimte voor jouw gezondheid!
                    </p>
                    <button class="btn no-underline shadow-none text-black capitalize transition-colors duration-300 transform border-amber-100 bg-amber-100 hover:bg-amber-300 focus:outline-none focus:ring-0 focus:shadow-none dark:text-white dark:border-violet-950 dark:bg-violet-950  dark:hover:bg-violet-900">FiTracker</button>
                    <button class="btn no-underline shadow-none text-white capitalize transition-colors duration-300 transform border-violet-950 bg-violet-950 hover:bg-violet-900 focus:outline-none focus:ring-0 focus:shadow-none dark:text-black dark:border-gray-400 dark:bg-gray-400 dark:hover:bg-gray-300">TrackCal</button>
                </div>
            </div>
        </div>
    </hero>
</section>
    <section class="bg-white dark:bg-gray-800">
        <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
            <div class="grid grid-cols-2 gap-4 mt-8">
                <img class="w-full rounded-lg" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR9my7Dle_ZIvt8eBh7QIf4hR6CMq5vSSoOWsyW_gC3-htFH_c_CrnxtgQ&s=10">
                <img class="mt-4 w-full lg:mt-10 rounded-lg" src="https://i.pinimg.com/736x/83/8e/3d/838e3d007a8a11fd0c932f389ae26269.jpg">
            </div>
            <div class="font-light text-gray-500 sm:text-lg dark:text-gray-400">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">FiTracker: elke training telt</h2>
                <p class="mb-4">Van je eerste workout tot een nieuw persoonlijk record: met FiTracker houd je jouw trainingen overzichtelijk bij. Noteer oefeningen, gewichten, sets en herhalingen of registreer de duur van je hardloopronde. Zo weet je precies wat je de vorige keer hebt gedaan en waar je op kunt voortbouwen.</p>
                <p>Stel persoonlijke doelen, bekijk je voortgang en maak een trainingsroutine die bij jouw week past. Of je nu thuis sport, buiten beweegt of naar de sportschool gaat: jij bepaalt het tempo, FiTracker houdt het overzicht.</p>
            </div>
        </div>
    </section>
    <section class="bg-amber-100  dark:bg-violet-950">
        <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
            <div class="font-light text-gray-500 sm:text-lg dark:text-gray-400">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">TrackCal: inzicht in wat je eet</h2>
                <p class="mb-4">Met TrackCal verzamel je jouw ontbijt, lunch, avondeten en tussendoortjes in een handig voedingsdagboek. Voeg producten en porties toe en krijg een schatting van je dagelijkse calorie-inname. Bekijk daarnaast de verdeling van eiwitten, koolhydraten en vetten.</p>
                <p>Sla favoriete maaltijden op en herken patronen in je eetgewoonten, zonder ieder gerecht opnieuw in te voeren. Gebruik de informatie als hulpmiddel, niet als strenge regel: voedingswaarden zijn schattingen en jouw behoeften verschillen per persoon en per dag.</p>
            </div>
            <div class="grid grid-cols-2 gap-4 mt-8">
                <img class="w-full rounded-lg" src="https://i.pinimg.com/736x/b7/e7/24/b7e724e2c30e2154b62269ae49461011.jpg">
                <img class="mt-4 w-full lg:mt-10 rounded-lg" src="https://i.pinimg.com/236x/96/14/46/961446cccb249c64b592cba3c3ad24b1.jpg">
            </div>
        </div>
    </section>
    <section class="bg-white dark:bg-gray-800">
        <div class="gap-16 items-center py-8 px-4 mx-auto max-w-screen-xl lg:grid lg:grid-cols-2 lg:py-16 lg:px-6">
            <div class="grid grid-cols-2 gap-4 mt-8">
                <img class="w-full rounded-lg" src="https://thumbs.dreamstime.com/b/calm-energy-yoga-design-yoga-concept-mobile-wallpaper-peaceful-yoga-themed-wallpaper-featuring-meditative-pose-soft-colors-386163591.jpg">
                <img class="mt-4 w-full lg:mt-10 rounded-lg" src="https://images.pexels.com/photos/39705035/pexels-photo-39705035/free-photo-of-balanced-stone-stack-by-mountain-river.jpeg?cs=tinysrgb&dpr=1&w=500">
            </div>
            <div class="font-light text-gray-500 sm:text-lg dark:text-gray-400">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">ZenMode: even niets moeten</h2>
                <p class="mb-4">Tussen school, werk en sporten door mag je ook even op pauze drukken. ZenMode geeft je ruimte voor een rustig moment met begeleide meditaties, ademhalingsoefeningen en ontspannende natuurgeluiden. Kies een korte sessie voor tussendoor of neem wat langer de tijd voor jezelf.</p>
                <p>Begin je ochtend met aandacht, neem een schermpauze tijdens het leren of sluit je dag rustig af. Je hoeft nergens goed in te zijn en niets te presteren. Zoek een fijne plek, zet je meldingen uit en ontdek welk rustmoment bij jou past.</p>
            </div>
        </div>
    </section>
    <section class="bg-amber-100 dark:bg-violet-950" id="membership">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md text-center mb-8 lg:mb-12">
                <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white">Jouw doelen, jouw abonnement</h2>
                <p class="mb-5 font-light text-gray-500 sm:text-xl dark:text-gray-400">Begin gratis of kies voor meer mogelijkheden. Met FiTracker, TrackCal en ZenMode werk je aan beweging, voeding en ontspanning op een manier die bij jou past. Betaalde abonnementen zijn maandelijks opzegbaar.</p>
            </div>
            <div class="space-y-8 lg:grid lg:grid-cols-3 sm:gap-6 xl:gap-10 lg:space-y-0">
                <!-- Pricing Card -->
                <div class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-semibold">Basis</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Ontdek jouw routine met de basis van alle drie de tools.</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">&euro;0</span>
                        <span class="text-gray-500 dark:text-gray-400">/maand</span>
                    </div>
                    <!-- List -->
                    <ul role="list" class="mb-8 space-y-4 text-left">
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>FiTracker: trainingen bijhouden</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>TrackCal: dagelijks voedingsdagboek</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>ZenMode: <span class="font-semibold">5 basissessies</span></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>Trainingsschema's: <span class="font-semibold">1 opslaan</span></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>Altijd gratis: <span class="font-semibold">geen betaalgegevens nodig</span></span>
                        </li>
                    </ul>
                    <a href="#" class="text-white bg-blue-900 hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-primary-900">Start gratis</a>
                </div>
                <!-- Pricing Card -->
                <div class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-semibold">Plus</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Meer inzicht en vrijheid om jouw gewoonten verder op te bouwen.</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">&euro;4,99</span>
                        <span class="text-gray-500 dark:text-gray-400">/maand</span>
                    </div>
                    <!-- List -->
                    <ul role="list" class="mb-8 space-y-4 text-left">
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>Alles uit Basis inbegrepen</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>FiTracker: onbeperkt schema's opslaan</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>TrackCal: <span class="font-semibold">favoriete maaltijden opslaan</span></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>ZenMode: <span class="font-semibold">alle meditaties en geluiden</span></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>Voortgang: <span class="font-semibold">uitgebreide weekoverzichten</span></span>
                        </li>
                    </ul>
                    <a href="#" class="text-white bg-blue-900 hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-primary-900">Kies Plus</a>
                </div>
                <!-- Pricing Card -->
                <div class="flex flex-col p-6 mx-auto max-w-lg text-center text-gray-900 bg-white rounded-lg border border-gray-100 shadow dark:border-gray-600 xl:p-8 dark:bg-gray-800 dark:text-white">
                    <h3 class="mb-4 text-2xl font-semibold">Compleet</h3>
                    <p class="font-light text-gray-500 sm:text-lg dark:text-gray-400">Alle mogelijkheden voor jouw eigen aanpak, van workout tot rustmoment.</p>
                    <div class="flex justify-center items-baseline my-8">
                        <span class="mr-2 text-5xl font-extrabold">&euro;8,99</span>
                        <span class="text-gray-500 dark:text-gray-400">/maand</span>
                    </div>
                    <!-- List -->
                    <ul role="list" class="mb-8 space-y-4 text-left">
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>Alles uit Plus inbegrepen</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>FiTracker: eigen oefeningen toevoegen</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>TrackCal: <span class="font-semibold">eigen recepten samenstellen</span></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>ZenMode: <span class="font-semibold">sessies offline beluisteren</span></span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <!-- Icon -->
                            <svg class="flex-shrink-0 w-5 h-5 text-green-500 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                            <span>Jouw gegevens: <span class="font-semibold">exporteren en vergelijken</span></span>
                        </li>
                    </ul>
                    <a href="#" class="text-white bg-blue-900 hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:text-white  dark:focus:ring-primary-900">Kies Compleet</a>
                </div>
            </div>
        </div>
    </section>
    <section id="testimonials" aria-label="Fictieve gebruikerservaringen voor dit schoolproject" class="bg-white dark:bg-gray-800 py-20 sm:py-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl md:text-center">
                <h2 class="font-display text-3xl tracking-tight text-slate-900 dark:text-white sm:text-4xl">Zo past GIB-FIT in jouw dag</h2>
            </div>
            <ul role="list"
                class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-6 sm:gap-8 lg:mt-20 lg:max-w-none lg:grid-cols-3">
                <li>
                    <ul role="list" class="flex flex-col gap-y-6 sm:gap-y-8">
                        <li>
                            <figure class="relative rounded-2xl bg-white dark:bg-gray-700 p-6 shadow-xl shadow-slate-900/10"><svg aria-hidden="true"
                                                                                                                                  width="105" height="78" class="absolute left-6 top-6 fill-slate-100 dark:fill-gray-800">
                                    <path
                                            d="M25.086 77.292c-4.821 0-9.115-1.205-12.882-3.616-3.767-2.561-6.78-6.102-9.04-10.622C1.054 58.534 0 53.411 0 47.686c0-5.273.904-10.396 2.712-15.368 1.959-4.972 4.746-9.567 8.362-13.786a59.042 59.042 0 0 1 12.43-11.3C28.325 3.917 33.599 1.507 39.324 0l11.074 13.786c-6.479 2.561-11.677 5.951-15.594 10.17-3.767 4.219-5.65 7.835-5.65 10.848 0 1.356.377 2.863 1.13 4.52.904 1.507 2.637 3.089 5.198 4.746 3.767 2.41 6.328 4.972 7.684 7.684 1.507 2.561 2.26 5.5 2.26 8.814 0 5.123-1.959 9.19-5.876 12.204-3.767 3.013-8.588 4.52-14.464 4.52Zm54.24 0c-4.821 0-9.115-1.205-12.882-3.616-3.767-2.561-6.78-6.102-9.04-10.622-2.11-4.52-3.164-9.643-3.164-15.368 0-5.273.904-10.396 2.712-15.368 1.959-4.972 4.746-9.567 8.362-13.786a59.042 59.042 0 0 1 12.43-11.3C82.565 3.917 87.839 1.507 93.564 0l11.074 13.786c-6.479 2.561-11.677 5.951-15.594 10.17-3.767 4.219-5.65 7.835-5.65 10.848 0 1.356.377 2.863 1.13 4.52.904 1.507 2.637 3.089 5.198 4.746 3.767 2.41 6.328 4.972 7.684 7.684 1.507 2.561 2.26 5.5 2.26 8.814 0 5.123-1.959 9.19-5.876 12.204-3.767 3.013-8.588 4.52-14.464 4.52Z">
                                    </path>
                                </svg>
                                <blockquote class="relative">
                                    <p class="text-lg tracking-tight text-slate-900 dark:text-slate-50">Ik vergat steeds met welke gewichten ik had getraind. Met FiTracker zie ik mijn vorige workout meteen terug. Handig om mijn volgende training te plannen en kleine stappen vooruit te zien.</p>
                                </blockquote>
                                <figcaption class="relative mt-6 flex items-center justify-between border-t border-slate-100 pt-6">
                                    <div>
                                        <div class="font-display text-base text-slate-900 dark:text-slate-50">Thomas</div>
                                    </div>
                                    <div class="overflow-hidden rounded-full bg-slate-50">
                                        <img alt="" class="h-14 w-14 object-cover" style="color:transparent" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNVg5rc6w3LH8Hp2RM8AJsSr-AEAhp_nhThTBZC35awJh7WyZ8XWujWHsY&s=10">
                                    </div>
                                </figcaption>
                            </figure>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul role="list" class="flex flex-col gap-y-6 sm:gap-y-8">
                        <li>
                            <figure class="relative rounded-2xl bg-white dark:bg-gray-700 p-6 shadow-xl shadow-slate-900/10"><svg aria-hidden="true"
                                                                                                                                  width="105" height="78" class="absolute left-6 top-6 fill-slate-100 dark:fill-gray-800">
                                    <path
                                            d="M25.086 77.292c-4.821 0-9.115-1.205-12.882-3.616-3.767-2.561-6.78-6.102-9.04-10.622C1.054 58.534 0 53.411 0 47.686c0-5.273.904-10.396 2.712-15.368 1.959-4.972 4.746-9.567 8.362-13.786a59.042 59.042 0 0 1 12.43-11.3C28.325 3.917 33.599 1.507 39.324 0l11.074 13.786c-6.479 2.561-11.677 5.951-15.594 10.17-3.767 4.219-5.65 7.835-5.65 10.848 0 1.356.377 2.863 1.13 4.52.904 1.507 2.637 3.089 5.198 4.746 3.767 2.41 6.328 4.972 7.684 7.684 1.507 2.561 2.26 5.5 2.26 8.814 0 5.123-1.959 9.19-5.876 12.204-3.767 3.013-8.588 4.52-14.464 4.52Zm54.24 0c-4.821 0-9.115-1.205-12.882-3.616-3.767-2.561-6.78-6.102-9.04-10.622-2.11-4.52-3.164-9.643-3.164-15.368 0-5.273.904-10.396 2.712-15.368 1.959-4.972 4.746-9.567 8.362-13.786a59.042 59.042 0 0 1 12.43-11.3C82.565 3.917 87.839 1.507 93.564 0l11.074 13.786c-6.479 2.561-11.677 5.951-15.594 10.17-3.767 4.219-5.65 7.835-5.65 10.848 0 1.356.377 2.863 1.13 4.52.904 1.507 2.637 3.089 5.198 4.746 3.767 2.41 6.328 4.972 7.684 7.684 1.507 2.561 2.26 5.5 2.26 8.814 0 5.123-1.959 9.19-5.876 12.204-3.767 3.013-8.588 4.52-14.464 4.52Z">
                                    </path>
                                </svg>
                                <blockquote class="relative">
                                    <p class="text-lg tracking-tight text-slate-900 dark:text-slate-50">Met TrackCal heb ik mijn maaltijden op een plek staan. Vooral het opslaan van mijn vaste ontbijt scheelt tijd. Ik gebruik het om overzicht te krijgen, zonder dat eten alleen om cijfers draait.</p>
                                </blockquote>
                                <figcaption class="relative mt-6 flex items-center justify-between border-t border-slate-100 pt-6">
                                    <div>
                                        <div class="font-display text-base text-slate-900 dark:text-slate-50">Chester</div>
                                    </div>
                                    <div class="overflow-hidden rounded-full bg-slate-50">
                                        <img alt="" class="h-14 w-14 object-cover" style="color:transparent" src="https://www.billboard.com/wp-content/uploads/media/05-bw-chester-bennington-performs-2017-billboard-1548.jpg">
                                    </div>
                                </figcaption>
                            </figure>
                        </li>
                    </ul>
                </li>
                <li>
                    <ul role="list" class="flex flex-col gap-y-6 sm:gap-y-8">
                        <li>
                            <figure class="relative rounded-2xl bg-white dark:bg-gray-700 p-6 shadow-xl shadow-slate-900/10"><svg aria-hidden="true"
                                                                                                                                  width="105" height="78" class="absolute left-6 top-6 fill-slate-100 dark:fill-gray-800">
                                    <path
                                            d="M25.086 77.292c-4.821 0-9.115-1.205-12.882-3.616-3.767-2.561-6.78-6.102-9.04-10.622C1.054 58.534 0 53.411 0 47.686c0-5.273.904-10.396 2.712-15.368 1.959-4.972 4.746-9.567 8.362-13.786a59.042 59.042 0 0 1 12.43-11.3C28.325 3.917 33.599 1.507 39.324 0l11.074 13.786c-6.479 2.561-11.677 5.951-15.594 10.17-3.767 4.219-5.65 7.835-5.65 10.848 0 1.356.377 2.863 1.13 4.52.904 1.507 2.637 3.089 5.198 4.746 3.767 2.41 6.328 4.972 7.684 7.684 1.507 2.561 2.26 5.5 2.26 8.814 0 5.123-1.959 9.19-5.876 12.204-3.767 3.013-8.588 4.52-14.464 4.52Zm54.24 0c-4.821 0-9.115-1.205-12.882-3.616-3.767-2.561-6.78-6.102-9.04-10.622-2.11-4.52-3.164-9.643-3.164-15.368 0-5.273.904-10.396 2.712-15.368 1.959-4.972 4.746-9.567 8.362-13.786a59.042 59.042 0 0 1 12.43-11.3C82.565 3.917 87.839 1.507 93.564 0l11.074 13.786c-6.479 2.561-11.677 5.951-15.594 10.17-3.767 4.219-5.65 7.835-5.65 10.848 0 1.356.377 2.863 1.13 4.52.904 1.507 2.637 3.089 5.198 4.746 3.767 2.41 6.328 4.972 7.684 7.684 1.507 2.561 2.26 5.5 2.26 8.814 0 5.123-1.959 9.19-5.876 12.204-3.767 3.013-8.588 4.52-14.464 4.52Z">
                                    </path>
                                </svg>
                                <blockquote class="relative">
                                    <p class="text-lg tracking-tight text-slate-900 dark:text-slate-50">Na een avond leren bleef ik vaak maar doorscrollen. Nu zet ik met ZenMode tien minuten natuurgeluiden aan en leg ik mijn telefoon weg. Een fijne manier om de dag rustig af te sluiten.</p>
                                </blockquote>
                                <figcaption class="relative mt-6 flex items-center justify-between border-t border-slate-100 pt-6">
                                    <div>
                                        <div class="font-display text-base text-slate-900 dark:text-slate-50">Greta</div>
                                    </div>
                                    <div class="overflow-hidden rounded-full bg-slate-50">
                                        <img alt="" class="h-14 w-14 object-cover" style="color:transparent" src="https://pyxis.nymag.com/v1/imgs/a5f/c48/63df7c9e3b3837e474de4658bf759d2b38-30-greta-thunberg.rsquare.w400.jpg">
                                    </div>
                                </figcaption>
                            </figure>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </section>
    <section class="bg-amber-100 dark:bg-violet-950">
        <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
            <div class="mx-auto max-w-screen-md sm:text-center">
                <h2 class="mb-4 text-3xl tracking-tight font-extrabold text-gray-900 sm:text-4xl dark:text-white">Een frisse dosis GIB-FIT in je inbox</h2>
                <p class="mx-auto mb-8 max-w-2xl font-light text-gray-500 md:mb-12 sm:text-xl dark:text-gray-400">Ontvang elke maand praktische trainingstips, inspiratie voor gevarieerde maaltijden en kleine oefeningen voor meer rust. Ook hoor je als eerste over nieuwe functies in FiTracker, TrackCal en ZenMode.</p>
                <form action="#">
                    <div class="items-center mx-auto mb-3 space-y-4 max-w-screen-sm sm:flex sm:space-y-0">
                        <div class="relative w-full">
                            <label for="email" class="hidden mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">E-mailadres</label>
                            <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                            </div>
                            <input class="block p-3 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 sm:rounded-none sm:rounded-l-lg focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Vul je e-mailadres in" type="email" id="email" required="">
                        </div>
                        <div>
                            <button type="submit" class="py-3 px-5 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-blue-900 border-primary-600 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">Aanmelden</button>
                        </div>
                    </div>
                    <div class="mx-auto max-w-screen-sm text-sm text-left text-gray-500 newsletter-form-footer dark:text-gray-300">Je kunt je op elk moment afmelden. Meer weten over het gebruik van je gegevens? <a href="#" class="font-medium text-primary-600 dark:text-primary-500 hover:underline">Lees onze privacyverklaring</a>.</div>
                </form>
            </div>
        </div>
    </section>
    <?php include __DIR__ . '/ui/footer.php'; ?>

</body>

</html>
