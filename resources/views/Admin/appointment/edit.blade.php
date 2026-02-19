<x-adminApp-layout>
    <div class="container p-3">
        <section>
            <div class="bg-white relative items-center w-full px-5 py-12 mx-auto md:px-12 lg:px-20 max-w-7xl h-full">
                <div class=" w-11/12 m-auto sm:px-4">
                    <div class="w-full grid gap-8">
                        <div class="flex w-full items-center rounded-full">
                            <div class="flex-1 border-b border-gray-600"></div>
                            <span class="text-black text-4xl font-extrabold leading-8 px-8 py-3 ">Update Appointment</span>
                            <div class="flex-1 border-b border-gray-600"></div>
                        </div>
                    </div>
                    <form action="{{ route('appointment.update', $appointments->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="flex items-center justify-center p-12">
                            <!-- Author: FormBold Team -->
                            <div class="mx-auto w-full bg-white">
                                <div class="flex justify-center items-center flex-col">
                                    <label for="name" class="mb-3 block text-base font-medium text-[#07074D]">
                                        Client Info
                                    </label>
                                    <img src="{{ asset('storage/users-avatar/' . $appointments->user->avatar) }}"
                                        alt="No image" id="output" width="100" height="100"
                                        class=" rounded-full">
                                    <div class="mb-5 font-extrabold mt-3">
                                        {{ $appointments->user->name }}
                                    </div>
                                </div>

                                <div class="mb-5">
                                    <label for="email" class="mb-3 block text-base font-medium text-[#07074D]">
                                        Email Address
                                    </label>
                                    <input type="email" name="email" id="email" placeholder="Enter your email"
                                        value="{{ $appointments->user->email }}" disabled
                                        class="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md" />
                                </div>
                                <div class="-mx-3 flex flex-wrap">
                                    <div class="w-full px-3 sm:w-1/2">
                                        <div class="mb-5">
                                            <label for="date"
                                                class="mb-3 block text-base font-medium text-[#07074D]">
                                                Start_time
                                            </label>
                                            <input type="datetime-local" name="date" id="date"
                                                value="{{ $appointments->start_time }}" disabled
                                                class="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md" />
                                        </div>
                                    </div>
                                    <div class="w-full px-3 sm:w-1/2">
                                        <div class="mb-5">
                                            <label for="time"
                                                class="mb-3 block text-base font-medium text-[#07074D]">
                                                End_time
                                            </label>
                                            <input type="datetime-local" name="time" id="time"
                                                value="{{ $appointments->end_time }}" disabled
                                                class="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md" />
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-5 pt-3">
                                    <div class="-mx-3 flex flex-wrap">
                                        <div class="w-full px-3 sm:w-1/2">
                                            <div class="mb-5">
                                                <label for="time"
                                                    class="mb-3 block text-base font-medium text-[#07074D]">
                                                    Doctor name
                                                </label>
                                                <input type="text" name="area" id="area"
                                                    value="{{ $appointments->doctor->name }}" placeholder="Enter area" disabled
                                                    class="w-full rounded-md border border-[#e0e0e0] bg-white py-3 px-6 text-base font-medium text-[#6B7280] outline-none focus:border-[#6A64F1] focus:shadow-md" />
                                            </div>
                                        </div>
                                        <div class="w-full px-3 sm:w-1/2">
                                            <div class="mb-5">
                                                <label for="time"
                                                    class="mb-3 block text-base font-medium text-[#07074D]">
                                                    Status
                                                </label>
                                                <label for="underline_select" class="sr-only">Underline select</label>
                                                <select name="status" id=""
                                                    class="block py-2.5 px-0 w-full text-sm text-gray-500 bg-transparent border-0 border-b-2 border-gray-200 appearance-none dark:text-gray-400 dark:border-gray-700 focus:outline-none focus:ring-0 focus:border-gray-200 peer">
                                                    <option value="{{ $appointments->status }}" selected>
                                                        {{ $appointments->status }}</option>
                                                    <option value="pending">Pending</option>
                                                    <option value="processing">Processing</option>
                                                    <option value="completed">Complete</option>
                                                    <option value="canceled">Canceled</option>
                                                </select>
                                                <hr>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="w-full sm:w-full">
                                        <div class="mb-5">
                                            <label for="time"
                                                class="mb-3 block text-base font-medium text-[#07074D]">
                                                Detail
                                            </label>
                                            <textarea id="message" rows="4" disabled
                                                class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="Write your thoughts here...">{{ $appointments->description }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="hover:shadow-form w-full rounded-md bg-main py-3 px-8 text-center text-base font-semibold text-white outline-none">
                                    Update Appointment
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-adminApp-layout>
