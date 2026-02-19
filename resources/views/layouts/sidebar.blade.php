<button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar"
    type="button"
    class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
    <span class="sr-only">Open sidebar</span>
    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
        <path clip-rule="evenodd" fill-rule="evenodd"
            d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
        </path>
    </svg>
</button>

<aside id="default-sidebar"
    class="hidden sm:w-80 sm:block top-0 left-0 z-40 w-80 h-auto transition-transform -translate-x-full sm:translate-x-0"
    aria-label="Sidebar">
    <div class=" h-screen px-3 py-4 overflow-y-auto bg-sky-700 w-72">
        <ul>
            <li class="flex justify-center items-center pr-11 mb-8">
                <img src="{{ asset('static_image/web2logo.png') }}" alt="logo" class="w-50 h-50">
                <h1 class="text-white font-extrabold text-xl">THREE S</h1>
            </li>
        </ul>
        <p class="text-gray-300 font-extrabold mb-6 ml-3 text-sm">MENU</p>
        <ul class="space-y-2 font-medium">
            @can('view calendar')
                <li>
                    <a href="{{ route('calendar') }}"
                        class="flex items-center p-2 rounded-lg dark:text-black hover:bg-gray-500 dark:hover:bg-gray-700 group my-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.7em" height="1.7em" viewBox="0 0 24 24">
                            <path fill="white"
                                d="M12 12h5v5h-5zm7-9h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2m0 2v2H5V5zM5 19V9h14v10z" />
                        </svg>
                        <span class="ms-3 text-white font-bold">Calendar</span>
                    </a>
                </li>
            @endcan
            @can('edit patient')
                <li>
                    <a href="{{ route('users.index') }}"
                        class="flex items-center w-full p-2 text-white font-bold transition duration-75 rounded-lg pl-11 group hover:bg-gray-500 dark:text-white dark:hover:bg-gray-700">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.7em" height="1.7em" viewBox="0 0 24 24">
                            <path fill="white"
                                d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 2a2 2 0 0 0-2 2a2 2 0 0 0 2 2a2 2 0 0 0 2-2a2 2 0 0 0-2-2m0 7c2.67 0 8 1.33 8 4v3H4v-3c0-2.67 5.33-4 8-4m0 1.9c-2.97 0-6.1 1.46-6.1 2.1v1.1h12.2V17c0-.64-3.13-2.1-6.1-2.1" />
                        </svg>
                        <span class="ms-3 text-white font-bold">Patients</span>
                    </a>
                </li>
            @endcan
            <li>
                <button type="button"
                    class="flex items-center w-full p-2 text-base transition duration-75 rounded-lg group hover:bg-gray-500 dark:text-white dark:hover:bg-gray-700 mb-4"
                    aria-controls="dropdown-example2" data-collapse-toggle="dropdown-example2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1.7em" height="1.7em" viewBox="0 0 24 24"
                        class="mt-2">
                        <path fill="white"
                            d="M6.5 11L12 2l5.5 9zm11 11q-1.875 0-3.187-1.312T13 17.5t1.313-3.187T17.5 13t3.188 1.313T22 17.5t-1.312 3.188T17.5 22M3 21.5v-8h8v8zM17.5 20q1.05 0 1.775-.725T20 17.5t-.725-1.775T17.5 15t-1.775.725T15 17.5t.725 1.775T17.5 20M5 19.5h4v-4H5zM10.05 9h3.9L12 5.85zm7.45 8.5" />
                    </svg>
                    <span
                        class="flex-1 ms-3 text-left rtl:text-right whitespace-nowrap text-white font-bold mt-2">Categories</span>
                    <svg class="w-3 h-3 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 10 6">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 4 4 4-4" />
                    </svg>
                </button>
                <ul id="dropdown-example2" class="hidden py-2 space-y-2">
                    @can('view slide')
                        <li>
                            <a href="{{ route('slides.index') }}"
                                class="flex items-center w-full p-2 text-white font-bold transition duration-75 rounded-lg pl-11 group hover:bg-gray-500 dark:text-white dark:hover:bg-gray-700">Slides</a>
                        </li>
                    @endcan
                    @can('view topic')
                        <li>
                            <a href="{{ route('topics.index') }}"
                                class="flex items-center w-full p-2 text-white font-bold transition duration-75 rounded-lg pl-11 group hover:bg-gray-500 dark:text-white dark:hover:bg-gray-700">Topics</a>
                        </li>
                    @endcan
                    @can('view news')
                        <li>
                            <a href="{{ route('news.index') }}"
                                class="flex items-center w-full p-2 text-white font-bold transition duration-75 rounded-lg pl-11 group hover:bg-gray-500 dark:text-white dark:hover:bg-gray-700">News</a>
                        </li>
                    @endcan
                </ul>
            </li>
            @can('view suggestion')
                <li>
                    <a href="{{ route('suggestion.adminIndex') }}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-500 dark:hover:bg-gray-700 group mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.7em" height="1.7em" viewBox="0 0 32 32">
                            <path fill="white" d="M10 18h8v2h-8zm0-5h12v2H10zm0 10h5v2h-5z" />
                            <path fill="white"
                                d="M25 5h-3V4a2 2 0 0 0-2-2h-8a2 2 0 0 0-2 2v1H7a2 2 0 0 0-2 2v21a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2M12 4h8v4h-8Zm13 24H7V7h3v3h12V7h3Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap text-white font-bold">Suggestion</span>
                    </a>
                </li>
            @endcan
            @can('view appointment', 'web')
                <li>
                    <a href="{{ route('appointment.adminIndex') }}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-500 dark:hover:bg-gray-700 group mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.7em" height="1.7em" viewBox="0 0 48 48">
                            <g fill="none" stroke="white" stroke-width="4">
                                <circle cx="24" cy="11" r="7" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 41c0-8.837 8.059-16 18-16" />
                                <circle cx="34" cy="34" r="9" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M33 31v4h4" />
                            </g>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap text-white font-bold">Appointment</span>
                    </a>
                </li>
            @endcan
            @can('direct message', 'web')
                <li>
                    <a href="{{ route(config('chatify.routes.prefix')) }}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-500 dark:hover:bg-gray-700 group mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.7em" height="1.7em" viewBox="0 0 24 24">
                            <path fill="white"
                                d="M4 4h16v12H5.17L4 17.17zm0-2c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm2 10h12v2H6zm0-3h12v2H6zm0-3h12v2H6z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap text-white font-bold">Direct message</span>
                    </a>
                </li>
            @endcan
        </ul>
    </div>

</aside>
