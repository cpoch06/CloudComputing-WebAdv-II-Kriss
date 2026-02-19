<x-adminApp-layout>
    <div class="container p-3">
        <section>
            <div class="bg-white relative items-center w-full px-5 py-12 mx-auto md:px-12 lg:px-20 max-w-7xl h-full">
                <div class=" w-11/12 m-auto sm:px-4">
                    <div class="flex flex-col">
                        <div>
                            <h2 class="text-4xl text-black font-bold text-center">Update Speciality</h2>
                        </div>
                    </div>
                    <form action="{{ route('specialities.update', $specialities->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mt-4 space-y-6">
                            <div class="col-span-full">
                                <label for="role_name"
                                    class="block mb-3 text-sm font-medium text-gray-600">Name</label>
                                <input id="role_name" type="text" name="name" placeholder="Enter the role name" value="{{ $specialities->name }}"
                                    class="block w-full px-6 py-3 text-black bg-white border border-gray-200 rounded-full appearance-none placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm">
                            </div>
                            <div class="col-span-full">
                                <button type="submit"
                                    class="items-center justify-center w-full px-6 py-2.5 text-center text-white duration-20 bg-slate-900 border-2 border-black rounded-full inline-flex hover:bg-slate-800 hover:border-black focus:outline-none focus-visible:outline-black text-sm focus-visible:ring-black">Update
                                    speciality</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </section>
    </div>
</x-adminApp-layout>
