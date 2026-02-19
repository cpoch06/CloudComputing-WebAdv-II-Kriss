<x-guest-layout>
    @include('layouts.navigation')
    <main class="grid min-h-screen place-items-center bg-white px-6 py-24 sm:py-32 lg:px-8">
        <div class="text-center">
          <p class=" text-red-400 text-9xl font-extrabold">403</p>
          <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900 sm:text-5xl">Forbidden</h1>
          <p class="mt-6 text-base leading-7 text-gray-600">You are not allowed to enter here</p>
          <div class="mt-10 flex items-center justify-center gap-x-6">
            <a href="/" class="rounded-md bg-red-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Go back home</a>
          </div>
        </div>
      </main>
    @include('layouts.footer')
</x-guest-layout>
