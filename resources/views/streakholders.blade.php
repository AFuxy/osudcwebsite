<x-mainlayout>
    <div class="mx-auto mt-8 mb-8 overflow-x-auto shadow-md rounded-lg flex flex-col justify-between lg:max-w-7xl w-[calc(100%-2rem)]">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <caption
                class="p-5 text-lg font-semibold text-left rtl:text-right text-gray-900 bg-white dark:text-white dark:bg-gray-800">
                All current full streakholders
                <p class="mt-1 text-sm font-normal text-gray-500 dark:text-gray-400">Here you can find all players that have played every single day</p>
            </caption>
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Username
                </th>
                <th scope="col" class="px-6 py-3">
                    Total Score
                </th>
                <th scope="col" class="px-6 py-3">
                    Total Attempts
                </th>
            </tr>
            </thead>
            <tbody>
            @foreach($players as $entry)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        <a href="{{route('userinfo', ['username' => $entry->user_id])}}">{{$entry->username}}</a>
                    </th>
                    <td class="px-6 py-4">
                        {{number_format($entry->total_score)}}
                    </td>
                    <td class="px-6 py-4">
                        {{number_format($entry->total_attempts)}}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-mainlayout>
