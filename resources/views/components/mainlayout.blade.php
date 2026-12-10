<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>osu Daily Challenge Statistics</title>
        <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet"/>
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                darkMode: 'class',
            };
            const savedTheme = localStorage.getItem('color-theme');
            if (savedTheme === 'amoled') {
                document.documentElement.classList.add('dark', 'amoled');
            } else if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('amoled');
            } else {
                document.documentElement.classList.remove('dark', 'amoled');
            }
        </script>
        <style>
            html {
                scrollbar-gutter: stable;
                scrollbar-width: thin;
                scrollbar-color: #9ca3af #f3f4f6;
            }

            ::-webkit-scrollbar {
                width: 8px;
                height: 8px;
            }

            ::-webkit-scrollbar-track {
                background: #f3f4f6;
            }

            ::-webkit-scrollbar-thumb {
                background-color: #9ca3af;
                border-radius: 9999px;
            }

            ::-webkit-scrollbar-thumb:hover {
                background-color: #6b7280;
            }

            html.dark {
                scrollbar-color: #374151 #111827;
            }

            html.dark::-webkit-scrollbar-track {
                background: #111827;
            }

            html.dark::-webkit-scrollbar-thumb {
                background-color: #374151;
            }

            html.dark::-webkit-scrollbar-thumb:hover {
                background-color: #4b5563;
            }

            html.amoled {
                scrollbar-color: #262626 #000000;
            }

            html.amoled::-webkit-scrollbar-track {
                background: #000000;
            }

            html.amoled::-webkit-scrollbar-thumb {
                background-color: #262626;
            }

            html.amoled::-webkit-scrollbar-thumb:hover {
                background-color: #404040;
            }

            html.amoled body,
            html.amoled nav,
            html.amoled footer,
            html.amoled .dark\:bg-gray-900,
            html.amoled .dark\:bg-gray-800 {
                background-color: #000000 !important;
            }

            html.amoled .dark\:bg-gray-700,
            html.amoled .dark\:bg-gray-600 {
                background-color: #0a0a0a !important;
            }

            html.amoled .dark\:border-gray-700,
            html.amoled .dark\:border-gray-600,
            html.amoled .dark\:border-gray-500 {
                border-color: #262626 !important;
            }

            html.amoled .dark\:hover\:bg-gray-700:hover,
            html.amoled .dark\:hover\:bg-gray-600:hover {
                background-color: #141414 !important;
            }
        </style>
    </head>

    <body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white min-h-screen flex flex-col">
        <nav class="bg-white border-gray-200 dark:bg-gray-900 dark:border-gray-700">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <a href="/" class="flex items-center">
                    <span class="self-center text-2xl font-semibold whitespace-nowrap text-gray-900 dark:text-white">osu daily Challenge
                            Stats</span>
                </a>
                <div class="flex items-center gap-2 md:order-2">
                    <button id="theme-toggle" type="button" aria-label="Toggle dark mode"
                            title="Click to switch theme, double-click for AMOLED mode"
                            class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-200 dark:focus-visible:ring-gray-700 rounded-lg text-sm p-2.5">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <button data-collapse-toggle="navbar-dropdown" type="button"
                            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                            aria-controls="navbar-dropdown" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M1 1h15M1 7h15M1 13h15"/>
                        </svg>
                    </button>
                </div>
                <div class="hidden w-full md:block md:w-auto md:order-1" id="navbar-dropdown">
                    <ul
                        class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                        <li>
                            <a href="https://osu.ppy.sh/users/15818914"
                               class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">
                                Creator
                            </a>
                        </li>
                        <li>
                            <a href="https://github.com/SliceCraft/osudcwebsite"
                               class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">
                                Github
                            </a>
                        </li>
                        <li>
                            <a href="/user"
                               class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">User
                                Lookup</a>
                        </li>
                        <li>
                            <a href="/streakholders"
                               class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Streak holders</a>
                        </li>
                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar"
                                    class="flex items-center justify-between w-full py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 md:w-auto dark:text-white md:dark:hover:text-blue-500 dark:focus:text-white dark:border-gray-700 dark:hover:bg-gray-700 md:dark:hover:bg-transparent">
                                Leaderboards
                                <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                     fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="m1 1 4 4 4-4"/>
                                </svg>
                            </button>
                            <!-- Dropdown menu -->
                            <div id="dropdownNavbar"
                                 class="z-50 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 dark:bg-gray-700 dark:divide-gray-600">
                                <ul class="py-2 text-sm text-gray-700 dark:text-gray-400"
                                    aria-labelledby="dropdownLargeButton">
                                    <li>
                                        <a href="/leaderboard/weightedpp"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Weighted pp</a>
                                    </li>
                                    <li>
                                        <a href="/leaderboard/score"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Total
                                            Score</a>
                                    </li>
                                    <li>
                                        <a href="/leaderboard/attempts"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Total
                                            Attempts</a>
                                    </li>
                                    <li>
                                        <a href="/leaderboard/placement"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Average
                                            Placement</a>
                                    </li>
                                    <li>
                                        <a href="/leaderboard/accuracy"
                                           class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white">Average
                                            Accuracy</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        @php
            $now = \Carbon\Carbon::now()->utcOffset(0);
            $mightBeRecalculating = $now->hour == 0 && $now->minute >= 0 && $now->minute <= 30;
        @endphp
{{--        @if(true)--}}
        @if($mightBeRecalculating)
        <div id="marketing-banner"
             class="mx-auto mt-6 flex flex-col md:flex-row justify-between w-[calc(100%-2rem)] p-4 bg-white border border-gray-100 rounded-lg shadow-xs lg:max-w-7xl dark:bg-gray-700 dark:border-gray-600">
            <div class="flex flex-col items-start mb-3 me-4 md:items-center md:flex-row md:mb-0">
                <a class="flex items-center mb-2 border-gray-200 md:pe-4 md:me-4 md:border-e md:mb-0 dark:border-gray-600">
                    <span class="self-center text-lg font-semibold whitespace-nowrap text-gray-900 dark:text-white">Statistics Processing</span>
                </a>
                <p class="flex items-center text-sm font-normal text-gray-500 dark:text-gray-400">Everyday between 0:00 UTC and 0:30 UTC the information
                on this site can be inaccurate due to data fetching and recalculations happening in the background.</p>
            </div>
        </div>
        @endif

        {{$slot}}

        <footer class="mt-auto bg-white dark:bg-gray-900">
            <div class="w-full max-w-screen-xl mx-auto p-4 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    osu Daily Challenge Statistics is not affiliated with osu!, ppy Pty Ltd, or Dean &ldquo;peppy&rdquo; Herbert.
                </p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
        <script>
            (function () {
                const root = document.documentElement;
                const darkIcon = document.getElementById('theme-toggle-dark-icon');
                const lightIcon = document.getElementById('theme-toggle-light-icon');
                const toggleBtn = document.getElementById('theme-toggle');
                let clickTimer = null;

                function syncToggleUI() {
                    const isDark = root.classList.contains('dark');
                    const isAmoled = root.classList.contains('amoled');

                    lightIcon.classList.toggle('hidden', !isDark);
                    darkIcon.classList.toggle('hidden', isDark);
                    toggleBtn.title = isAmoled
                        ? 'Theme: AMOLED (click for light mode)'
                        : 'Click to switch theme';
                }

                syncToggleUI();

                toggleBtn.addEventListener('click', function () {
                    if (clickTimer) {
                        clearTimeout(clickTimer);
                    }
                    clickTimer = setTimeout(function () {
                        clickTimer = null;
                        if (root.classList.contains('amoled') || root.classList.contains('dark')) {
                            root.classList.remove('dark', 'amoled');
                            localStorage.setItem('color-theme', 'light');
                        } else {
                            root.classList.add('dark');
                            root.classList.remove('amoled');
                            localStorage.setItem('color-theme', 'dark');
                        }
                        syncToggleUI();
                    }, 220);
                });

                toggleBtn.addEventListener('dblclick', function () {
                    if (clickTimer) {
                        clearTimeout(clickTimer);
                        clickTimer = null;
                    }
                    root.classList.add('dark', 'amoled');
                    localStorage.setItem('color-theme', 'amoled');
                    syncToggleUI();
                });
            })();
        </script>
    </body>

</html>
