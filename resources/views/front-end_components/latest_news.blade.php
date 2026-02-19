<section class="py-6 bg-gray-50 sm:py-16 lg:py-24">
    <div class="px-4 mx-auto sm:px-6 lg:px-8 max-w-7xl">
        <div class="items-end justify-between">
            <div class="w-full grid gap-8">
                <div class="flex w-full items-center rounded-full">
                    <div class="flex-1 border-b border-gray-600"></div>
                    <span class="text-black text-4xl font-extrabold leading-8 px-8 py-3 ">Latest news</span>
                    <div class="flex-1 border-b border-gray-600"></div>
                </div>
            </div>
            <div
                class="grid max-w-md grid-cols-1 gap-6 mx-auto mt-8 sm:grid-cols-2 lg:grid-cols-3 lg:mt-16 lg:max-w-full">
                @foreach ($news as $new)
                    <div class="overflow-hidden bg-white rounded shadow" data-aos="zoom-in-up"
                        data-aos-easing="ease-in-sine">
                        <div class="p-3">
                            <div class="relative">
                                <a href="{{ route('new.detail', $new->id) }}" title=""
                                    class="block aspect-w-4 aspect-h-3 hover:transform hover:scale-105 hover:transition duration-300 ease-in-out">
                                    <img class="object-cover w-full h-72"
                                        src="{{ asset('storage/news/' . $new->image) }}" alt="" />
                                </a>

                                <div class="absolute top-4 left-4">
                                    <span
                                        class="px-4 py-2 text-xs font-semibold tracking-widest text-gray-900 uppercase bg-white rounded-full">
                                        {{ $new->topic->title }}</span>
                                </div>
                            </div>
                            <span
                                class="block mt-6 text-sm font-semibold tracking-widest text-gray-500 uppercase">{{ $new->created_at->format('M d, Y') }}
                            </span>
                            <p class="mt-3 text-2xl font-semibold">
                                <a href="{{ route('new.detail', $new->id) }}" title=""
                                    class="text-black hover:underline">{{ $new->title }}</a>
                            </p>
                            <a href="{{ route('new.detail', $new->id) }}" title=""
                                class="inline-flex items-center justify-center pb-0.5 mt-4 text-base font-semibold text-blue-600 transition-all duration-200 border-b-2 border-transparent hover:border-blue-600 focus:border-blue-600">
                                Continue Reading
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
