@extends('layouts.app')

@section('title', 'Coordinator')
@section('page-title', 'View | Coordinator')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                View Coordinators
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View coordinator details of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Coordinator Details
                </h3>

                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                    <div class="flex items-center gap-3">
                        <div class="relative w-64">
                            <select id="districtFilter"
                                class="w-full appearance-none bg-white/70 backdrop-blur-md border border-gray-300 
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
                @endif
            </div>
            @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)

                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <div>
                        <label for="rowsPerPage" class="mr-2">Shows:</label>
                        <select id="rowsPerPage"
                            class="border-gray-300 rounded  pl-2 pr-8 py-1 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                    <!-- Search -->
                    <div>
                        <input type="text" id="searchInput" placeholder="Search by district, coordinator n..."
                            class="border-gray-300 rounded p-2 w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>
            @endif

            {{-- Scrollable Content Area --}}
            <div class="flex-1 overflow-y-auto p-6">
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
                            <button onclick="this.parentElement.parentElement.remove()"
                                class="text-red-600 hover:text-red-800">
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
                                    <th class="px-4 py-3">District</th>
                                    <th class="px-4 py-3">Photo</th>
                                    <th class="px-4 py-3">Coordinator Name</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Phone</th>
                                    <th class="px-4 py-3">Qualification</th>
                                    <th class="px-4 py-3">CV</th>
                                    <th class="px-4 py-3">Edu Certificate</th>
                                    <th class="px-4 py-3">Aadhar Card</th>
                                    @if (Auth::user()->role_id == 3)
                                        <th class="px-4 py-3 text-center">Edit</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="coordinatorTableBody" class="divide-y">
                                @foreach ($coordinators as $index => $coordinator)
                                    <tr class="hover:bg-gray-50 transition duration-300">
                                        <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">{{ $coordinator->district->DSM_DSNM ?? 'N/A' }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if ($coordinator->photo)
                                                <a href="{{ asset('storage/' . $coordinator->photo) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $coordinator->photo) }}"
                                                        alt="Coordinator Photo"
                                                        class="h-12 w-12 object-cover rounded-full mx-auto hover:scale-110 transition">
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">{{ $coordinator->coordinator_name }}</td>
                                        <td class="px-4 py-3">{{ $coordinator->email }}</td>
                                        <td class="px-4 py-3">{{ $coordinator->phone }}</td>
                                        <td class="px-4 py-3">{{ $coordinator->highest_qual }}</td>
                                        <td class="px-4 py-3 text-center">
                                            @if ($coordinator->cv)
                                                <a href="{{ Storage::url($coordinator->cv) }}" target="_blank"
                                                    class="text-blue-600 hover:underline">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if (!empty($coordinator->education_certificates))
                                                @foreach ($coordinator->education_certificates as $certificate)
                                                    <div>
                                                        <a href="{{ Storage::url($certificate) }}" target="_blank"
                                                            class="text-blue-600 hover:underline text-sm">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                @endforeach
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            @if ($coordinator->aadhar_card)
                                                <a href="{{ Storage::url($coordinator->aadhar_card) }}" target="_blank"
                                                    class="text-blue-600 hover:underline">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        @if (Auth::user()->role_id == 3)
                                            <td class="px-4 py-3 text-center">
                                                <button onclick="openEditModal({{ $coordinator->coordinator_id }})"
                                                    class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                    Edit
                                                </button>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>

    </div>
    {{-- Edit Modal --}}
    {{-- Edit Modal --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden animate-fadeIn">

            {{-- Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between bg-gray-50">
                <h3 class="text-xl font-semibold text-gray-800">
                    Edit Coordinator Details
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
                                    Coordinator Name
                                </label>
                                <input type="text" name="coordinator_name" id="edit_coordinator_name"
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Whatsapp Number
                                </label>
                                <input type="text" name="whatsapp_number" id="edit_whatsapp_number"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pincode
                                </label>
                                <input type="text" name="pincode" id="edit_pincode"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Address
                                </label>
                                <input type="text" name="address" id="edit_address"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Highest Qualification
                                </label>

                                <select id="edit_qualification" name="highest_qual"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">

                                    <option value="">Select qualification</option>
                                    <option value="B-Tech">B-Tech</option>
                                    <option value="BCA">BCA</option>
                                    <option value="B.Sc (CS/IT)">B.Sc (CS/IT)</option>
                                    <option value="Other">Other</option>
                                </select>

                                <div id="editOtherQualificationDiv" class="hidden mt-2">
                                    <input type="text" id="edit_otherQualification" name="other_qualification"
                                        class="w-full border rounded p-2 focus:ring focus:ring-indigo-200"
                                        placeholder="Specify qualification">
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Documents --}}
                    <div>
                        <h4 class="text-md font-semibold text-gray-700 mb-4 border-b pb-2">
                            Documents
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Photo
                                </label>
                                <input type="file" name="photo" accept="image/*" id="edit_photo"
                                    class="w-full border rounded-lg p-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    CV (PDF)
                                </label>
                                <input type="file" name="cv" accept=".pdf" id="edit_cv"
                                    class="w-full border rounded-lg p-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Education Certificates
                                </label>
                                <input type="file" name="education_certificates[]" accept=".pdf" multiple
                                    id="edit_education_certificates" class="w-full border rounded-lg p-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Aadhaar Card (PDF)
                                </label>
                                <input type="file" name="aadhar_card" accept=".pdf" id="edit_aadhar_card"
                                    class="w-full border rounded-lg p-2">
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
    function openEditModal(id) {

        fetch(`/coordinator/${id}/edit`)
            .then(response => response.json())
            .then(data => {

                document.getElementById('edit_coordinator_name').value = data.coordinator_name;
                document.getElementById('edit_email').value = data.email;
                document.getElementById('edit_phone').value = data.phone;
                document.getElementById('edit_whatsapp_number').value = data.whatsapp_number;
                document.getElementById('edit_address').value = data.address;
                document.getElementById('edit_pincode').value = data.pincode;

                const qualificationSelect = document.getElementById('edit_qualification');
                const otherDiv = document.getElementById('editOtherQualificationDiv');
                const otherInput = document.getElementById('edit_otherQualification');

                const predefinedOptions = ["B-Tech", "BCA", "B.Sc (CS/IT)"];

                if (predefinedOptions.includes(data.highest_qual)) {

                    qualificationSelect.value = data.highest_qual;
                    otherDiv.classList.add('hidden');
                    otherInput.value = '';

                } else {

                    qualificationSelect.value = 'Other';
                    otherDiv.classList.remove('hidden');
                    otherInput.value = data.highest_qual;
                }


                document.getElementById('editForm').action = `/coordinator/${id}/update`;

                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');
            });
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const editQualification = document.getElementById('edit_qualification');
        const editOtherDiv = document.getElementById('editOtherQualificationDiv');
        const editOtherInput = document.getElementById('edit_otherQualification');

        editQualification.addEventListener('change', function() {

            if (this.value === 'Other') {
                editOtherDiv.classList.remove('hidden');
                editOtherInput.setAttribute('required', 'required');
            } else {
                editOtherDiv.classList.add('hidden');
                editOtherInput.removeAttribute('required');
                editOtherInput.value = '';
            }

        });

    });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    $(document).ready(function() {
        let rowsPerPage = parseInt($("#rowsPerPage").val());
        let currentPage = 1;
        let sortDirection = {}; // keep track of each column's sorting state

        function renderTable() {
            let searchText = $("#searchInput").val().toLowerCase();
            let rows = $("#filterTable tbody tr");

            // Filter rows
            rows.each(function() {
                let rowText = $(this).text().toLowerCase();
                $(this).toggle(rowText.indexOf(searchText) > -1);
            });

            // Pagination
            let visibleRows = rows.filter(":visible");
            let totalRows = visibleRows.length;
            let totalPages = Math.ceil(totalRows / rowsPerPage);

            visibleRows.hide();
            let start = (currentPage - 1) * rowsPerPage;
            let end = start + rowsPerPage;
            visibleRows.slice(start, end).show();

            // Render pagination buttons
            let pagination = $("#pagination");
            pagination.empty();

            for (let i = 1; i <= totalPages; i++) {
                pagination.append(
                    `<button class="px-3 py-1 border rounded ${i === currentPage ? 'bg-blue-500 text-white' : 'bg-white'} page-btn">${i}</button>`
                );
            }
        }

        // Change rows per page
        $("#rowsPerPage").on("change", function() {
            rowsPerPage = parseInt($(this).val());
            currentPage = 1;
            renderTable();
        });

        // Search filter
        $("#searchInput").on("keyup", function() {
            currentPage = 1;
            renderTable();
        });

        // Pagination click
        $(document).on("click", ".page-btn", function() {
            currentPage = parseInt($(this).text());
            renderTable();
        });

        // Sorting click
        $(document).on("click", ".sort", function() {
            let columnIndex = $(this).data("column");
            sortDirection[columnIndex] = !sortDirection[columnIndex]; // toggle asc/desc
            let asc = sortDirection[columnIndex];

            let rows = $("#filterTable tbody tr").get();

            rows.sort(function(a, b) {
                let A = $(a).children("td").eq(columnIndex).text().toLowerCase();
                let B = $(b).children("td").eq(columnIndex).text().toLowerCase();

                // numeric check
                if ($.isNumeric(A) && $.isNumeric(B)) {
                    return asc ? A - B : B - A;
                } else {
                    return asc ? A.localeCompare(B) : B.localeCompare(A);
                }
            });

            $.each(rows, function(index, row) {
                $("#filterTable tbody").append(row);
            });

            currentPage = 1; // reset pagination after sort
            renderTable();
        });

        // Initial render
        renderTable();
    });
</script>
<script>
    $(document).ready(function() {

        function loadCoordinators() {

            let districtId = $('#districtFilter').val();
            let search = $('#searchInput').val();

            $.ajax({
                url: "{{ route('coordinator.filter') }}",
                type: "GET",
                data: {
                    district_id: districtId,
                    search: search
                },
                success: function(data) {

                    let tableBody = $('#coordinatorTableBody');
                    tableBody.empty();

                    if (data.length === 0) {
                        tableBody.append(`
                        <tr>
                            <td colspan="8" class="text-center py-6 text-gray-500">
                                No coordinators found.
                            </td>
                        </tr>
                    `);
                        return;
                    }

                    $.each(data, function(index, coordinator) {

                        tableBody.append(`
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-center">${index + 1}</td>
                            <td class="px-4 py-3">${coordinator.district?.DSM_DSNM ?? 'N/A'}</td>
                            <td class="px-4 py-3">${coordinator.coordinator_name}</td>
                            <td class="px-4 py-3">${coordinator.highest_qual}</td>
                            <td class="px-4 py-3">${coordinator.address}</td>
                            <td class="px-4 py-3">${coordinator.email}</td>
                            <td class="px-4 py-3">${coordinator.phone}</td>
                        </tr>
                    `);
                    });
                }
            });
        }

        // Trigger on change
        $('#districtFilter').on('change', loadCoordinators);

        // Trigger on typing (live search)
        $('#searchInput').on('keyup', function() {
            loadCoordinators();
        });

    });
</script>