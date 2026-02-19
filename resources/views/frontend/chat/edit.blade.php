<x-app-layout>
    <div class="container w-7/12 shadow-md p-5 mt-3 bg-white">
        <form action="{{ route('community.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <h1 class=" text-center font-extrabold text-3xl mb-3">Update Post</h1>
            <hr>
            <div class="gap-4 mb-4 mt-4">
                <input type="hidden" name="user_id">
                <div class="sm:col-span-2"><label for="description"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Description</label>
                    <textarea id="description" rows="5" name="description"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        placeholder="Write a description...">{{ $post->description }}</textarea>
                </div>
                <div class="w-full">
                    <label for="image"
                        class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Image</label>
                    <div class="flex mt-3 justify-center items-center">
                        <div class="py-4 bg-white px-2">
                            <div class="max-w-md mx-auto rounded-lg overflow-hidden md:max-w-xl">
                                <div class="md:flex">
                                    <div class="w-full p-3">
                                        <div
                                            class="relative h-48 rounded-lg border-dashed border-2 border-blue-700 bg-gray-100 flex justify-center items-center">
                                            <link rel="stylesheet"
                                                href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                                            <div class="absolute">
                                                <div class="flex flex-col items-center">
                                                    <i class="fa fa-folder-open fa-4x text-blue-700"></i>
                                                    <span class="block text-gray-400 font-normal">Attach you files
                                                        here</span>
                                                </div>
                                            </div>
                                            <input type="file" class="h-full w-full opacity-0" name="image" id="image" onchange="loadFile(event)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <img src="{{ asset('storage/posts/' . $post->image) }}" alt="" class=" w-96 h-52" id="output">
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <button type="submit"
                    class="text-white bg-slate-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 w-full">Update
                    Post</button>
            </div>
        </form>
    </div>
    <script>
        var loadFile = function(event) {
          var reader = new FileReader();
          reader.onload = function(){
            var output = document.getElementById('output');
            output.src = reader.result;
          };
          reader.readAsDataURL(event.target.files[0]);
        };
      </script>
</x-app-layout>
