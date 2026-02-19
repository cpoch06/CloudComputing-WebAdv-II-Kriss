<x-adminApp-layout>
    <div>
        <div class="flex h-fullitems-center justify-center p-5">
          <div class="grid md:grid-cols-2 grid-cols-1 items-center gap-10 md:px-10">
            <div>
              <h1 class="mb-2 text-3xl font-bold text-black">Welcome doctor <span class="text-green-500">{{auth()->user()->name}}</span></h1>
              <p class="mb-6 text-black">Be patient and provide the good service for the client</p>
            </div>
            <div>
              <img src="{{asset('/storage/users-avatar/'.auth()->user()->avatar)}}" alt="" class="md:size-96 size-72 rounded-full " />
            </div>
          </div>
        </div>
      </div>
      
</x-adminApp-layout>
