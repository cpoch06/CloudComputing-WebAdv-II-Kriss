@if (!Auth::user()->hasRole('doctor'))
    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Profile') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div
                    class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg flex flex-col lg:flex-row justify-between">
                    <div class="max-w-xl w-full lg:w-1/2">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <form id="update-settings" action="{{ route('avatar.update') }}" enctype="multipart/form-data"
                        method="POST" class="w-full lg:w-1/2 mt-6 lg:mt-0">
                        @csrf
                        <div class="app-modal-body justify-center items-center flex flex-col lg:flex-row">
                            {{-- Update profile avatar --}}
                            <div class="avatar av-l upload-avatar-preview chatify-d-flex mr-0 lg:mr-20 mb-4 lg:mb-0">
                                <img src="{{ 'storage/users-avatar/' . Auth::user()->avatar }}" alt="image"
                                    width="100" height="100" class="rounded-full m-5" id="output">
                            </div>
                            <p class="upload-avatar-details"></p>

                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file"
                                    class="sm:w-64 flex flex-col items-center justify-center w-44 h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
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
                                    <input id="dropzone-file" type="file" class="hidden" accept="image/*"
                                        name="avatar" onchange="loadFile(event)" />
                                </label>
                            </div>

                        </div>
                        <div class="app-modal-footer flex justify-center items-center ml-0 lg:ml-20 mt-6 lg:mt-0">
                            <button type="submit" id="submit"
                                class="ml-6 mt-4 inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">Save
                                Change</button>
                        </div>
                    </form>
                </div>

                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.getElementById('update-settings').addEventListener('submit', function(event) {
                event.preventDefault();

                var formData = new FormData(this);

                fetch("{{ route('avatar.update') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        console.log('Avatar updated successfully!');
                    })
                    .catch(error => {
                        console.error('There was a problem updating the avatar:', error.message);
                    });
            });
        </script>
        <script>
            var loadFile = function(event) {
                var output = document.getElementById('output');
                output.src = URL.createObjectURL(event.target.files[0]);
                output.onload = function() {
                    URL.revokeObjectURL(output.src) // free memory
                }
            };
        </script>
    </x-app-layout>
@else
    <x-adminApp-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Profile') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div
                    class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg flex flex-col lg:flex-row justify-between">
                    <div class="max-w-xl w-full lg:w-1/2">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                    <form id="update-settings" action="{{ route('avatar.update') }}" enctype="multipart/form-data"
                        method="POST" class="w-full lg:w-1/2 mt-6 lg:mt-0">
                        @csrf
                        <div class="app-modal-body justify-center items-center flex flex-col lg:flex-row">
                            {{-- Update profile avatar --}}
                            <div class="avatar av-l upload-avatar-preview chatify-d-flex mr-0 lg:mr-20 mb-4 lg:mb-0">
                                <img src="{{ 'storage/users-avatar/' . Auth::user()->avatar }}" alt="image"
                                    width="100" height="100" class="rounded-full m-5" id="output">
                            </div>
                            <p class="upload-avatar-details"></p>

                            <div class="flex items-center justify-center w-full">
                                <label for="dropzone-file"
                                    class="sm:w-64 flex flex-col items-center justify-center w-44 h-44 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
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
                                    <input id="dropzone-file" type="file" class="hidden" accept="image/*"
                                        name="avatar" onchange="loadFile(event)" />
                                </label>
                            </div>

                        </div>
                        <div class="app-modal-footer flex justify-center items-center ml-0 lg:ml-20 mt-6 lg:mt-0">
                            <button type="submit" id="submit"
                                class="ml-6 mt-4 inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">Save
                                Change</button>
                        </div>
                    </form>
                </div>

                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
                <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.getElementById('update-settings').addEventListener('submit', function(event) {
                event.preventDefault();

                var formData = new FormData(this);

                fetch("{{ route('avatar.update') }}", {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        console.log('Avatar updated successfully!');
                    })
                    .catch(error => {
                        console.error('There was a problem updating the avatar:', error.message);
                    });
            });
        </script>
        <script>
            var loadFile = function(event) {
                var output = document.getElementById('output');
                output.src = URL.createObjectURL(event.target.files[0]);
                output.onload = function() {
                    URL.revokeObjectURL(output.src) // free memory
                }
            };
        </script>
    </x-adminApp-layout>
@endif
