
<?php
// Start session before any HTML output.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$scriptDir = str_replace('\\', '/', dirname($scriptName));
$pagesPosition = stripos($scriptDir, '/pages');
$baseUrl = $scriptDir;

if ($pagesPosition !== false) {
    $baseUrl = substr($scriptDir, 0, $pagesPosition);
}

$baseUrl = rtrim($baseUrl, '/');

$flowbiteSrc = $baseUrl . '/node_modules/flowbite/dist/flowbite.min.js';
$profileImg = $baseUrl . '/media/gibLogo.png';
$logoImg = $baseUrl . '/media/gibLogo.png';

$navItems = [
        [
                'label' => 'Membership',
                'href' => $baseUrl . '/index.php#membership',
                'match' => stripos($scriptName, '/index.php') !== false
        ],
        [
                'label' => 'Zenmode',
                'href' => $baseUrl . '/pages/zenmode/zenmode.php',
                'match' => stripos($scriptName, '/pages/zenmode/zenmode.php') !== false
        ],
        [
                'label' => 'FiTrack',
                'href' => $baseUrl . '/pages/fitagenda/fitagenda.php',
                'match' => stripos($scriptName, '/pages/fitagenda/fitagenda.php') !== false
        ],
        [
                'label' => 'TracKcal',
                'href' => $baseUrl . '/pages/caltracker/caltracker.php',
                'match' => stripos($scriptName, '/pages/caltracker/caltracker.php') !== false
        ],
        [
                'label' => 'Contact',
                'href' => $baseUrl . '/pages/contact/contact.php',
                'match' => stripos($scriptName, '/pages/contact/contact.php') !== false
        ],
];
?>

<nav class="bg-yellow-400 dark:bg-blue-950 sticky w-full z-20 top-0 border-b border-amber-200 dark:border-b-heading">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto">

        <!-- Original logo -->
        <a
                href="<?php echo htmlspecialchars($baseUrl . '/index.php#hero', ENT_QUOTES, 'UTF-8'); ?>"
                class="flex items-center space-x-3 rtl:space-x-reverse"
        >
            <img
                    src="<?php echo htmlspecialchars($logoImg, ENT_QUOTES, 'UTF-8'); ?>"
                    class="h-18"
                    alt="GIB logo"
            />

            <span class="self-center text-xl text-heading dark:text-white font-semibold whitespace-nowrap">
                GIB
            </span>
        </a>

        <div class="flex items-center md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">

            <!-- Profile dropdown: updated -->
            <div class="relative">
                <button
                        type="button"
                        class="flex text-sm bg-neutral-primary rounded-full md:me-0 focus:ring-4 focus:ring-neutral-tertiary"
                        id="user-menu-button"
                        aria-expanded="false"
                        aria-controls="user-dropdown"
                >
                    <span class="sr-only">Open user menu</span>

                    <img
                            class="w-8 h-8 rounded-full"
                            src="<?php echo htmlspecialchars($profileImg, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="user photo"
                    />
                </button>

                <div
                        class="hidden absolute right-0 top-full mt-2 bg-amber-200 dark:bg-gray-700 border dark:border-gray-400 border-black rounded-base shadow-lg w-44"
                        id="user-dropdown"
                >
                    <div class="px-4 py-3 text-sm border-b border-black dark:border-gray-400">
                        <span class="block text-heading dark:text-white font-medium">
                            Joseph McFall
                        </span>

                        <span class="block text-body dark:text-gray-300 truncate">
                            name@flowbite.com
                        </span>
                    </div>

                    <ul class="p-2 text-sm text-body dark:text-gray-300 font-medium">

                        <li>
                            <a
                                    href="<?php echo htmlspecialchars($baseUrl . '/pages/Settings/Settings.php', ENT_QUOTES, 'UTF-8'); ?>"
                                    class="block w-full p-2 hover:bg-amber-100 hover:text-heading rounded"
                            >
                                Settings
                            </a>
                        </li>

                        <li>
                            <?php if (!empty($_SESSION['loggedIn'])): ?>

                                <a
                                        href="<?php echo htmlspecialchars($baseUrl . '/logout.php', ENT_QUOTES, 'UTF-8'); ?>"
                                        class="block w-full p-2 hover:bg-amber-100 dark:hover:bg-violet-900 hover:text-heading rounded"
                                >
                                    Sign out
                                </a>

                            <?php else: ?>

                                <a
                                        href="<?php echo htmlspecialchars($baseUrl . '/pages/signInPage/signUpPage.php', ENT_QUOTES, 'UTF-8'); ?>"
                                        class="block w-full p-2 hover:bg-amber-100 dark:hover:bg-violet-900 hover:text-heading rounded"
                                >
                                    Sign in
                                </a>

                            <?php endif; ?>
                        </li>

                    </ul>
                </div>
            </div>

            <!-- Original mobile menu button -->
            <button
                    data-collapse-toggle="navbar-user"
                    type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-body dark:text-white rounded-base md:hidden hover:bg-neutral-secondary-soft hover:text-heading focus:outline-none focus:ring-2 focus:ring-neutral-tertiary"
                    aria-controls="navbar-user"
                    aria-expanded="false"
            >
                <span class="sr-only">Open main menu</span>

                <svg
                        class="w-6 h-6"
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        fill="none"
                        viewBox="0 0 24 24"
                >
                    <path
                            stroke="currentColor"
                            stroke-linecap="round"
                            stroke-width="2"
                            d="M5 7h14M5 12h14M5 17h14"
                    />
                </svg>
            </button>
        </div>

        <!-- Original navigation -->
        <div
                class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1"
                id="navbar-user"
        >
            <ul
                    id="primary-navigation-links"
                    class="relative font-medium flex flex-col p-4 md:p-0 mt-4 border dark:border-heading rounded-base bg-amber-100 dark:bg-blue-950 md:flex-row md:space-x-8 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-transparent"
            >
                <li
                        id="navigation-highlight"
                        aria-hidden="true"
                        class="pointer-events-none absolute left-0 top-0 z-0 hidden list-none rounded-lg bg-amber-100 opacity-0 dark:bg-heading md:block"
                ></li>

                <?php foreach ($navItems as $item): ?>
                    <li>
                        <a
                                data-nav-link
                                href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="relative z-10 block rounded px-3 py-2 text-heading dark:text-white hover:bg-amber-100 dark:hover:bg-heading md:bg-transparent md:hover:bg-transparent md:dark:bg-transparent md:dark:hover:bg-transparent md:pl-3 md:pr-3 <?php echo $item['match'] ? 'bg-amber-400 dark:bg-heading md:bg-transparent md:dark:bg-transparent' : ''; ?>"
                                <?php echo $item['match'] ? 'aria-current="page"' : ''; ?>
                        >
                            <?php echo htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>

            </ul>
        </div>
    </div>
</nav>

<!-- Dropdown JavaScript: works independently of Flowbite -->
<script>
    (() => {
        const button = document.getElementById('user-menu-button');
        const dropdown = document.getElementById('user-dropdown');

        if (!button || !dropdown) {
            return;
        }

        // Toggle dropdown when clicking the profile image.
        button.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();

            const isOpen = !dropdown.classList.contains('hidden');

            dropdown.classList.toggle('hidden', isOpen);
            button.setAttribute('aria-expanded', String(!isOpen));
        });

        // Close dropdown when clicking elsewhere.
        document.addEventListener('click', (event) => {
            if (
                !dropdown.contains(event.target) &&
                !button.contains(event.target)
            ) {
                dropdown.classList.add('hidden');
                button.setAttribute('aria-expanded', 'false');
            }
        });

        // Close dropdown with Escape.
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                dropdown.classList.add('hidden');
                button.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>

<!-- Original Flowbite script, retained for the mobile menu -->
<script src="<?php echo htmlspecialchars($flowbiteSrc, ENT_QUOTES, 'UTF-8'); ?>" defer></script>

<script>
    (() => {
        const navigation = document.getElementById('primary-navigation-links');
        const highlight = document.getElementById('navigation-highlight');

        if (!navigation || !highlight) {
            return;
        }

        const activeLink = navigation.querySelector(
            '[data-nav-link][aria-current="page"]'
        );

        const desktopLayout = window.matchMedia('(min-width: 768px)');

        function moveHighlight(link) {
            if (!link || !desktopLayout.matches) {
                highlight.style.opacity = '0';
                return;
            }

            const linkBounds = link.getBoundingClientRect();
            const navigationBounds = navigation.getBoundingClientRect();

            highlight.style.width = `${linkBounds.width}px`;
            highlight.style.height = `${linkBounds.height}px`;

            highlight.style.transform =
                `translate(${linkBounds.left - navigationBounds.left}px, ` +
                `${linkBounds.top - navigationBounds.top}px)`;

            highlight.style.opacity = '1';
        }

        highlight.style.transition = 'none';
        moveHighlight(activeLink);
        highlight.getBoundingClientRect();

        window.requestAnimationFrame(() => {
            highlight.style.transition =
                'transform 300ms ease-in-out, width 300ms ease-in-out, height 300ms ease-in-out';
        });

        navigation.addEventListener('pointerover', (event) => {
            if (event.pointerType === 'mouse') {
                const link = event.target.closest('[data-nav-link]');

                if (link && navigation.contains(link)) {
                    moveHighlight(link);
                }
            }
        });

        navigation.addEventListener('pointerleave', () => {
            moveHighlight(activeLink);
        });

        navigation.addEventListener('focusin', (event) => {
            const link = event.target.closest('[data-nav-link]');

            if (link && navigation.contains(link)) {
                moveHighlight(link);
            }
        });

        navigation.addEventListener('focusout', (event) => {
            if (!navigation.contains(event.relatedTarget)) {
                moveHighlight(activeLink);
            }
        });

        desktopLayout.addEventListener('change', () => {
            moveHighlight(activeLink);
        });

        window.addEventListener('resize', () => {
            moveHighlight(activeLink);
        });
    })();
</script>
