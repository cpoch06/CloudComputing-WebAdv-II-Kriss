<x-app-layout>
    <div class="container mx-auto px-4 pb-4">
        <div class="flex w-full items-center rounded-full my-5">
            <div class="flex-1 border-b border-gray-600"></div>
            <span class="text-black text-4xl font-extrabold leading-8 px-8 py-3 ">News</span>
            <div class="flex-1 border-b border-gray-600"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Section for the first two news items in the first row -->
            @if ($news->isNotEmpty())
                @foreach ($news->take(2) as $new)
                    <a href="{{ route('new.detail', $new->id) }}"
                        class="hover:transform hover:scale-105 hover:transition duration-200 ease-in-out">
                        <div class="w-full relative" style="height: 24em;">
                            <div
                                class="absolute left-0 bottom-0 w-full h-full z-10 bg-gradient-to-b from-transparent to-black rounded-lg">
                            </div>
                            <img src="{{ asset('storage/news/' . $new->image) }}"
                                class="absolute left-0 top-0 w-full h-full z-0 object-cover rounded-lg" />
                            <div class="p-4 absolute bottom-0 left-0 z-20">
                                <h2 class="text-xl font-semibold text-gray-100 leading-tight">
                                    {{ $new->title }}
                                </h2>
                                <div class="flex mt-3">
                                    <div>
                                        <p class="text-gray-200 text-sm">{{ $new->author }}</p>
                                        <p class="font-semibold text-gray-400 text-xs">
                                            {{ $new->created_at->format('d.M.Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif

            <!-- Section for the rest of the news items -->
            @foreach ($news->skip(2) as $index => $new)
                @if ($index % 3 === 0)
                    <!-- Make every third news item span across 2 columns -->
                    <a href="{{ route('new.detail', $new->id) }}"
                        class="col-span-1 sm:col-span-2 lg:col-span-2 hover:transform hover:scale-105 hover:transition duration-300 ease-in-out">
                    @else
                        <!-- Other news items -->
                        <a href="{{ route('new.detail', $new->id) }}"
                            class="hover:transform hover:scale-105 hover:transition duration-300 ease-in-out">
                @endif
                <div class="w-full relative" style="height: 16em;">
                    <div
                        class="absolute left-0 bottom-0 w-full h-full z-10 bg-gradient-to-b from-transparent to-black rounded-lg">
                    </div>
                    <img src="{{ asset('storage/news/' . $new->image) }}"
                        class="absolute left-0 top-0 w-full h-full z-0 object-cover rounded-lg" />
                    <div class="p-4 absolute bottom-0 left-0 z-20">
                        <h2 class="text-xl font-semibold text-gray-100 leading-tight">
                            {{ $new->title }}
                        </h2>
                        <div class="flex mt-3">
                            <div>
                                <p class="text-gray-200 text-sm">{{ $new->author }}</p>
                                <p class="font-semibold text-gray-400 text-xs">
                                    {{ $new->created_at->format('d.M.Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                </a>
            @endforeach
        </div>
    </div>
</x-app-layout>
