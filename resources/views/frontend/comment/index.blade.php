<x-app-layout>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @foreach ($posts as $post)
            <div class="bg-white p-6 rounded-lg shadow-md mb-6 w-full">
                <!-- User Info with Three-Dot Menu -->
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-4">
                        <img src="{{ asset('storage/users-avatar/' . $post->user->avatar) }}" alt="User Avatar"
                            class="w-12 h-12 sm:w-16 sm:h-16 rounded-full">
                        <div>
                            <p class="text-gray-800 font-semibold">{{ $post->user->name }}</p>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                    viewBox="0 0 24 24">
                                    <path fill="#4a4a4a"
                                        d="M12 2A10 10 0 0 0 2 12a10 10 0 0 0 10 10a10 10 0 0 0 10-10A10 10 0 0 0 12 2m4.2 14.2L11 13V7h1.5v5.2l4.5 2.7z" />
                                </svg>
                                <p class="text-gray-500 text-sm ml-1">Posted {{ $post->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Message -->
                <div class="mb-4">
                    <p class="text-gray-800">{{ $post->description }}</p>
                </div>
                <!-- Image -->
                <div class="mb-4">
                    @if ($post->image)
                        <img src="{{ asset('storage/posts/' . $post->image) }}" alt="Post Image"
                            class="w-full h-auto object-cover rounded-md">
                    @endif
                </div>
                <hr>
                <div class="flex items-center mt-4">
                    <svg width="22px" height="22px" viewBox="0 0 24 24" class="w-5 h-5 fill-current"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.5997 2.37562 15.1116 3.04346 16.4525C3.22094 16.8088 3.28001 17.2161 3.17712 17.6006L2.58151 19.8267C2.32295 20.793 3.20701 21.677 4.17335 21.4185L6.39939 20.8229C6.78393 20.72 7.19121 20.7791 7.54753 20.9565C8.88837 21.6244 10.4003 22 12 22ZM8 13.25C7.58579 13.25 7.25 13.5858 7.25 14C7.25 14.4142 7.58579 14.75 8 14.75H13.5C13.9142 14.75 14.25 14.4142 14.25 14C14.25 13.5858 13.9142 13.25 13.5 13.25H8ZM7.25 10.5C7.25 10.0858 7.58579 9.75 8 9.75H16C16.4142 9.75 16.75 10.0858 16.75 10.5C16.75 10.9142 16.4142 11.25 16 11.25H8C7.58579 11.25 7.25 10.9142 7.25 10.5Z">
                        </path>
                    </svg>
                    <h1 class="ml-2 font-bold">Comments:</h1>
                </div>
                @foreach ($post->comments as $comment)
                    <div class="relative grid grid-cols-1 gap-4 p-3 mb-8 mt-4 border rounded-lg bg-white shadow-sm">
                        <div class="relative flex gap-2 items-center">
                            <img src="{{ asset('storage/users-avatar/' . $comment->user->avatar) }}"
                                class="rounded-full h-12 w-12" alt="" loading="lazy">
                            <div class="flex flex-col w-full">
                                <div class="flex flex-row justify-between">
                                    <p class="relative text-sm truncate">{{ $comment->user->name }}</p>
                                    @if ($comment->user_id === auth()->user()->id)
                                        <form action="{{ route('comment.destroy', $comment->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-500 text-xl">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="0.9em" height="0.9em"
                                        viewBox="0 0 24 24">
                                        <path fill="#4a4a4a"
                                            d="M12 2A10 10 0 0 0 2 12a10 10 0 0 0 10 10a10 10 0 0 0 10-10A10 10 0 0 0 12 2m4.2 14.2L11 13V7h1.5v5.2l4.5 2.7z" />
                                    </svg>
                                    <p class="text-gray-400 text-xs ml-1">{{ $comment->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <p class="mt-2 text-gray-500">{{ $comment->content }}</p>
                    </div>
                @endforeach
                <!-- Comment form -->
                <hr>
                <div class="flex items-center justify-center shadow mb-4 mt-5 w-full">
                    <form class="w-full bg-white rounded-lg px-4 pt-2" action="{{ route('comment.store', $post->id) }}"
                        method="POST">
                        @csrf
                        <div class="flex flex-wrap -mx-3 mb-6">
                            <h2 class="px-4 pt-3 pb-2 text-gray-800 text-lg">Add a new comment</h2>
                            <div class="w-full px-3 mb-2 mt-2">
                                <textarea
                                    class="bg-gray-100 rounded border border-gray-400 leading-normal resize-none w-full h-20 py-2 px-3 font-medium placeholder-gray-700 focus:outline-none focus:bg-white"
                                    name="content" placeholder='Type Your Comment' required></textarea>
                            </div>
                            <div class="w-full flex items-start px-3">
                                <div class="flex items-start w-1/2 text-gray-700 px-2 mr-auto">
                                    <svg fill="none" class="w-5 h-5 text-gray-600 mr-1" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="-mr-1">
                                    <input type='submit'
                                        class="bg-blue-600 text-white font-medium py-1 px-4 border border-blue-700 rounded-lg tracking-wide mr-1 hover:bg-blue-700"
                                        value='Post Comment'>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
