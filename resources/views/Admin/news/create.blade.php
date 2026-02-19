<x-adminApp-layout>

    <head>
        <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
            integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
        </script>
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
        <style>
            .note-editor {
                border: 1px solid #dcdcdc;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .note-toolbar {
                background-color: #f7f7f7;
                border-bottom: 1px solid #e0e0e0;
                border-top-left-radius: 8px;
                border-top-right-radius: 8px;
            }

            .note-toolbar .btn {
                border-radius: 4px;
                margin: 2px;
                background-color: #ffffff;
                border: 1px solid #ddd;
            }

            .note-editable {
                padding: 15px;
                background-color: #ffffff;
                border-bottom-left-radius: 8px;
                border-bottom-right-radius: 8px;
                min-height: 300px;
            }

            .note-editable:focus {
                outline: none;
                border-color: #007bff;
            }

            .note-resize {
                display: none;
            }
        </style>
    </head>
    <div class="container p-3">
        <section>
            <div class="bg-white relative items-center w-full px-5 py-12 mx-auto md:px-12 lg:px-20 max-w-7xl h-full">
                <div class=" w-11/12 m-auto sm:px-4">
                    <div class="flex flex-col">
                        <div>
                            <h2 class="text-4xl text-black font-bold text-center">Create News</h2>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mt-4 space-y-6">
                            <label for="role_name" class="block mb-3 text-sm font-medium text-gray-600">Image</label>
                            <div class="flex items-center justify-between w-full">
                                <label for="dropzone-file"
                                    class="flex flex-col items-center justify-center w-64 h-36 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span
                                                class="font-semibold">Click to upload</span> or drag and drop</p>
                                    </div>
                                    <input id="dropzone-file" type="file" class="hidden" name="image"
                                        onchange="loadFile(event)" />
                                </label>
                                <img src="" alt="No image" id="output" width="200" height="200">
                            </div>
                            <div class="col-span-full">
                                <label for="role_name"
                                    class="block mb-3 text-sm font-medium text-gray-600">Title</label>
                                <input id="role_name" type="text" name="title" placeholder="Enter the title"
                                    class="block w-full px-6 py-3 text-black bg-white border border-gray-200 rounded-full appearance-none placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                            </div>
                            <div class="col-span-full">
                                <input type="hidden" name="author"
                                    class="block w-full px-6 py-3 text-black bg-white border border-gray-200 rounded-full appearance-none placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                            </div>
                            <div class="w-full">
                                <label for="topic_id"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Topic
                                    ID</label>
                                <select name="topic_id" id="underline_select"
                                    class="block py-2.5 px-0 w-full text-sm text-gray-500 bg-transparent border-0 border-b-2 border-gray-200 appearance-none dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-gray-200 peer">
                                    <option value="">Select topic</option>
                                    @foreach ($topics as $topic)
                                        <option value="{{ $topic->id }}">{{ $topic->title }}</option>
                                    @endforeach
                                </select>
                                <hr>
                            </div>
                            <div class="col-span-full">
                                <label for="summernote"
                                    class="block mb-3 text-sm font-medium text-gray-600">Description</label>
                                <textarea name="description"
                                    class="block w-full px-4 py-3 text-sm text-gray-900 placeholder-gray-400 border border-gray-300 rounded-lg
                                    focus:ring-blue-500 focus:border-blue-500 focus:outline-none"
                                    id="summernote" cols="30" rows="10"></textarea>
                            </div>
                            <div class="col-span-full">
                                <button type="submit"
                                    class="items-center justify-center w-full px-6 py-2.5 text-center text-white duration-20 bg-slate-900 border-2 border-black rounded-full inline-flex hover:bg-slate-800 hover:border-black focus:outline-none focus-visible:outline-black text-sm focus-visible:ring-black">Add
                                    news</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
    <script>
        var loadFile = function(event) {
            var output = document.getElementById('output');
            output.src = URL.createObjectURL(event.target.files[0]);
            output.onload = function() {
                URL.revokeObjectURL(output.src) // free memory
            }
        };
    </script>
    <script>
        $('#summernote').summernote({
            placeholder: 'Description',
            tabsize: 2,
            height: 500,
            toolbar: [
                ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
                ['font', ['fontname', 'fontsize', 'strikethrough', 'superscript', 'subscript']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    </script>
</x-adminApp-layout>
