<x-adminApp-layout>
    @section('title', 'News')
    @include('sweetalert::alert')
    <div class="container p-3">
        <!-- Start block -->
        <section class=" dark:bg-gray-900 antialiased">
            <div class="mx-auto w-11/12 mt-6">
                <main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
                    <div class="flex justify-between mx-auto max-w-screen-xl ">
                        <article
                            class="mx-auto w-full max-w-5xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                            <header class="mb-4 lg:mb-6 not-format">
                                <address class="flex items-center mb-6 not-italic justify-center">
                                    <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                                        <div>
                                            <div class="mb-4 md:mb-0 w-full max-w-screen-md mx-auto relative"
                                                style="height: 24em;">
                                                <div class="absolute left-0 bottom-0 w-full h-full z-10"
                                                    style="background-image: linear-gradient(180deg,transparent,rgba(0,0,0,.7));">
                                                </div>
                                                <img src="{{ asset('storage/news/' . $news->image) }}"
                                                    class="absolute left-0 top-0 w-full h-full z-0 object-cover" />
                                                <div class="p-4 absolute bottom-0 left-0 z-20">
                                                    <h2 class="text-4xl font-semibold text-gray-100 leading-tight">
                                                        {{ $news->title }}
                                                    </h2>
                                                    <div class="flex mt-3">
                                                        <div>
                                                            <p class="font-semibold text-gray-200 text-sm">{{$news->author}}</p>
                                                            <p class="font-semibold text-gray-400 text-xs">{{$news->created_at->format('d.M.Y')}}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <p>{!! $news->description !!}</p>
                                        </div>
                                    </div>
                                </address>
                            </header>
                        </article>
                    </div>
                </main>
            </div>
        </section>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/datepicker.min.js"></script>
        <script>
            var loadFile = function(event) {
                var output = document.getElementById('output');
                output.src = URL.createObjectURL(event.target.files[0]);
                output.onload = function() {
                    URL.revokeObjectURL(output.src) // free memory
                }
            };
        </script>
    </div>
</x-adminApp-layout>
