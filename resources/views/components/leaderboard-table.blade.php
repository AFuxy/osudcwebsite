@props(['title', 'description', 'columnLabel', 'leaderboard', 'valueKey', 'decimals' => 0])

<x-mainlayout>
    <div class="mx-auto mt-8 mb-8 overflow-x-auto shadow-md rounded-lg bg-white dark:bg-gray-800 flex flex-col items-center justify-between lg:max-w-7xl w-[calc(100%-2rem)]">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <caption
                class="p-5 text-lg font-semibold text-left rtl:text-right text-gray-900 bg-white dark:text-white dark:bg-gray-800">
                {{ $title }}
                <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400">{{ $description }}</p>
            </caption>
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    #
                </th>
                <th scope="col" class="px-6 py-3">
                    Username
                </th>
                <th scope="col" class="px-6 py-3">
                    {{ $columnLabel }}
                </th>
            </tr>
            </thead>
            <tbody>
            @foreach($leaderboard as $entry)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $entry->placement }}
                    </th>
                    <td class="px-6 py-4">
                        <a href="{{ route('userinfo', ['username' => $entry->user_id]) }}">{{ $entry->username }}</a>
                    </td>
                    <td class="px-6 py-4">
                        {{ $decimals > 0 ? round($entry->{$valueKey}, $decimals) : number_format($entry->{$valueKey}) }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <div class="w-full p-4 bg-white dark:bg-gray-800 flex justify-center">
            <x-paginator :model="$leaderboard"></x-paginator>
        </div>
    </div>
</x-mainlayout>
