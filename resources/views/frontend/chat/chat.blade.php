<x-app-layout>
    @include('sweetalert::alert')
    <!-- component -->
    <div class="h-screen overflow-y-scroll bg-white">
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 md:grid-cols-2 lg:gap-8">
            <div class="post p-5 lg:p-1 rounded-md w-full">
                <div class="lg:top-7 lg:left-14 lg:w-11/12 md:w-11/12 mb-10 w-full">
                    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full mb-4">
                        <!-- Banner Profile -->
                        <div class="relative">
                            <img src="{{ asset('storage/users-avatar/' . auth()->user()->avatar) }}" alt="Profile Picture"
                                class="absolute bottom-0 left-2/4 transform -translate-x-1/2 translate-y-1/2 w-24 h-24 rounded-full border-4 border-white">
                        </div>
                        <!-- User Info with Verified Button -->
                        <div class="flex items-center mt-16 justify-center">
                            <h2 class="text-xl font-semibold font-sans text-gray-500">{{ auth()->user()->name }}</h2>
                        </div>

                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full">
                        <form action="{{ route('community.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Post Content Section -->
                            <input type="hidden" name="user_id">
                            <div class="mb-6">
                                <label for="postContent" class="block text-gray-700 text-sm font-bold mb-2">Post
                                    Content:</label>
                                <textarea id="postContent" name="description" rows="4"
                                    class="w-full border-2 rounded-md px-4 py-2 leading-5 transition duration-150 ease-in-out sm:text-sm sm:leading-5 resize-none focus:outline-none focus:border-blue-500"
                                    placeholder="What's on your mind?"></textarea>
                            </div>
                            <!-- File Attachment Section -->
                            <div class="mb-6">
                                <label for="fileAttachment" class="block text-gray-700 text-sm font-bold mb-2">Attach
                                    File:</label>
                                <div
                                    class="relative border-2 rounded-md px-4 py-3 bg-white flex items-center justify-between hover:border-blue-500 transition duration-150 ease-in-out">
                                    <input type="file" id="fileAttachment" name="image"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                        onchange="loadFile(event)">
                                    <div class="flex items-center">
                                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        <span class="ml-2 text-sm text-gray-600">Choose a file</span>
                                    </div>
                                </div>
                                <img src="" alt="no file" id="output" height="100" width="100">
                            </div>
                            <!-- Submit Button and Character Limit Section -->
                            <div class="flex items-center justify-between">
                                <button type="submit"
                                    class="flex justify-center items-center bg-blue-500 hover:bg-blue-600 focus:outline-none focus:shadow-outline-blue text-white py-2 px-4 rounded-md transition duration-300 gap-2">
                                    Post <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19"
                                        viewBox="0 0 24 24" id="send" fill="#fff">
                                        <path fill="none" d="M0 0h24v24H0V0z"></path>
                                        <path
                                            d="M3.4 20.4l17.45-7.48c.81-.35.81-1.49 0-1.84L3.4 3.6c-.66-.29-1.39.2-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 p-4 bg-white mt-3" id="posted">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <!-- First Column -->
                    @foreach ($posts as $post)
                        <div class="bg-white p-8 rounded-lg shadow-md max-w-md">
                            <!-- User Info with Three-Dot Menu -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-2">
                                    <img src="{{ asset('storage/users-avatar/' . $post->user->avatar) }}"
                                        alt="User Avatar" class="w-8 h-8 rounded-full">
                                    <div>
                                        <p class="text-gray-800 font-semibold">{{ $post->user->name }}</p>
                                        <div class="flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                                viewBox="0 0 24 24">
                                                <path fill="#4a4a4a"
                                                    d="M12 2A10 10 0 0 0 2 12a10 10 0 0 0 10 10a10 10 0 0 0 10-10A10 10 0 0 0 12 2m4.2 14.2L11 13V7h1.5v5.2l4.5 2.7z" />
                                            </svg>
                                            <p class="text-gray-500 text-sm ml-1">Posted
                                                {{ $post->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <ul class="py-1 text-sm flex">
                                    @if ($post->user_id !== auth()->user()->id)
                                    @else
                                        <a href="{{ route('community.edit', $post->id) }}"
                                            class="w-full items-center py-2 mx-3 hover:bg-gray-100 dark:hover:bg-gray-600 dark:hover:text-white text-gray-700 dark:text-gray-200">
                                            <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg"
                                                viewbox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path
                                                    d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('community.destroy', $post->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex w-full items-center py-2 hover:bg-gray-100 dark:hover:bg-gray-600 text-red-500 dark:hover:text-red-400">
                                                <svg class="w-4 h-4 mr-2" viewbox="0 0 14 15" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"
                                                        d="M6.09922 0.300781C5.93212 0.30087 5.76835 0.347476 5.62625 0.435378C5.48414 0.523281 5.36931 0.649009 5.29462 0.798481L4.64302 2.10078H1.59922C1.36052 2.10078 1.13161 2.1956 0.962823 2.36439C0.79404 2.53317 0.699219 2.76209 0.699219 3.00078C0.699219 3.23948 0.79404 3.46839 0.962823 3.63718C1.13161 3.80596 1.36052 3.90078 1.59922 3.90078V12.9008C1.59922 13.3782 1.78886 13.836 2.12643 14.1736C2.46399 14.5111 2.92183 14.7008 3.39922 14.7008H10.5992C11.0766 14.7008 11.5344 14.5111 11.872 14.1736C12.2096 13.836 12.3992 13.3782 12.3992 12.9008V3.90078C12.6379 3.90078 12.8668 3.80596 13.0356 3.63718C13.2044 3.46839 13.2992 3.23948 13.2992 3.00078C13.2992 2.76209 13.2044 2.53317 13.0356 2.36439C12.8668 2.1956 12.6379 2.10078 12.3992 2.10078H9.35542L8.70382 0.798481C8.62913 0.649009 8.5143 0.523281 8.37219 0.435378C8.23009 0.347476 8.06631 0.30087 7.89922 0.300781H6.09922ZM4.29922 5.70078C4.29922 5.46209 4.39404 5.23317 4.56282 5.06439C4.73161 4.8956 4.96052 4.80078 5.19922 4.80078C5.43791 4.80078 5.66683 4.8956 5.83561 5.06439C6.0044 5.23317 6.09922 5.46209 6.09922 5.70078V11.1008C6.09922 11.3395 6.0044 11.5684 5.83561 11.7372C5.66683 11.906 5.43791 12.0008 5.19922 12.0008C4.96052 12.0008 4.73161 11.906 4.56282 11.7372C4.39404 11.5684 4.29922 11.3395 4.29922 11.1008V5.70078ZM8.79922 4.80078C8.56052 4.80078 8.33161 4.8956 8.16282 5.06439C7.99404 5.23317 7.89922 5.46209 7.89922 5.70078V11.1008C7.89922 11.3395 7.99404 11.5684 8.16282 11.7372C8.33161 11.906 8.56052 12.0008 8.79922 12.0008C9.03791 12.0008 9.26683 11.906 9.43561 11.7372C9.6044 11.5684 9.69922 11.3395 9.69922 11.1008V5.70078C9.69922 5.46209 9.6044 5.23317 9.43561 5.06439C9.26683 4.8956 9.03791 4.80078 8.79922 4.80078Z" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </ul>
                            </div>
                            <!-- Message -->
                            <div class="mb-4">
                                <p class="text-gray-800">{{ $post->description }}
                                </p>
                            </div>
                            <!-- Image -->
                            @if ($post->image === null)
                            @else
                                <div class="mb-4">
                                    <img src="{{ asset('storage/posts/' . $post->image) }}" alt="Post Image"
                                        class="w-full h-48 object-cover rounded-md">
                                </div>
                            @endif
                            <!-- Like and Comment Section -->
                            <div class="flex items-center justify-between text-gray-500">
                                <a href="{{ route('comment.edit', $post->id) }}"
                                    class="flex justify-center items-center gap-2 px-2 hover:bg-gray-50 rounded-full p-1">
                                    <svg width="22px" height="22px" viewBox="0 0 24 24"
                                        class="w-5 h-5 fill-current" xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22ZM8 13.25C7.58579 13.25 7.25 13.5858 7.25 14C7.25 14.4142 7.58579 14.75 8 14.75H13.5C13.9142 14.75 14.25 14.4142 14.25 14C14.25 13.5858 13.9142 13.25 13.5 13.25H8ZM7.25 10.5C7.25 10.0858 7.58579 9.75 8 9.75H16C16.4142 9.75 16.75 10.0858 16.75 10.5C16.75 10.9142 16.4142 11.25 16 11.25H8C7.58579 11.25 7.25 10.9142 7.25 10.5Z">
                                            </path>
                                        </g>
                                    </svg>
                                    <span>{{ $post->comments->count() }} Comments</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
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
</x-app-layout>
