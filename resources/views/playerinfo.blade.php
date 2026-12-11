@php
    $sortUrl = function (string $column, string $initialDir = 'desc') use ($player, $sort, $dir, $hideNoPp): string {
        $params = ['username' => $player->user_id];
        if ($hideNoPp) {
            $params['hide_no_pp'] = 1;
        }

        if ($sort !== $column) {
            $params['sort'] = $column;
            $params['dir'] = $initialDir;
        } elseif ($dir === $initialDir) {
            $params['sort'] = $column;
            $params['dir'] = $initialDir === 'desc' ? 'asc' : 'desc';
        }

        return route('userinfo', $params);
    };

    $toggleNoPpParams = ['username' => $player->user_id];
    if ($sort) {
        $toggleNoPpParams['sort'] = $sort;
        $toggleNoPpParams['dir'] = $dir;
    }
    if (!$hideNoPp) {
        $toggleNoPpParams['hide_no_pp'] = 1;
    }
    $toggleNoPpUrl = route('userinfo', $toggleNoPpParams);
@endphp

<x-mainlayout>
    <div
        class="mx-auto mt-8 overflow-x-auto shadow-md rounded-lg flex flex-col justify-between lg:max-w-7xl w-[calc(100%-2rem)] bg-white border border-gray-200 dark:bg-gray-800 dark:border-gray-700 mb-5">
        <div class="flex justify-end px-4 pt-4">
        </div>
        <div class="flex flex-col items-center pb-10">
            <img class="w-24 h-24 mb-3 rounded-full shadow-lg" src="https://a.ppy.sh/{{$player->user_id}}" alt="{{$player->username}}'s avatar" />
            <h5 class="mb-1 text-xl font-medium text-gray-900 dark:text-white"><a href="https://osu.ppy.sh/users/{{$player->user_id}}" target="_blank" rel="noopener noreferrer">{{$player->username}}</a></h5>
        </div>
    </div>

    <div
        class="mx-auto overflow-x-auto shadow-md rounded-lg flex flex-col justify-between lg:max-w-7xl w-[calc(100%-2rem)] bg-white border border-gray-200 dark:bg-gray-800 dark:border-gray-700 mb-5">
        <dl
            class="grid max-w-screen-xl grid-cols-2 gap-8 p-4 mx-auto text-gray-900 sm:grid-cols-3 xl:grid-cols-6 dark:text-white sm:p-8">
            <div class="flex flex-col items-center justify-center">
                @if(!is_null($player->rank))
                    <dt class="mb-2 text-3xl font-extrabold">#{{number_format($player->rank)}}</dt>
                @else
                    <dt class="mb-2 text-3xl font-extrabold">Unknown</dt>
                @endif
                <dd class="text-gray-500 dark:text-gray-400">Rank</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{number_format($player->completed_daily_challenges)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Completed daily challenges</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{round($player->average_accuracy, 3)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Average accuracy</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{number_format($player->total_attempts)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Total attempts</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{number_format($player->current_streak)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Current streak</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{number_format($player->total_score)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Total score</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{number_format($player->average_placement)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Average placement</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{is_null($player->total_pp) ? 'N/A' : number_format($player->total_pp)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Total pp</dd>
            </div>
            <div class="flex flex-col items-center justify-center">
                <dt class="mb-2 text-3xl font-extrabold">{{is_null($player->weighted_pp) ? 'N/A' : number_format($player->weighted_pp)}}</dt>
                <dd class="text-gray-500 dark:text-gray-400">Weighted pp</dd>
            </div>
        </dl>
    </div>


    <div
        class="mx-auto mb-8 overflow-x-auto shadow-md rounded-lg bg-white dark:bg-gray-800 flex flex-col justify-between lg:max-w-7xl w-[calc(100%-2rem)]">
        <div class="px-6 py-3 flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 dark:border-gray-700">
            <span class="text-sm font-medium text-gray-900 dark:text-white">Daily challenges</span>
            <a id="hide-no-pp-toggle" href="{{ $toggleNoPpUrl }}"
               class="inline-flex items-center gap-3 text-sm font-medium text-gray-900 dark:text-gray-300 cursor-pointer select-none">
                <span data-toggle-track class="relative inline-flex items-center w-11 h-6 rounded-full transition-colors {{ $hideNoPp ? 'bg-blue-600' : 'bg-gray-200 dark:bg-gray-700' }}">
                    <span data-toggle-thumb class="inline-block w-5 h-5 bg-white rounded-full shadow-xs transform transition-transform {{ $hideNoPp ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                </span>
                <span>Hide rows without PP</span>
            </a>
        </div>
        <table id="daily-challenges-table" class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <x-sortable-th column="daily_challenge" initialDir="desc" label="Daily challenge" :href="$sortUrl('daily_challenge', 'desc')" :active="$sort === 'daily_challenge'" :direction="$dir ?? 'desc'" />
                <x-sortable-th column="score" initialDir="desc" label="Score" :href="$sortUrl('score', 'desc')" :active="$sort === 'score'" :direction="$dir ?? 'desc'" />
                <x-sortable-th column="accuracy" initialDir="desc" label="Accuracy" :href="$sortUrl('accuracy', 'desc')" :active="$sort === 'accuracy'" :direction="$dir ?? 'desc'" />
                <x-sortable-th column="attempts" initialDir="desc" label="Attempts" :href="$sortUrl('attempts', 'desc')" :active="$sort === 'attempts'" :direction="$dir ?? 'desc'" />
                <x-sortable-th column="placement" initialDir="asc" label="Final placement" :href="$sortUrl('placement', 'asc')" :active="$sort === 'placement'" :direction="$dir ?? 'asc'" />
                <x-sortable-th column="pp" initialDir="desc" label="pp" :href="$sortUrl('pp', 'desc')" :active="$sort === 'pp'" :direction="$dir ?? 'desc'" />
            </tr>
            </thead>
            <tbody>
            @php $visibleCount = 0; @endphp
            @foreach($dailychallenges as $entry)
                @php
                    $hasPp = !is_null($entry->pp) && $entry->pp != -1;
                    $isHiddenRow = $hideNoPp && !$hasPp;
                    if (!$isHiddenRow) {
                        $visibleCount++;
                    }
                @endphp
                <tr class="{{ $isHiddenRow ? 'hidden ' : '' }}bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200"
                    data-row
                    data-daily_challenge="{{ $entry->daily_challenge }}"
                    data-score="{{ $entry->score }}"
                    data-accuracy="{{ $entry->accuracy }}"
                    data-attempts="{{ $entry->attempts }}"
                    data-placement="{{ $entry->placement }}"
                    data-pp="{{ is_null($entry->pp) ? '' : $entry->pp }}"
                    data-has-pp="{{ $hasPp ? '1' : '0' }}">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{number_format($entry->daily_challenge)}}
                    </th>
                    <td class="px-6 py-4">
                        {{number_format($entry->score)}}
                    </td>
                    <td class="px-6 py-4">
                        {{$entry->accuracy}}
                    </td>
                    <td class="px-6 py-4">
                        {{number_format($entry->attempts)}}
                    </td>
                    <td class="px-6 py-4">
                        {{number_format($entry->placement)}}
                    </td>
                    @if ($entry->pp == -1)
                    <td class="px-6 py-4" title="The amount of pp this score is worth hasn't been calculated yet">
                        N/A
                    </td>
                    @elseif (is_null($entry->pp))
                    <td class="px-6 py-4" title="PP is not awarded for this score">
                        -
                    </td>
                    @elseif ($entry->dailyChallenge?->ruleset_id == 0)
                    <td class="px-6 py-4">
                        {{number_format($entry->pp)}}
                    </td>
                    @else
                    <td class="px-6 py-4" title="This pp value is not used for total and weighted pp calculation since this daily challenge was a non standard game mode">
                        {{number_format($entry->pp)}}*
                    </td>
                    @endif
                </tr>
            @endforeach
            <tr id="no-pp-empty-row" class="{{ $visibleCount > 0 ? 'hidden ' : '' }}bg-white dark:bg-gray-800">
                <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                    No daily challenges with PP data found.
                </td>
            </tr>
            </tbody>
        </table>
    </div>

    <script>
        (function () {
            const table = document.getElementById('daily-challenges-table');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr[data-row]'));
            const emptyRow = document.getElementById('no-pp-empty-row');
            const toggleLink = document.getElementById('hide-no-pp-toggle');
            const toggleTrack = toggleLink.querySelector('[data-toggle-track]');
            const toggleThumb = toggleLink.querySelector('[data-toggle-thumb]');
            const sortLinks = Array.from(table.querySelectorAll('a[data-sort-column]'));

            const state = {
                sort: @json($sort),
                dir: @json($dir),
                hideNoPp: @json($hideNoPp),
            };

            function getNumericValue(row, column) {
                const raw = row.dataset[column];
                if (column === 'pp') {
                    if (raw === '' || raw === '-1') {
                        return null;
                    }
                    return Number(raw);
                }
                return Number(raw);
            }

            function renderTable() {
                const activeSort = state.sort || 'daily_challenge';
                const activeDir = state.sort ? state.dir : 'asc';

                const sorted = rows.slice().sort(function (a, b) {
                    const aVal = getNumericValue(a, activeSort);
                    const bVal = getNumericValue(b, activeSort);

                    if (aVal === null && bVal === null) {
                        return Number(a.dataset.daily_challenge) - Number(b.dataset.daily_challenge);
                    }
                    if (aVal === null) return 1;
                    if (bVal === null) return -1;

                    if (aVal === bVal) {
                        return Number(a.dataset.daily_challenge) - Number(b.dataset.daily_challenge);
                    }
                    return activeDir === 'asc' ? aVal - bVal : bVal - aVal;
                });

                let visibleCount = 0;
                const fragment = document.createDocumentFragment();
                sorted.forEach(function (row) {
                    const shouldHide = state.hideNoPp && row.dataset.hasPp !== '1';
                    row.classList.toggle('hidden', shouldHide);
                    if (!shouldHide) {
                        visibleCount++;
                    }
                    fragment.appendChild(row);
                });

                emptyRow.classList.toggle('hidden', visibleCount > 0);
                fragment.appendChild(emptyRow);
                tbody.appendChild(fragment);

                sortLinks.forEach(function (link) {
                    const col = link.dataset.sortColumn;
                    const icon = link.querySelector('[data-sort-icon]');
                    const isActive = state.sort === col;

                    icon.classList.toggle('opacity-40', !isActive);
                    icon.classList.toggle('rotate-180', isActive && state.dir === 'asc');
                    icon.innerHTML = isActive
                        ? '<path d="M12 16.5l-6-6h12l-6 6z"/>'
                        : '<path d="M12 5l4 4H8l4-4zm0 14l-4-4h8l-4 4z"/>';
                });

                toggleTrack.classList.toggle('bg-blue-600', state.hideNoPp);
                toggleTrack.classList.toggle('bg-gray-200', !state.hideNoPp);
                toggleTrack.classList.toggle('dark:bg-gray-700', !state.hideNoPp);
                toggleThumb.classList.toggle('translate-x-5', state.hideNoPp);
                toggleThumb.classList.toggle('translate-x-0.5', !state.hideNoPp);

                const url = new URL(window.location.href);
                url.searchParams.delete('ppsort');
                if (state.sort) {
                    url.searchParams.set('sort', state.sort);
                    url.searchParams.set('dir', state.dir);
                } else {
                    url.searchParams.delete('sort');
                    url.searchParams.delete('dir');
                }
                if (state.hideNoPp) {
                    url.searchParams.set('hide_no_pp', '1');
                } else {
                    url.searchParams.delete('hide_no_pp');
                }
                window.history.replaceState({}, '', url.toString());
            }

            sortLinks.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const col = link.dataset.sortColumn;
                    const initialDir = link.dataset.initialDir || 'desc';

                    if (state.sort !== col) {
                        state.sort = col;
                        state.dir = initialDir;
                    } else if (state.dir === initialDir) {
                        state.dir = initialDir === 'desc' ? 'asc' : 'desc';
                    } else {
                        state.sort = null;
                        state.dir = null;
                    }

                    renderTable();
                });
            });

            toggleLink.addEventListener('click', function (e) {
                e.preventDefault();
                state.hideNoPp = !state.hideNoPp;
                renderTable();
            });
        })();
    </script>
</x-mainlayout>
