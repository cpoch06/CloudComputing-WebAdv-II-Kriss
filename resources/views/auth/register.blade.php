<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <div class="grid md:h-screen md:grid-cols-2">
        <!-- Component -->
        <div class="hidden md:flex flex-col items-center justify-center bg-[#276ef1]" data-aos="fade-right">
            <!-- Wrapper -->
            <div class="max-w-lg px-1 py-16 md:px-1 md:py-24 lg:py-32">
                <h1 class="mb-8 text-[#ffffff] md:mb-12 lg:mb-16 text-6xl font-extrabold">Welcome to our community.</h1>
                <p class=" text-white">We aim to help you connect with our doctors and make sure you get your health
                    checkup efficiently!</p>
            </div>
        </div>
        <!-- Component -->
        <div class="flex flex-col items-center justify-center bg-white">
            <!-- Wrapper -->
            <div class="max-w-lg px-5 py-16 text-center md:px-10 md:py-24 lg:py-32">
                <!-- Title -->
                <h2 class="mb-8 text-3xl font-bold md:mb-12 md:text-5xl">Sign up for free!</h2>
                <form method="POST" action="{{ route('register') }}" data-aos="fade-down">
                    @csrf
                    <!-- Container -->
                    <div class="relative">
                        <img alt="" src="{{ asset('static_image/user.svg') }}"
                            class="absolute bottom-0 left-[5%] right-auto top-[26%] inline-block" />
                        <input type="text"
                            class="mb-4 block h-9 w-full border border-black bg-[#f2f2f7] px-3 py-6 pl-14 text-sm text-[#333333]"
                            maxlength="256" name="name" placeholder="Username" />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    <div class="relative">
                        <img alt="" src="{{ asset('static_image/message.svg') }}"
                            class="absolute bottom-0 left-[5%] right-auto top-[26%] inline-block" />
                        <input type="email"
                            class="mb-4 block h-9 w-full border border-black bg-[#f2f2f7] px-3 py-6 pl-14 text-sm text-[#333333]"
                            maxlength="256" name="email" placeholder="Email Address" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    <div class="relative mb-4">
                        <img alt="" src="{{ asset('static_image/lock.svg') }}"
                            class="absolute bottom-0 left-[5%] right-auto top-[26%] inline-block" />
                        <input type="password"
                            class="mb-4 block h-9 w-full border border-black bg-[#f2f2f7] px-3 py-6 pl-14 text-sm text-[#333333]"
                            placeholder="Password (min 8 characters)" name="password" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    <div class="relative mb-4">
                        <img alt="" src="{{ asset('static_image/lock.svg') }}"
                            class="absolute bottom-0 left-[5%] right-auto top-[26%] inline-block" />
                        <input type="password"
                            class="mb-4 block h-9 w-full border border-black bg-[#f2f2f7] px-3 py-6 pl-14 text-sm text-[#333333]"
                            placeholder="Confirm Password" name="password_confirmation" />
                    </div>
                    <!-- Button -->
                    <button type="submit"
                        class=" w-full flex items-center justify-center bg-[#276ef1] px-8 py-4 text-center font-semibold text-white transition [box-shadow:rgb(171,_196,_245)_-8px_8px] hover:[box-shadow:rgb(171,_196,_245)_0px_0px]">
                        <p class="mr-6 font-bold">Sign up</p>
                        <svg class="h-4 w-4 flex-none" fill="currentColor" viewBox="0 0 20 21"
                            xmlns="http://www.w3.org/2000/svg">
                            <title>Arrow Right</title>
                            <polygon
                                points="16.172 9 10.101 2.929 11.515 1.515 20 10 19.293 10.707 11.515 18.485 10.101 17.071 16.172 11 0 11 0 9">
                            </polygon>
                        </svg>
                    </button>
                    <a href="{{ route('auth.google') }}"
                        class=" w-full flex items-center justify-center bg-slate-50 px-8 py-4 text-center font-semibold text-black rounded-xl border border-gray-300 transition mt-6 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                        <svg class="h-6 w-6 mr-2" xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="-0.5 0 48 48" version="1.1">

                            <g id="Icons" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <g id="Color-" transform="translate(-401.000000, -860.000000)">
                                    <g id="Google" transform="translate(401.000000, 860.000000)">
                                        <path
                                            d="M9.82727273,24 C9.82727273,22.4757333 10.0804318,21.0144 10.5322727,19.6437333 L2.62345455,13.6042667 C1.08206818,16.7338667 0.213636364,20.2602667 0.213636364,24 C0.213636364,27.7365333 1.081,31.2608 2.62025,34.3882667 L10.5247955,28.3370667 C10.0772273,26.9728 9.82727273,25.5168 9.82727273,24"
                                            id="Fill-1" fill="#FBBC05"> </path>
                                        <path
                                            d="M23.7136364,10.1333333 C27.025,10.1333333 30.0159091,11.3066667 32.3659091,13.2266667 L39.2022727,6.4 C35.0363636,2.77333333 29.6954545,0.533333333 23.7136364,0.533333333 C14.4268636,0.533333333 6.44540909,5.84426667 2.62345455,13.6042667 L10.5322727,19.6437333 C12.3545909,14.112 17.5491591,10.1333333 23.7136364,10.1333333"
                                            id="Fill-2" fill="#EB4335"> </path>
                                        <path
                                            d="M23.7136364,37.8666667 C17.5491591,37.8666667 12.3545909,33.888 10.5322727,28.3562667 L2.62345455,34.3946667 C6.44540909,42.1557333 14.4268636,47.4666667 23.7136364,47.4666667 C29.4455,47.4666667 34.9177955,45.4314667 39.0249545,41.6181333 L31.5177727,35.8144 C29.3995682,37.1488 26.7323182,37.8666667 23.7136364,37.8666667"
                                            id="Fill-3" fill="#34A853"> </path>
                                        <path
                                            d="M46.1454545,24 C46.1454545,22.6133333 45.9318182,21.12 45.6113636,19.7333333 L23.7136364,19.7333333 L23.7136364,28.8 L36.3181818,28.8 C35.6879545,31.8912 33.9724545,34.2677333 31.5177727,35.8144 L39.0249545,41.6181333 C43.3393409,37.6138667 46.1454545,31.6490667 46.1454545,24"
                                            id="Fill-4" fill="#4285F4"> </path>
                                    </g>
                                </g>
                            </g>
                        </svg>
                        <span>Continue with Google</span>
                    </a>
                    <p class="text-sm text-[#636262] mt-4">Already have an account? <a href="{{ route('login') }}"
                            class="text-sm font-bold text-black">Sign in</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
