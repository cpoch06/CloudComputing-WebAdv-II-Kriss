<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12 py-6">
    <article>
        <div class="items-end justify-between">
            <div class="w-full grid gap-8">
                <div class="flex w-full items-center rounded-full">
                    <div class="flex-1 border-b border-gray-600"></div>
                    <span class="text-black text-2xl sm:text-4xl font-extrabold leading-8 px-4 sm:px-8 py-3">Our
                        Doctors</span>
                    <div class="flex-1 border-b border-gray-600"></div>
                </div>
            </div>
            <section class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($doctors as $doctor)
                    <div
                        class="profile-card w-full sm:w-[300px] rounded-md shadow-xl overflow-hidden relative cursor-pointer snap-start shrink-0 bg-white flex flex-col items-center justify-center gap-3 transition-all duration-300 group">
                        <div class="avatar w-full pt-5 flex items-center justify-center flex-col gap-1">
                            <div
                                class="img_container w-full flex items-center justify-center relative z-40 after:absolute after:h-[6px] after:w-full after:bg-[#58b0e0] after:top-4 after:group-hover:size-[1%] after:delay-300 after:group-hover:delay-0 after:group-hover:transition-all after:group-hover:duration-300 after:transition-all after:duration-300 before:absolute before:h-[6px] before:w-full before:bg-[#58b0e0] before:bottom-4 before:group-hover:size-[1%] before:delay-300 before:group-hover:delay-0 before:group-hover:transition-all before:group-hover:duration-300 before:transition-all before:duration-300">
                                <img src="{{ asset('storage/users-avatar/' . $doctor->avatar) }}" alt=""
                                    class="size-24 sm:size-36 z-40 border-4 border-white rounded-full group-hover:border-8 group-hover:transition-all group-hover:duration-300 transition-all duration-300">
                            </div>
                        </div>
                        <div class="headings text-center leading-4">
                            <p class="text-lg sm:text-xl font-serif font-semibold uppercase text-[#434955]">
                                {{ $doctor->name }}</p>
                        </div>
                        <div class="w-full items-center justify-center flex">
                            <ul
                                class="flex flex-col items-start gap-2 justify-center border-b-[1.5px] border-b-stone-700 border-dotted text-xs font-semibold text-[#434955] pb-3">
                                <li class="flex items-center gap-2">
                                    <svg class="fill-stone-700 group-hover:fill-[#58b0e0]" height="15" width="15"
                                        id="mail" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M16,14.81,28.78,6.6A3,3,0,0,0,27,6H5a3,3,0,0,0-1.78.6Z" fill="#231f20">
                                        </path>
                                        <path
                                            d="M16.54,16.84h0l-.17.08-.08,0A1,1,0,0,1,16,17h0a1,1,0,0,1-.25,0l-.08,0-.17-.08h0L2.1,8.26A3,3,0,0,0,2,9V23a3,3,0,0,0,3,3H27a3,3,0,0,0,3-3V9a3,3,0,0,0-.1-.74Z"
                                            fill="#231f20"></path>
                                    </svg>
                                    <p>{{ $doctor->email }}</p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg class="fill-stone-700 group-hover:fill-[#58b0e0]" height="15" width="15"
                                        id="globe" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <g data-name="Layer 2">
                                            <path data-name="globe"
                                                d="M22 12A10 10 0 0 0 12 2a10 10 0 0 0 0 20 10 10 0 0 0 10-10zm-2.07-1H17a12.91 12.91 0 0 0-2.33-6.54A8 8 0 0 1 19.93 11zM9.08 13H15a11.44 11.44 0 0 1-3 6.61A11 11 0 0 1 9.08 13zm0-2A11.4 11.4 0 0 1 12 4.4a11.19 11.19 0 0 1 3 6.6zm.36-6.57A13.18 13.18 0 0 0 7.07 11h-3a8 8 0 0 1 5.37-6.57zM4.07 13h3a12.86 12.86 0 0 0 2.35 6.56A8 8 0 0 1 4.07 13zm10.55 6.55A13.14 13.14 0 0 0 17 13h2.95a8 8 0 0 1-5.33 6.55z">
                                            </path>
                                        </g>
                                    </svg>
                                </li>
                            </ul>
                        </div>
                        <hr
                            class="w-full group-hover:h-5 h-3 bg-[#58b0e0] group-hover:transition-all group-hover:duration-300 transition-all duration-300" />
                    </div>
                @endforeach
            </section>
    </article>
</section>
