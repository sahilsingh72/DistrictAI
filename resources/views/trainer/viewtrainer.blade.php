@extends('layouts.app')

@section('title', 'Trainer')
@section('page-title', 'View | Trainer')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <div class="max-w-8xl mx-auto p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                View Trainer
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View trainer details of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Trainer Details
                </h3>


                <div class="flex items-center gap-3">
                    <div class="relative w-64">
                        <select id="districtFilter" class="w-full appearance-none bg-white/70 backdrop-blur-md border border-gray-300 
                                    rounded-xl px-4 py-2 pr-10
                                    focus:outline-none focus:ring-2 focus:ring-indigo-500 
                                    focus:border-indigo-500 transition duration-200">
                            <option value="">All Districts</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->DSM_DSCD }}">
                                    {{ $district->DSM_DSNM }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @if (Auth::user()->role_id == 2)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('trainer.add') }}">
                            <button class="px-4 py-2 text-sm bg-green-600 text-white rounded hover:bg-green-700">
                                <i class="fas fa-user-plus"> </i> Add Trainer
                            </button>
                        </a>
                    </div>
                @endif
            </div>

            {{-- Scrollable Content Area --}}
            <div class="flex-1 p-6">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-4 text-green-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <strong class="font-semibold">Success:</strong>
                                {{ session('success') }}
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()"
                                class="text-green-600 hover:text-green-800">
                                ✕
                            </button>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-4 text-red-800">
                        <div class="flex items-center justify-between">
                            <div>
                                <strong class="font-semibold">Error:</strong>
                                {{ session('error') }}
                            </div>
                            <button onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800">
                                ✕
                            </button>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-yellow-50 border border-yellow-200 p-4 text-yellow-800">
                        <strong class="font-semibold block mb-2">
                            Please fix the following issues:
                        </strong>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Actual page content --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 gap-6">

                    <div class="overflow-x-auto bg-white rounded-lg border border-gray-200">
                        <table id="filterTable" class="table min-w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">Sno</th>
                                    <th class="px-4 py-3">Trainer Name</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Phone</th>
                                    <th class="px-4 py-3">District</th>
                                    @if (Auth::user()->role_id == 2)
                                        <th class="px-4 py-3 text-center">Edit</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="trainerTableBody" class="divide-y">
                                @forelse($trainers as $index => $trainer)
                                    <tr class="hover:bg-gray-50 transition duration-300 trainer-row"
                                        data-districts="{{ $trainer->districts->pluck('DSM_DSCD')->implode(',') }}">
                                        <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">{{ $trainer->trainer_name }}</td>
                                        <td class="px-4 py-3">{{ $trainer->email }}</td>
                                        <td class="px-4 py-3">{{ $trainer->phone }}</td>
                                        
                                        <td class="px-4 py-3">
                                            @foreach($trainer->districts as $district)
                                                <span class="bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs mr-1">
                                                    {{ $district->DSM_DSNM }}
                                                </span>
                                            @endforeach
                                        </td>
                                        @if (Auth::user()->role_id == 2)
                                            <td class="px-4 py-3 text-center">
                                                <button onclick="openEditModal({{ $trainer->id }})"
                                                    class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                    Edit
                                                </button>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-6 text-gray-500">
                                            No Trainers Found
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                    <div id="pagination" class="flex justify-center mt-4"></div>

                </div>
            </div>

        </div>

    </div>
    {{-- Edit Modal --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden animate-fadeIn">

            {{-- Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between bg-gray-50">
                <h3 class="text-xl font-semibold text-gray-800">
                    Edit Trainer Details
                </h3>

                <button onclick="closeEditModal()" class="text-gray-500 hover:text-red-500 transition text-lg">
                    ✕
                </button>
            </div>

            {{-- Form --}}
            <form id="editForm" method="POST" enctype="multipart/form-data" class="overflow-y-auto max-h-[75vh]">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-8">

                    {{-- Basic Information --}}
                    <div>
                        <h4 class="text-md font-semibold text-gray-700 mb-4 border-b pb-2">
                            Basic Information
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Trainer Name
                                </label>
                                <input type="text" name="trainer_name" id="edit_trainer_name"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                </label>
                                <input type="email" name="email" id="edit_email"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Phone
                                </label>
                                <input type="text" name="phone" id="edit_phone"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Districts </label>
                                <select id="edit_districts" name="districts[]" multiple
                                    class="w-full border-gray-300 rounded-lg">
                                    @foreach($districts as $district)
                                        <option value="{{ $district->DSM_DSCD }}"> {{ $district->DSM_DSNM }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 border-t bg-gray-50 flex justify-end gap-3">

                    <button type="button" onclick="closeEditModal()"
                        class="px-5 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 transition">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-6 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition shadow">
                        Save Changes
                    </button>

                </div>

            </form>
        </div>
    </div>

@endsection
<script>

    let districtSelect;

    document.addEventListener("DOMContentLoaded", function () {

        // initialize tomselect
        districtSelect = new TomSelect("#edit_districts", {
            plugins: ['remove_button'],
            create: false
        });

    });

    function openEditModal(id) {

        fetch(`/trainer/${id}/edit`)
            .then(response => response.json())
            .then(data => {

                document.getElementById('edit_trainer_name').value = data.trainer_name;
                document.getElementById('edit_email').value = data.email;
                document.getElementById('edit_phone').value = data.phone;

                // clear existing districts
                if (districtSelect) {
                    districtSelect.clear();
                }

                // add selected districts
                data.districts.forEach(function (d) {
                    districtSelect.addItem(d.DSM_DSCD);
                });

                document.getElementById('editForm').action = `/trainer/${id}/update`;

                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');

            })
            .catch(error => {
                console.log(error);
            });

    }

    function closeEditModal() {

        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');

    }

</script>
<script>

document.addEventListener("DOMContentLoaded", function () {

    const districtFilter = document.getElementById('districtFilter');

    districtFilter.addEventListener('change', function () {

        let selectedDistrict = this.value;

        let rows = document.querySelectorAll('.trainer-row');

        rows.forEach(function(row){

            let districts = row.getAttribute('data-districts');

            if (!selectedDistrict) {
                row.style.display = '';
                return;
            }

            let districtArray = districts.split(',');

            if (districtArray.includes(selectedDistrict)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }

        });

    });

});

</script>