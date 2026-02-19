<section class="min-h-auto w-screen px-10 sm:px-6 lg:px-20 bg-main">
    <div class="flex items-center justify-center my-10">
        <div class="flex-1 border-b border-white"></div>
        <span class="text-white text-2xl sm:text-4xl font-extrabold leading-8 px-4 sm:px-8 py-3">Topics</span>
        <div class="flex-1 border-b border-white"></div>
    </div>

    <div class="flex justify-center">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4 my-10 pb-20">
            <!-- Card 1 -->
            @foreach ($wtopics as $topic)
                <div class="bg-white rounded-lg border shadow-md max-w-xs md:max-w-none overflow-hidden"
                    data-aos="zoom-out">
                    <a href="{{ route('new.index', $topic->id) }}" class="hover:transform">
                        <img class="h-40 sm:h-56 lg:h-60 w-full object-cover"
                            src="{{ asset('storage/topics/' . $topic->image) }}" alt="" />
                    </a>
                    <div class="p-3">
                        <span
                            class="mt-6 text-sm font-semibold tracking-widest text-gray-500 uppercase">{{ $topic->created_at->format('d.M.Y') }}</span>
                        <h3 class="font-semibold text-lg sm:text-xl leading-6 text-gray-700 my-2">
                            {{ $topic->title }}
                        </h3>
                        <p class="text-sm sm:text-base text-gray-600">
                            {{ $topic->description }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</section>
