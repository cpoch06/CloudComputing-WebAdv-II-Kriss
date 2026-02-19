<x-app-layout>
    @include('sweetalert::alert')
    <div style="background:linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url({{ asset('static_image/blog.jpg') }}) no-repeat center;background-size:cover"
        class=" py-44 px-1 md:px-8 text-center relative text-white font-bold text-2xl md:text-3xl">
        <h1 class="pb-4 text-4xl font-extrabold">Search for topics</h1>
        <form action="{{ route('topic.index') }}" method="GET">
            @csrf
            <div class="relative w-full max-w-xl mx-auto rounded-full">
                <input placeholder="Search..."
                    class="rounded-full w-full h-16 bg-transparent py-2 pl-8 pr-32 outline-none border-2 border-gray-100 shadow-md hover:outline-none focus:ring-teal-200 focus:border-teal-200"
                    type="text" name="search" id="query" value="{{ request('search') }}">
                <button type="submit"
                    class="absolute inline-flex items-center h-10 px-4 py-2 text-sm text-white transition duration-150 ease-in-out rounded-full outline-none right-3 top-3 bg-main sm:px-6 sm:text-base sm:font-medium hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                    <svg class="-ml-0.5 sm:-ml-1 mr-2 w-4 h-4 sm:h-5 sm:w-5" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </button>
            </div>
        </form>
    </div>
    <section class="px-20 py-4">
        <div class="flex w-full items-center rounded-full">
            <div class="flex-1 border-b border-gray-600"></div>
            <span class="text-black text-4xl font-extrabold leading-8 px-8 py-3">Topics</span>
            <div class="flex-1 border-b border-gray-600"></div>
        </div>

        <div class="grid justify-center md:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-4 my-10">
            @foreach ($topics as $topic)
                <div class="bg-white rounded-lg border shadow-md" data-aos="zoom-in-up">
                    <a href="{{ route('new.index', $topic->id) }}" class="hover:transform">
                        <img class="h-56 lg:h-60 w-full object-cover"
                            src="{{ asset('storage/topics/' . $topic->image) }}" alt="" />
                    </a>
                    <div class="p-3">
                        <span
                            class="mt-6 text-sm font-semibold tracking-widest text-gray-500 uppercase">{{ $topic->created_at->format('d.M.Y') }}</span>
                        <h3 class="font-semibold text-xl leading-6 text-gray-700 my-2">{{ $topic->title }}</h3>
                        <p class="paragraph-normal text-gray-600">{{ $topic->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $topics->appends(['search' => request('search')])->links() }}
        </div>
    </section>
</x-app-layout>
