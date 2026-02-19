<x-app-layout>
    @include('sweetalert::alert')
    <div class="relative max-w-full-lg rounded-xl text-center h-auto">
        <div class="relative mb-5 max-w-full-lg overflow-hidden bg-black py-32 text-center shadow-xl shadow-gray-300">
            <h1 class="relative z-10 mt-2 px-8 text-3xl font-bold text-white md:text-5xl">Make an appointment</h1>
            <p class="relative z-10 my-6 text-lg text-white">Get an appointment with our experienced accountants</p>
            <img class="absolute top-0 left-0 z-0 h-full w-full object-cover opacity-40"
                src="{{ asset('/static_image/booking.jpg') }}" alt="Booking Image" />
        </div>
        <div class="relative mx-auto w-full max-w-screen-lg h-auto bottom-40">
            <form action="{{ route('appointment.store') }}" method="POST"
                class="relative transform w-full max-w-screen-md bg-white px-6 py-8 rounded-xl shadow-lg mt-10 mx-auto"
                style="top: 10%;">
                @csrf
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                <div id="alert-additional-content-4"
                    class="p-3 mb-4 text-yellow-800 border border-yellow-300 rounded-lg bg-yellow-50 dark:bg-gray-800 dark:text-yellow-300 dark:border-yellow-800"
                    role="alert">
                    <div class="flex items-center">
                        <svg class="flex-shrink-0 w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                        </svg>
                        <span class="sr-only">Info</span>
                        <h3 class="text-lg font-medium">Appointment Rules</h3>
                    </div>
                    <div class="mt-2 mb-4 text-sm text-start">
                        1. You can only make an appointment with one doctor at a time. <br>
                        2. You can only make an appointment maximum 3 hours per once. <br>
                        3. Making an appointment and not joining the chat will result in a ban. <br>
                    </div>
                    <div class="flex">
                        <a type="button" href="{{ route('appointment.userIndex') }}"
                            class="text-white bg-yellow-800 hover:bg-yellow-900 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-xs px-3 py-1.5 me-2 text-center inline-flex items-center dark:bg-yellow-300 dark:text-gray-800 dark:hover:bg-yellow-400 dark:focus:ring-yellow-800">
                            <svg class="me-2 h-3 w-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 14">
                                <path
                                    d="M10 0C4.612 0 0 5.336 0 7c0 1.742 3.546 7 10 7 6.454 0 10-5.258 10-7 0-1.664-4.612-7-10-7Zm0 10a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z" />
                            </svg>
                            View your appointment
                        </a>
                    </div>
                </div>
                <div class="mx-auto grid max-w-screen-lg px-6 pb-20">
                    <div>
                        <p class="text-xl font-bold text-blue-900 text-start">Select a specialty</p>
                        <hr>
                        <select id="specialty" name="specialty"
                            class="block w-full mt-4 mb-4 p-2.5 border border-gray-300 rounded-lg">
                            <option value="">Select Specialty</option>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty->id }}">{{ $specialty->name }}</option>
                            @endforeach
                        </select>

                        <p class="text-xl font-bold text-blue-900 text-start">Select a doctor</p>
                        <hr>
                        <div id="doctor_list" class="mt-4 grid max-w-xl gap-x-4 gap-y-3 sm:grid-cols-2 md:grid-cols-3">
                            <!-- Doctor list will be populated here -->
                        </div>
                    </div>

                    <div>
                        <p class="mt-8 text-xl font-bold text-blue-900 text-start">Select date</p>
                        <hr>
                        <div class="flex flex-col gap-4 sm:flex-row items-center justify-start">
                            <div class="relative w-full sm:w-56">
                                <label for="start_time" class="mb-1 text-sm">Start Time</label>
                                <input type="datetime-local" name="start_time"
                                    class="datepicker-input block w-full rounded-lg border border-main bg-blue-100 p-2.5 pl-5 text-black outline-none ring-opacity-30 placeholder:text-slate-500 focus:ring focus:ring-main sm:text-sm"
                                    placeholder="Select date" />
                            </div>
                            <h1 class="pt-4 sm:pt-12">To</h1>
                            <div class="relative w-full sm:w-56">
                                <label for="end_time" class="mb-1 text-sm">Finish Time</label>
                                <input type="datetime-local" name="end_time"
                                    class="datepicker-input block w-full rounded-lg border border-main bg-blue-100 p-2.5 pl-5 text-black outline-none ring-opacity-30 placeholder:text-slate-500 focus:ring focus:ring-main sm:text-sm"
                                    placeholder="Select date" />
                            </div>
                        </div>
                    </div>
                    <div>
                        <p class="mt-8 text-xl font-bold text-blue-900 text-start">Available Time Slots</p>
                        <hr>
                        <div class="gap-10">
                            <div class="relative mt-4 w-full">
                                <div id="time_slots" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                    <!-- Time slot buttons will be appended here -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <textarea name="description"
                        class=" h-24 px-3 text-sm py-1 mt-5 outline-none border-gray-300 w-full resize-none border rounded-lg placeholder:text-sm"
                        placeholder="Add your comments (optional)"></textarea>
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 border-b-4 border-blue-700 rounded transform transition duration-200 ease-in-out hover:-translate-y-1 hover:scale-105 mt-5">Make
                        Appointment</button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            function fetchDoctorsBySpecialty(specialtyId) {
                $.ajax({
                    url: '{{ route('appointments.doctors-by-specialty') }}',
                    method: 'GET',
                    data: {
                        specialty_id: specialtyId
                    },
                    success: function(response) {
                        $('#doctor_list').empty(); // Clear existing doctors

                        response.doctors.forEach(function(doctor) {
                            $('#doctor_list').append(
                                `<div class="relative">
                                    <input class="peer hidden" id="radio_${doctor.id}" type="radio"
                                        name="doctor_id" value="${doctor.id}" />
                                    <span
                                        class="absolute right-4 top-1/2 box-content block h-3 w-3 -translate-y-1/2 rounded-full border-8 border-gray-300 bg-white peer-checked:border-main"></span>
                                    <label
                                        class="flex h-full cursor-pointer flex-col rounded-lg p-4 shadow shadow-slate-100 peer-checked:bg-main peer-checked:text-white items-center"
                                        for="radio_${doctor.id}">
                                        <img class=" w-14 h-14 rounded-full"
                                            src="{{ asset('/storage/users-avatar/') }}/${doctor.avatar}"
                                            alt="Rounded avatar">
                                        <span class="mt-2 font-medium">${doctor.name}</span>
                                        ${doctor.speciality ? `<span class="text-xs">${doctor.speciality.name}</span>` : `<span class="text-xs">No speciality assigned</span>`}
                                    </label>
                                </div>`
                            );
                        });
                    },
                    error: function() {
                        alert('Failed to fetch doctors for the selected specialty.');
                    }
                });
            }

            function fetchAvailableSlots() {
                var doctorId = $('input[name="doctor_id"]:checked').val();
                var date = new Date().toISOString().split('T')[0]; // Get the current date in YYYY-MM-DD format

                if (doctorId) {
                    $.ajax({
                        url: '{{ route('appointments.available-slots') }}',
                        method: 'GET',
                        data: {
                            doctor_id: doctorId,
                            date: date
                        },
                        success: function(response) {
                            $('#time_slots').empty(); // Clear existing buttons

                            // Handle available slots
                            response.availableSlots.forEach(function(slot) {
                                $('#time_slots').append(
                                    '<button type="button" class="time-slot-button bg-blue-500 w-auto hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" data-start="' +
                                    slot.start + '" data-end="' + slot.end + '">' + slot
                                    .start + ' - ' + slot.end + '</button>'
                                );
                            });

                            // Handle unavailable slots
                            response.unavailableSlots.forEach(function(slot) {
                                $('#time_slots').append(
                                    '<button type="button" class="time-slot-button bg-red-500 w-auto cursor-not-allowed text-white font-bold py-2 px-4 rounded" disabled>' +
                                    slot.start + ' - ' + slot.end + '</button>'
                                );
                            });

                            $('.time-slot-button').click(function() {
                                if (!$(this).hasClass('bg-red-500')) {
                                    $('.time-slot-button').removeClass('bg-blue-700').addClass(
                                        'bg-blue-500');
                                    $(this).removeClass('bg-blue-500').addClass('bg-blue-700');
                                    $('#selected_time_slot').val($(this).data('start') + ' - ' +
                                        $(this).data('end'));
                                }
                            });
                        },
                        error: function() {
                            alert('Failed to fetch available time slots.');
                        }
                    });
                }
            }

            // Trigger fetch when a specialty is selected
            $('#specialty').change(function() {
                var specialtyId = $(this).val();
                if (specialtyId) {
                    fetchDoctorsBySpecialty(specialtyId);
                } else {
                    $('#doctor_list').empty(); // Clear doctor list if no specialty is selected
                }
            });

            // Trigger fetch when a doctor is selected
            $('body').on('change', 'input[name="doctor_id"]', fetchAvailableSlots);

            // Trigger fetch on page load if a doctor is already selected
            if ($('input[name="doctor_id"]:checked').length) {
                fetchAvailableSlots();
            }
        });
    </script>

</x-app-layout>
