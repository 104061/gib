<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact | GIB</title>
    <link rel="stylesheet" href="../../src/output.css">
    <link rel="stylesheet" href="css/contact.css">
    <script src="script/contact.js" defer></script>
    <script src="../javascript/theme.js"></script>
    <link rel="stylesheet" href="../css/theme.css">

</head>
<body class="contact-page m-0 flex min-h-screen flex-col bg-amber-100 dark:bg-gray-800 font-sans text-stone-900 dark:text-stone-100">

<!-- Decorative background only. Hidden from assistive technology. -->
<div class="contact-background" aria-hidden="true">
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
                <g fill="currentColor">
                    <path d="M16 34 3 27l4 8-3 7 12-3z"/>
                    <path d="M18 44c-3-6-2-13 3-18 4-4 9-6 14-6 4 0 8 2 10 5l-3 5c-2-2-4-3-7-3-5 0-9 3-11 7l-1 3c-1 4-3 6-5 7z"/>
                    <circle cx="45" cy="21" r="7"/>
                    <path d="M51 18h8l-8 5z"/>
                </g>
                <circle cx="47" cy="19" r="1.3" fill="var(--contact-pigeon-eye)"/>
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

<?php include dirname(__DIR__, 2) . '/ui/navigation.php'; ?>
<section class="flex-1 py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 grid-cols-1">
            <div class="lg:mb-0 mb-10">
                <div class="group w-full h-full">
                    <div class="relative h-full">
                        <img src="https://pagedone.io/asset/uploads/1696488602.png" alt="ContactUs tailwind section" class="w-full h-full lg:rounded-l-2xl rounded-2xl bg-blend-multiply bg-indigo-700 object-cover"/>
                        <h1 class="font-manrope text-white text-4xl font-bold leading-10 absolute top-11 left-11">Contact</h1>
                        <div class="absolute bottom-0 w-full lg:p-11 p-5">
                            <div class="contact-details bg-white dark:bg-gray-900 rounded-lg p-6 block shadow-sm dark:shadow-none">
                                <a href="javascript:;" class="flex items-center mb-6">
                                    <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M22.3092 18.3098C22.0157 18.198 21.8689 18.1421 21.7145 18.1287C21.56 18.1154 21.4058 18.1453 21.0975 18.205L17.8126 18.8416C17.4392 18.9139 17.2525 18.9501 17.0616 18.9206C16.8707 18.891 16.7141 18.8058 16.4008 18.6353C13.8644 17.2551 12.1853 15.6617 11.1192 13.3695C10.9964 13.1055 10.935 12.9735 10.9133 12.8017C10.8917 12.6298 10.9218 12.4684 10.982 12.1456L11.6196 8.72559C11.6759 8.42342 11.7041 8.27233 11.6908 8.12115C11.6775 7.96998 11.6234 7.82612 11.5153 7.5384L10.6314 5.18758C10.37 4.49217 10.2392 4.14447 9.95437 3.94723C9.6695 3.75 9.29804 3.75 8.5551 3.75H5.85778C4.58478 3.75 3.58264 4.8018 3.77336 6.06012C4.24735 9.20085 5.64674 14.8966 9.73544 18.9853C14.0295 23.2794 20.2151 25.1426 23.6187 25.884C24.9335 26.1696 26.0993 25.1448 26.0993 23.7985V21.2824C26.0993 20.5428 26.0993 20.173 25.9034 19.8888C25.7076 19.6046 25.362 19.4729 24.6708 19.2096L22.3092 18.3098Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <h5 class="text-black dark:text-white text-base font-normal leading-6 ml-5">470-601-1911</h5>
                                </a>
                                <a href="javascript:;" class="flex items-center mb-6">
                                    <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M2.81501 8.75L10.1985 13.6191C12.8358 15.2015 14.1544 15.9927 15.6032 15.9582C17.0519 15.9237 18.3315 15.0707 20.8905 13.3647L27.185 8.75M12.5 25H17.5C22.214 25 24.5711 25 26.0355 23.5355C27.5 22.0711 27.5 19.714 27.5 15C27.5 10.286 27.5 7.92893 26.0355 6.46447C24.5711 5 22.214 5 17.5 5H12.5C7.78595 5 5.42893 5 3.96447 6.46447C2.5 7.92893 2.5 10.286 2.5 15C2.5 19.714 2.5 22.0711 3.96447 23.5355C5.42893 25 7.78595 25 12.5 25Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                    <h5 class="text-black dark:text-white text-base font-normal leading-6 ml-5">Pagedone1234@gmail.com</h5>
                                </a>
                                <a href="javascript:;" class="flex items-center">
                                    <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M25 12.9169C25 17.716 21.1939 21.5832 18.2779 24.9828C16.8385 26.6609 16.1188 27.5 15 27.5C13.8812 27.5 13.1615 26.6609 11.7221 24.9828C8.80612 21.5832 5 17.716 5 12.9169C5 10.1542 6.05357 7.5046 7.92893 5.55105C9.8043 3.59749 12.3478 2.5 15 2.5C17.6522 2.5 20.1957 3.59749 22.0711 5.55105C23.9464 7.5046 25 10.1542 25 12.9169Z" stroke="currentColor" stroke-width="2"/>
                                        <path d="M17.5 11.6148C17.5 13.0531 16.3807 14.219 15 14.219C13.6193 14.219 12.5 13.0531 12.5 11.6148C12.5 10.1765 13.6193 9.01058 15 9.01058C16.3807 9.01058 17.5 10.1765 17.5 11.6148Z" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                    <h5 class="text-black dark:text-white text-base font-normal leading-6 ml-5">654 Sycamore Avenue, Meadowville, WA 76543</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="contact-form-card p-5 lg:rounded-r-2xl rounded-2xl lg:p-11">
                <h2 class="text-indigo-600 dark:text-violet-300 font-manrope text-4xl font-semibold leading-10 mb-3">Stuur ons een bericht</h2>
                <p class="contact-intro">Vertel ons waar je tegenaan loopt. We reageren meestal binnen &eacute;&eacute;n werkdag.</p>

                <form id="contact-form" class="contact-form" novalidate>
                    <div class="contact-row contact-row--name">
                        <div class="contact-field">
                            <label class="contact-label" for="first-name">Voornaam</label>
                            <input class="contact-input" id="first-name" name="first_name" type="text" autocomplete="given-name" placeholder="Sanne">
                        </div>
                        <div class="contact-field">
                            <label class="contact-label" for="name-prefix">Voorvoegsel</label>
                            <input class="contact-input" id="name-prefix" name="name_prefix" type="text" autocomplete="additional-name" placeholder="van der">
                        </div>
                        <div class="contact-field">
                            <label class="contact-label" for="last-name">Achternaam</label>
                            <input class="contact-input" id="last-name" name="last_name" type="text" autocomplete="family-name" placeholder="Jansen">
                        </div>
                    </div>

                    <div class="contact-row">
                        <div class="contact-field">
                            <label class="contact-label" for="email">E-mailadres</label>
                            <input class="contact-input" id="email" name="email" type="email" autocomplete="email" placeholder="naam@voorbeeld.nl">
                        </div>
                        <div class="contact-field">
                            <label class="contact-label" for="phone">Telefoonnummer</label>
                            <input class="contact-input" id="phone" name="phone" type="tel" autocomplete="tel" placeholder="06 12 34 56 78">
                        </div>
                    </div>

                    <fieldset class="contact-methods">
                        <legend class="contact-legend">Voorkeur voor contact</legend>
                        <div class="contact-methods__options">
                            <label class="contact-radio">
                                <input type="radio" name="contact_method" value="email" checked>
                                <span class="contact-radio__dot" aria-hidden="true"></span>
                                E-mail
                            </label>
                            <label class="contact-radio">
                                <input type="radio" name="contact_method" value="phone">
                                <span class="contact-radio__dot" aria-hidden="true"></span>
                                Telefoon
                            </label>
                        </div>
                    </fieldset>

                    <div class="contact-field">
                        <label class="contact-label" for="message">Bericht</label>
                        <textarea class="contact-input contact-input--message" id="message" name="message" rows="6" placeholder="Waar kunnen we je mee helpen?"></textarea>
                    </div>

                    <button id="contact-submit" type="submit" class="contact-submit">
                        <span class="contact-submit__label">Verstuur bericht</span>
                    </button>

                    <p id="contact-status" role="status" aria-live="polite" class="sr-only"></p>
                </form>
            </div>
        </div>
</section>

<?php include dirname(__DIR__, 2) . '/ui/footer.php'; ?>

<div class="contact-flight-layer" id="contact-flight-layer" aria-hidden="true">
    <span class="contact-ghost contact-ghost--2">
        <svg viewBox="0 0 64 64" focusable="false"><use href="#contact-pigeon-symbol"/></svg>
    </span>
    <span class="contact-ghost contact-ghost--3">
        <svg viewBox="0 0 64 64" focusable="false"><use href="#contact-pigeon-symbol"/></svg>
    </span>
    <span class="contact-trail-dot contact-trail-dot--2"></span>
    <span class="contact-trail-dot contact-trail-dot--3"></span>
    <span class="contact-pigeon">
        <span class="contact-pigeon__streak"></span>
        <svg viewBox="0 0 64 64" focusable="false">
            <g fill="currentColor">
                <path d="M16 34 3 27l4 8-3 7 12-3z"/>
                <path d="M18 44c-3-6-2-13 3-18 4-4 9-6 14-6 4 0 8 2 10 5l-3 5c-2-2-4-3-7-3-5 0-9 3-11 7l-1 3c-1 4-3 6-5 7z"/>
                <circle cx="45" cy="21" r="7"/>
                <path d="M51 18h8l-8 5z"/>
            </g>
            <circle cx="47" cy="19" r="1.3" fill="var(--contact-pigeon-eye)"/>
            <path class="contact-pigeon__wing" fill="currentColor" d="M24 26c4-4 9-6 14-5-1 5-4 9-9 11-4 1-7-1-5-6z"/>
        </svg>
    </span>
</div>
</body>
</html>