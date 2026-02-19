<x-app-layout>
    <div class="container">
        <div class="row justify-center items-center mt-20 gap-52">
            <div class="col-lg-6 col-md-6 col-sm-12 w-96 shadow py-3">
                <a href="{{route('community.chat')}}">
                    <div class="flex flex-col gap-5 group cursor-pointer w-auto">
                        <div
                            class="bg-gradient-to-r w-auto sm:w-52 aspect-square items-center justify-center flex from-gray-100 to-gray-300">
                            <svg xmlns="http://www.w3.org/2000/svg"viewBox="0 0 28 28"
                                class="group-hover:ease-in-out transition duration-700 group-hover:duration-1000 cursor-pointer object-center object-cover group-hover:scale-110 sm:group-hover:scale-150 w-16 sm:w-28 aspect-square rotate-0 group-hover:-rotate-[360deg] group-hover:stroke-blue-600 fill-blue-600 group-hover:-translate-y-12 group-hover:-skew-y-12 group-hover:skew-x-12">
                                <path fill="#2e7eff"
                                    d="M8.5 8.5a3.75 3.75 0 1 0 0-7.5a3.75 3.75 0 0 0 0 7.5M2 11.982C2 10.887 2.887 10 3.982 10h5.6a4.75 4.75 0 0 0 2.294 6H9.483a2.98 2.98 0 0 0-2.758 1.847c-2.005-.371-3.207-1.372-3.894-2.49C2 14.01 2 12.618 2 12.378zm15.75-.232c0 .752-.221 1.452-.602 2.04a7.5 7.5 0 0 0-2.102 1.562a3.75 3.75 0 1 1 2.704-3.602M9.482 17h4.383A7.5 7.5 0 0 0 13 20.5c0 1.684.555 3.238 1.492 4.49q-.24.01-.492.01c-3.106 0-4.8-1.228-5.67-2.642c-.83-1.349-.83-2.74-.83-2.981v-.395C7.5 17.887 8.387 17 9.482 17M26 12.377c0 .21 0 1.305-.559 2.48A7.47 7.47 0 0 0 20.5 13c-.692 0-1.362.094-1.998.27a4.78 4.78 0 0 0-.085-3.27h5.6c1.096 0 1.983.887 1.983 1.982zM23.25 4.75a3.75 3.75 0 1 1-7.5 0a3.75 3.75 0 0 1 7.5 0M27 20.5a6.5 6.5 0 1 1-13 0a6.5 6.5 0 0 1 13 0m-6-4a.5.5 0 0 0-1 0V20h-3.5a.5.5 0 0 0 0 1H20v3.5a.5.5 0 0 0 1 0V21h3.5a.5.5 0 0 0 0-1H21z" />
                            </svg>
                        </div>

                        <div class="flex flex-row place-items-center place-content-between">
                            <div class="flex flex-col gap-1">
                                <p
                                    class="font-semibold text-lg sm:text-xl relative after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:absolute after:origin-bottom-left after:transform after:ease-in-out after:duration-500 cursor-pointer w-full after:w-full group-hover:after:scale-x-100 group-hover:after:origin-bottom-left after:bg-blue-600 dark:after:bg-blue-500 text-gray-600 dark:text-blue-500">
                                    Social Community
                                </p>
                                <p class="text-sm text-gray-500">Join with us to make the connection with other people
                                </p>
                            </div>
                            <div class="-rotate-45 cursor-pointer">
                                <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round"
                                    stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                    class="text-gray-600 font-semibold text-lg sm:text-xl transition-all duration-300 group-hover:transition-all group-hover:duration-300 group-hover:text-gray-200 fill-blue-600 group-hover:bg-blue-600 group-hover:fill-white group-hover:rotate-45 p-px rounded-full w-10 group-hover:rounded-full group-hover:animate-pulse">
                                    <path
                                        d="m12.012 1.995c-5.518 0-9.998 4.48-9.998 9.998s4.48 9.998 9.998 9.998 9.997-4.48 9.997-9.998-4.479-9.998-9.997-9.998zm0 1.5c4.69 0 8.497 3.808 8.497 8.498s-3.807 8.498-8.497 8.498-8.498-3.808-8.498-8.498 3.808-8.498 8.498-8.498zm1.528 4.715s1.502 1.505 3.255 3.259c.146.147.219.339.219.531s-.073.383-.219.53c-1.753 1.754-3.254 3.258-3.254 3.258-.145.145-.336.217-.527.217-.191-.001-.383-.074-.53-.221-.293-.293-.295-.766-.004-1.057l1.978-1.977h-6.694c-.414 0-.75-.336-.75-.75s.336-.75.75-.75h6.694l-1.979-1.979c-.289-.289-.286-.762.006-1.054.147-.147.339-.221.531-.222.19 0 .38.071.524.215z"
                                        fill-rule="nonzero"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @role('patient|doctor')
                <div class="col-lg-6 col-md-6 col-sm-12 w-96 shadow py-3">
                    <a href="{{ route(config('chatify.routes.prefix')) }}">
                        <div class="flex flex-col gap-5 group cursor-pointer w-auto">
                            <div
                                class="bg-gradient-to-r w-auto sm:w-52 aspect-square items-center justify-center flex from-gray-100 to-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    class="group-hover:ease-in-out transition duration-700 group-hover:duration-1000 cursor-pointer object-center object-cover group-hover:scale-110 sm:group-hover:scale-150 w-16 sm:w-28 aspect-square rotate-0 group-hover:-rotate-[360deg] group-hover:stroke-blue-600 fill-blue-600 group-hover:-translate-y-12 group-hover:-skew-y-12 group-hover:skew-x-12">
                                    <path fill="#2e7eff"
                                        d="M6 14h8v-2H6zm0-3h12V9H6zm0-3h12v-.1q-.925-.2-1.687-.687T15 6H6zM2 22V4q0-.825.588-1.412T4 2h10.1q-.1.5-.1 1t.1 1H4v13.125L5.15 16H20V7.9q.575-.125 1.075-.337T22 7v9q0 .825-.587 1.413T20 18H6zM4 4v12zm15 2q-1.25 0-2.125-.875T16 3t.875-2.125T19 0t2.125.875T22 3t-.875 2.125T19 6" />
                                </svg>
                            </div>

                            <div class="flex flex-row place-items-center place-content-between">
                                <div class="flex flex-col gap-1">
                                    <p
                                        class="font-semibold text-lg sm:text-xl relative after:scale-x-0 after:h-0.5 after:bottom-0 after:left-0 after:absolute after:origin-bottom-left after:transform after:ease-in-out after:duration-500 cursor-pointer w-full after:w-full group-hover:after:scale-x-100 group-hover:after:origin-bottom-left after:bg-blue-600 dark:after:bg-blue-500 text-gray-600 dark:text-blue-500">
                                        Private Chat
                                    </p>
                                    <p class="text-sm text-gray-500">Connecting with doctor directly</p>
                                </div>
                                <div class="-rotate-45 cursor-pointer">
                                    <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round"
                                        stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                        class="text-gray-600 font-semibold text-lg sm:text-xl transition-all duration-300 group-hover:transition-all group-hover:duration-300 group-hover:text-gray-200 fill-blue-600 group-hover:bg-blue-600 group-hover:fill-white group-hover:rotate-45 p-px rounded-full w-10 group-hover:rounded-full group-hover:animate-pulse">
                                        <path
                                            d="m12.012 1.995c-5.518 0-9.998 4.48-9.998 9.998s4.48 9.998 9.998 9.998 9.997-4.48 9.997-9.998-4.479-9.998-9.997-9.998zm0 1.5c4.69 0 8.497 3.808 8.497 8.498s-3.807 8.498-8.497 8.498-8.498-3.808-8.498-8.498 3.808-8.498 8.498-8.498zm1.528 4.715s1.502 1.505 3.255 3.259c.146.147.219.339.219.531s-.073.383-.219.53c-1.753 1.754-3.254 3.258-3.254 3.258-.145.145-.336.217-.527.217-.191-.001-.383-.074-.53-.221-.293-.293-.295-.766-.004-1.057l1.978-1.977h-6.694c-.414 0-.75-.336-.75-.75s.336-.75.75-.75h6.694l-1.979-1.979c-.289-.289-.286-.762.006-1.054.147-.147.339-.221.531-.222.19 0 .38.071.524.215z"
                                            fill-rule="nonzero"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endrole
        </div>
    </div>
</x-app-layout>
