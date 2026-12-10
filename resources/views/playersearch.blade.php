<x-mainlayout>
    <div class="flex-1 flex flex-col items-center justify-center gap-6 px-4 py-8">
        @if(isset($error))
            <div id="search-error-banner"
                 class="flex flex-col md:flex-row justify-between w-full max-w-sm p-4 bg-white border border-gray-100 rounded-lg shadow-xs dark:bg-gray-700 dark:border-gray-600">
                <div class="flex flex-col items-start mb-3 me-4 md:items-center md:flex-row md:mb-0">
                    <span class="flex items-center mb-2 border-gray-200 md:pe-4 md:me-4 md:border-e md:mb-0 dark:border-gray-600">
                        <span class="self-center text-lg font-semibold whitespace-nowrap text-gray-900 dark:text-white">Error</span>
                    </span>
                    <p class="flex items-center text-sm font-normal text-gray-500 dark:text-gray-400">{{$error}}</p>
                </div>
            </div>
        @endif
        <div
            class="flex flex-col justify-between p-4 w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
            <form method="POST">
                @csrf
                <div class="space-y-6">
                    <h5 class="text-xl font-medium text-gray-900 dark:text-white">osu! user lookup</h5>
                    <div>
                        <label for="username" class="sr-only">osu! user ID or username</label>
                        <input type="text" name="username" id="username"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                               placeholder="Enter an osu userid or username" required />
                    </div>
                    <button type="submit"
                            class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
                </div>
            </form>
        </div>
    </div>
</x-mainlayout>
