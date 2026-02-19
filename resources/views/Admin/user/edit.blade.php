<x-adminApp-layout>
    <div class="container p-3">
        <section>
            <div class="bg-white relative items-center w-full px-5 py-12 mx-auto md:px-12 lg:px-20 max-w-7xl h-full">
                <div class=" w-11/12 m-auto sm:px-4">
                    <div class="flex flex-col">
                        <div>
                            <h2 class="text-4xl text-black font-bold text-center">Update Patient</h2>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('users.update', $patient->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                            <div class="sm:col-span-2 grid place-items-center my-10">
                                <label for="name"
                                    class="block mb-2 font-medium text-gray-900 dark:text-white text-xl">Profile</label>
                                <img class=" w-72 h-72 rounded-full"
                                    src="{{ asset('/storage/users-avatar/' . $patient->avatar) }}" alt="">
                                <label for="name"
                                    class="block mb-2 mt-10 font-bold text-gray-900 dark:text-white text-2xl">{{ $patient->name }}</label>
                            </div>
                            <div>
                                <label for="patient"
                                    class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Role</label>
                                <input name="role[]" id="patient" type="checkbox" value="patient"
                                    class="w-4 h-4 text-teal-600 bg-gray-100 border-gray-300 rounded focus:ring-teal-500 dark:focus:ring-teal-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                                    @if ($patient->roles->contains('name', 'patient')) checked @endif>
                                <label for="patient"
                                    class="text-sm font-medium text-gray-900 dark:text-white">Patient</label>
                            </div>
                        </div>
                        <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 mt-4 sm:mt-6 text-sm font-medium text-center text-white bg-slate-700 rounded-lg focus:ring-4 focus:ring-slate-200 dark:focus:ring-slate-900 hover:bg-slate-800">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</x-adminApp-layout>
