
<?php
require_once __DIR__ . "/../data/db_helper.php";


$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$scriptDir = str_replace('\\', '/', dirname($scriptName));
$pagesPosition = stripos($scriptDir, '/pages');
$baseUrl = $scriptDir;

if ($pagesPosition !== false) {
    $baseUrl = substr($scriptDir, 0, $pagesPosition);
}
$baseUrl = rtrim($baseUrl, '/');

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

<nav class="bg-yellow-400 dark:bg-blue-950 sticky w-full z-20 top-0 border-amber-200 dark:border-heading">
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
                        class="flex text-sm bg-neutral-primary rounded-full md:me-0 focus:ring-4 focus:ring-purple-200"
                        id="user-menu-button"
                        aria-expanded="false"
                        aria-controls="user-dropdown"
                >
                    <span class="sr-only">Gebruikersmenu openen</span>


                    <?php




                    if(isset($_SESSION['id']) && avatarUrl($_SESSION['id'],  "/media/avatars/") != null){


                        ?>






                    <img
                            class="w-8 h-8 rounded-full"
                            src="<?php echo htmlspecialchars(avatarUrl($_SESSION['id'],  __DIR__ . "../../media/avatars/"), ENT_QUOTES, 'UTF-8'); ?>"
                            alt="user photo"
                    />

                    <?php }else{




                        ?>

                    <img
                            class="w-8 h-8 rounded-full"
                            src="<?php echo htmlspecialchars($profileImg, ENT_QUOTES, 'UTF-8'); ?>"
                            alt="user photo"
                    />

                    <?php  } ?>
                </button>

                <div
                        class="hidden absolute right-0 top-full mt-2 bg-amber-200 dark:bg-gray-700 border dark:border-gray-400 border-black rounded-base shadow-lg w-44"
                        id="user-dropdown"
                >
                    <div class="px-4 py-3 text-sm border-b border-black dark:border-gray-400">
                        <span class="block text-heading dark:text-white font-medium">
                           <?php if(!empty($_SESSION['id'])) {
                               if(!empty(GetValueFromUser('display_name', $_SESSION['id']))) {


                                 echo GetValueFromUser('display_name', $_SESSION['id']);


                           }

                          }
                             ?>
                        </span>

                        <span class="block text-body dark:text-gray-300 truncate">
                             <?php  if(!empty($_SESSION['email'])) echo $_SESSION['email']; ?>
                        </span>
                    </div>

                    <ul class="p-2 text-sm text-body dark:text-gray-300 font-medium">

                        <li>
                            <a
                                    href="<?php echo htmlspecialchars($baseUrl . '/pages/Settings/Settings.php', ENT_QUOTES, 'UTF-8'); ?>"
                                    class="block w-full p-2 hover:bg-amber-100 hover:text-heading dark:hover:bg-violet-900 rounded"
                            >
                                Settings
                            </a>
                        </li>

                        <li>
                            <?php if (!empty($_SESSION['loggedIn'])): ?>

                                <a
                                        href="<?php echo htmlspecialchars($baseUrl . '/pages/LogOut/LogOut.php', ENT_QUOTES, 'UTF-8'); ?>"
                                        class="block w-full p-2 hover:bg-amber-100 dark:hover:bg-violet-900 hover:text-heading rounded"
                                >
                                    <button onclick="localStorage.removeItem('theme'); localStorage.removeItem('rainbow');">

                                        Sign out
                                    </button>

                                </a>

                            <?php else: ?>

                                <a
                                        href="<?php echo htmlspecialchars($baseUrl . '/pages/signInPage/signInPage.php', ENT_QUOTES, 'UTF-8'); ?>"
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
                <span class="sr-only">Hoofdmenu openen</span>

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
                        class="pointer-events-none absolute left-0 top-0 z-0 hidden list-none rounded-lg bg-amber-100 opacity-0 dark:bg-purple-600 md:block"
                ></li>

                <?php foreach ($navItems as $item): ?>
                    <li>
                        <a
                                data-nav-link
                                href="<?php echo htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8'); ?>"
                                class="relative z-10 block rounded px-3 py-2 text-heading dark:text-white hover:bg-amber-100 dark:hover:bg-purple-600 md:bg-transparent md:hover:bg-transparent md:dark:transparent md:dark:hover:bg-transparent md:pl-3 md:pr-3 <?php echo $item['match'] ? 'bg-amber-400 dark:bg-purple-600 md:bg-transparent md:dark:bg-transparent' : ''; ?>"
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

<script>
    (() => {
        const button = document.getElementById('user-menu-button');
        const dropdown = document.getElementById('user-dropdown');
        const mobileMenuButton = document.querySelector('[data-collapse-toggle="navbar-user"]');
        const mobileMenu = document.getElementById('navbar-user');
        const desktopLayout = window.matchMedia('(min-width: 768px)');

        if (button && dropdown) {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();

                const isOpen = !dropdown.classList.contains('hidden');

                dropdown.classList.toggle('hidden', isOpen);
                button.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', (event) => {
                if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                    dropdown.classList.add('hidden');
                    button.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    dropdown.classList.add('hidden');
                    button.setAttribute('aria-expanded', 'false');
                }
            });
        }

        if (!mobileMenuButton || !mobileMenu) {
            return;
        }

        function setMobileMenuOpen(isOpen) {
            mobileMenu.classList.toggle('hidden', !isOpen);
            mobileMenuButton.setAttribute('aria-expanded', String(isOpen));
        }

        mobileMenuButton.addEventListener('click', () => {
            const isOpen = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            setMobileMenuOpen(!isOpen);
        });
    })();
</script>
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

        mobileMenu.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setMobileMenuOpen(false);
            }
        });

        document.addEventListener('click', (event) => {
            if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                setMobileMenuOpen(false);
            }
        });

        desktopLayout.addEventListener('change', (event) => {
            if (event.matches) {
                setMobileMenuOpen(false);
            }
        });
    })();
</script>
