@extends('layouts.app')

@section('title', 'Participants')
@section('page-title', 'View | Participants')
@section('content')

    <div class="max-w-8xl mx-auto p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                View Participants
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View participant details of District AI training programs
            </p>
        </div>
        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Participants Details
                </h3>
                <a href="{{ route('official.export') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-700">
                    <i class="fas fa-file-excel"></i>
                    Export Excel
                </a>
            </div>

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

                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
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
                @endif

                <!-- Search -->
                <div>
                    <input type="text" id="searchInput" placeholder="Search by district, participant n..."
                        class="border-gray-300 rounded p-2 w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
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

                    @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                        <div id="selectDistrictMessage" class="text-center py-10 text-gray-500 font-medium">
                            Please select a district to view participants.
                        </div>
                    @endif

                    <div id="officialTableWrapper" class="overflow-x-auto bg-white rounded-lg border border-gray-200
                            @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                                hidden
                            @endif">
                        <table id="filterTable" class="min-w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">Sno</th>
                                    <th class="px-4 py-3">District</th>
                                    <th class="px-4 py-3">Participant's Name</th>
                                    <th class="px-4 py-3">Designation</th>
                                    <th class="px-4 py-3">Department</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Mobile No.</th>
                                    @if (Auth::user()->role_id == 3)
                                        <th class="px-4 py-3 text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody id="officialTableBody" class="divide-y">
                                @foreach ($officials as $index => $official)
                                    <tr class="hover:bg-gray-50 transition duration-300">
                                        <td class="px-4 py-3 text-center">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3">{{ $official->district->DSM_DSNM ?? 'N/A' }}</td>
                                        <td class="px-4 py-3">{{ $official->official_name }}</td>
                                        <td class="px-4 py-3">{{ $official->designation }}</td>
                                        <td class="px-4 py-3">{{ $official->department }}</td>
                                        <td class="px-4 py-3">{{ $official->email }}</td>
                                        <td class="px-4 py-3">{{ $official->phone }}</td>

                                        @if (Auth::user()->role_id == 3)
                                            <td class="px-4 py-3 text-center">
                                                <button onclick="openEditModal({{ $official->id }})"
                                                    class="p-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('official.delete', $official->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this official?')"
                                                    class="inline">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="p-2 bg-red-500 text-white rounded hover:bg-red-600">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div id="pagination" class="flex justify-center space-x-2 mt-4"></div>
            </div>
        </div>

    </div>
    {{-- Edit Modal --}}
    <div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden animate-fadeIn">

            {{-- Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between bg-gray-50">
                <h3 class="text-xl font-semibold text-gray-800">
                    Edit Participant Details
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
                                    Participant's Name
                                </label>
                                <input type="text" name="official_name" id="edit_official_name"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Designation
                                </label>
                                <input type="text" name="designation" id="edit_designation"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Office/department
                                </label>
                                <input type="text" name="department" id="edit_department"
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
                                    Mobile No.
                                </label>
                                <input type="text" name="phone" id="edit_phone"
                                    class="w-full rounded-lg border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 p-2">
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

        fetch(`/official/${id}/edit`)
            .then(response => response.json())
            .then(data => {

                document.getElementById('edit_official_name').value = data.official_name;
                document.getElementById('edit_designation').value = data.designation;
                document.getElementById('edit_department').value = data.department;
                document.getElementById('edit_email').value = data.email;
                document.getElementById('edit_phone').value = data.phone;

                document.getElementById('editForm').action = `/official/${id}/update`;

                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');
            });
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    let rowsPerPage = 10;
    let currentPage = 1;
    let sortDirection = {};

    function renderTable() {

        let rows = $("#filterTable tbody tr");
        let totalRows = rows.length;
        let totalPages = Math.ceil(totalRows / rowsPerPage);

        // Reset all rows first
        rows.hide();

        let start = (currentPage - 1) * rowsPerPage;
        let end = start + rowsPerPage;

        rows.slice(start, end).show();

        // Pagination
        let pagination = $("#pagination");
        pagination.empty();

        if (totalPages > 1) {
            for (let i = 1; i <= totalPages; i++) {
                pagination.append(
                    `<button class="px-3 py-1 border rounded ${i === currentPage ? 'bg-blue-500 text-white' : 'bg-white'} page-btn">${i}</button>`
                );
            }
        }
    }
    $(document).ready(function () {

        rowsPerPage = parseInt($("#rowsPerPage").val());

        $("#rowsPerPage").on("change", function () {
            rowsPerPage = parseInt($(this).val());
            currentPage = 1;
            renderTable();
        });

        $("#searchInput").on("keyup", function () {
            currentPage = 1;
            renderTable();
        });

        $(document).on("click", ".page-btn", function () {
            currentPage = parseInt($(this).text());
            renderTable();
        });

        // Initial render
        renderTable();
    });
</script>
<script>
    $(document).ready(function () {

        function loadOfficials() {

            let districtId = $('#districtFilter').val();
            let search = $('#searchInput').val();

            //  If role 1,2,5 and no district selected → stop
            @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                if (!districtId) {
                    $('#officialTableWrapper').addClass('hidden');
                    $('#selectDistrictMessage').removeClass('hidden');
                    return;
                }
            @endif

            $.ajax({
                url: "{{ route('official.filter') }}",
                type: "GET",
                data: {
                    district_id: districtId,
                    search: search
                },
                success: function (data) {

                    let tableBody = $('#officialTableBody');
                    tableBody.empty();

                    if (data.length === 0) {
                        tableBody.append(`
                            <tr>
                                <td colspan="8" class="text-center py-6 text-gray-500">
                                    No officials found.
                                </td>
                            </tr>
                        `);
                    } else {

                        $.each(data, function (index, official) {

                            let actionColumn = '';

                            @if(Auth::user()->role_id == 3)
                                                    actionColumn = `
                                    <td class="px-4 py-3 text-center">
                                        <button onclick="openEditModal(${official.id})"
                                            class="p-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form action="/official/${official.id}/delete"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this official?')"
                                              class="inline">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="hidden" name="_method" value="DELETE">

                                            <button type="submit"
                                                class="p-2 bg-red-500 text-white rounded hover:bg-red-600">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                `;
                            @endif

                            tableBody.append(`
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-center">${index + 1}</td>
                                    <td class="px-4 py-3">${official.district?.DSM_DSNM ?? 'N/A'}</td>
                                    <td class="px-4 py-3">${official.official_name}</td>
                                    <td class="px-4 py-3">${official.designation}</td>
                                    <td class="px-4 py-3">${official.department}</td>
                                    <td class="px-4 py-3">${official.email}</td>
                                    <td class="px-4 py-3">${official.phone}</td>
                                    ${actionColumn}
                                </tr>
                            `);
                        });
                    }

                    //  Show table
                    $('#officialTableWrapper').removeClass('hidden');
                    $('#selectDistrictMessage').addClass('hidden');

                    currentPage = 1;
                    renderTable();
                }
            });
        }
        @if(Auth::user()->role_id == 3)
            loadOfficials();
        @endif

        $('#districtFilter').on('change', loadOfficials);
        $('#searchInput').on('keyup', loadOfficials);

    });
</script>
