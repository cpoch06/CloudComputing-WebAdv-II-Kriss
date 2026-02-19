<x-app-layout>
    <div class="w-full grid gap-8 mt-4">
        <div class="flex w-full items-center rounded-full">
            <div class="flex-1 border-b border-gray-600"></div>
            <span class="text-slate-700 text-4xl font-extrabold leading-8 px-8 py-3 text-center">Your Appointment
                Records</span>
            <div class="flex-1 border-b border-gray-600"></div>
        </div>
    </div>
    <div class="container p-5 mx-auto">
        <section class="dark:bg-gray-900 antialiased">
            <div class="max-w-screen-2xl px-4 lg:px-12 mx-auto">
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden mb-5">
                    <div class="overflow-x-auto">
                        <h1 class="font-bold text-xl pl-3 pt-3 text-slate-700">Pending appointment:</h1>
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">ID</th>
                                    <th scope="col" class="p-4">Name</th>
                                    <th scope="col" class="p-4">Doctor Name</th>
                                    <th scope="col" class="p-4">Status</th>
                                    <th scope="col" class="p-4">Detail</th>
                                    <th scope="col" class="p-4">Start Time</th>
                                    <th scope="col" class="p-4">End Time</th>
                                    <th scope="col" class="p-4">Created at</th>
                                    <th scope="col" class="p-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($appointments) && $appointments->isNotEmpty())
                                    @foreach ($appointments as $appointment)
                                        @if ($appointment->status == 'pending')
                                            <tr
                                                class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                <td class="p-4">{{ $appointment->id }}</td>
                                                <th scope="row"
                                                    class="pr-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <div class="flex items-center dark:text-black">
                                                        <img src="{{ asset('storage/users-avatar/' . $appointment->user->avatar) }}"
                                                            alt="image" width="50" height="50"
                                                            class="rounded-full mr-2">
                                                        {{ $appointment->user->name }}
                                                    </div>
                                                </th>
                                                <td class="p-4">{{ $appointment->doctor->name }}</td>
                                                <td class="p-4">
                                                    <span
                                                        class="bg-blue-300 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-yellow-900 dark:text-yellow-300">{{ $appointment->status }}</span>
                                                </td>
                                                <td class="p-4">{{ $appointment->description }}</td>
                                                <td class="p-4">{{ $appointment->start_time }}</td>
                                                <td class="p-4">{{ $appointment->end_time }}</td>
                                                <td class="p-4">{{ $appointment->created_at }}</td>
                                                <td
                                                    class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <div class="flex items-center space-x-4">
                                                        <form
                                                            action="{{ route('appointment.cancel', $appointment->id) }}"
                                                            method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            <button type="submit"
                                                                class="p-2 rounded-full bg-red-500 text-white group transition-all duration-200 hover:bg-red-700 flex items-center">
                                                                Cancel
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8"
                                            class="p-4 text-center text-gray-500 dark:text-gray-400 text-lg">
                                            No appointments found.
                                            <img src="{{ asset('static_image/nodata.png') }}" alt=""
                                                class=" w-60 h-60 mx-auto">
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <h1 class="font-bold text-xl pl-3 pt-3 text-slate-700">Appointment Process:</h1>
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead
                                class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                <tr>
                                    <th scope="col" class="p-4">ID</th>
                                    <th scope="col" class="p-4">Name</th>
                                    <th scope="col" class="p-4">Doctor Name</th>
                                    <th scope="col" class="p-4">Status</th>
                                    <th scope="col" class="p-4">Detail</th>
                                    <th scope="col" class="p-4">Start Time</th>
                                    <th scope="col" class="p-4">End Time</th>
                                    <th scope="col" class="p-4">Created at</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (isset($appointments) && $appointments->isNotEmpty())
                                    @foreach ($appointments as $appointment)
                                        @if ($appointment->status == 'processing' || $appointment->status == 'completed' || $appointment->status == 'canceled')
                                            <tr
                                                class="border-b dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                                                <td class="p-4">{{ $appointment->id }}</td>
                                                <th scope="row"
                                                    class="pr-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                                    <div class="flex items-center dark:text-black">
                                                        <img src="{{ asset('storage/users-avatar/' . $appointment->user->avatar) }}"
                                                            alt="image" width="50" height="50"
                                                            class="rounded-full mr-2">
                                                        {{ $appointment->user->name }}
                                                    </div>
                                                </th>
                                                <td class="p-4">{{ $appointment->doctor->name }}</td>
                                                <td class="p-4">
                                                    @if ($appointment->status == 'pending')
                                                        <span
                                                            class="bg-blue-300 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-yellow-900 dark:text-yellow-300">{{ $appointment->status }}</span>
                                                    @elseif ($appointment->status == 'processing')
                                                        <span
                                                            class="bg-yellow-300 text-yellow-700 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">{{ $appointment->status }}</span>
                                                    @elseif ($appointment->status == 'completed')
                                                        <span
                                                            class="bg-green-300 text-green-700 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-gray-900 dark:text-gray-300">{{ $appointment->status }}</span>
                                                    @else
                                                        <span
                                                            class="bg-red-300 text-red-700 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-red-900 dark:text-red-300">{{ $appointment->status }}</span>
                                                    @endif
                                                </td>
                                                <td class="p-4">{{ $appointment->description }}</td>
                                                <td class="p-4">{{ $appointment->start_time }}</td>
                                                <td class="p-4">{{ $appointment->end_time }}</td>
                                                <td class="p-4">{{ $appointment->created_at }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="8"
                                            class="p-4 text-center text-gray-500 dark:text-gray-400 text-lg">
                                            No appointments found.
                                            <img src="{{ asset('static_image/nodata.png') }}" alt=""
                                                class=" w-60 h-60 mx-auto">
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
