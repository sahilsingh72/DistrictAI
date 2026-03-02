@extends('layouts.app')

@section('title', 'Training Photos')
@section('page-title', 'View | Training Photos')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                View Training Photos
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View training photos of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Training Photos Uploads
                </h3>

                {{-- Actions --}}
                {{-- <div class="flex items-center gap-2">
                    <a href="{{ route('attendance.viewattendance') }}">
                        <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-list"> </i> View attendance
                        </button>
                    </a>
                </div> --}}
            </div>
            @if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
            
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <div>
                        <label for="rowsPerPage" class="mr-2">Shows:</label>
                        <select id="rowsPerPage" class="border-gray-300 rounded  pl-2 pr-8 py-1 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="5">5</option>
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>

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

                    <!-- Search -->
                    <div>
                        <input type="text" id="searchInput"
                            placeholder="Search by district, training date..."
                            class="border-gray-300 rounded p-2 w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>
            @endif

            {{-- Scrollable Content Area --}}
            <div class="flex-1 overflow-y-auto p-6">
                {{-- Flash Messages --}}
                @if(session('success'))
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

                @if(session('error'))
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
                        <table id="filterTable" class="min-w-full text-sm text-left border table-bordered">
                            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                                <tr>
                                    <th class="px-2 py-3 text-center">Sno</th>
                                    <th class="px-4 py-3">District</th>
                                    <th class="px-4 py-3">Training Date</th>
                                    {{-- <th class="px-4 py-3">Uploaded On</th> --}}
                                    @if(Auth::user()->role_id == 3)
                                        <th class="px-4 py-3 text-center">Actions</th>
                                    @elseif(Auth::user()->role_id == 2 || Auth::user()->role_id == 1 || Auth::user()->role_id == 5)
                                        <th class="px-4 py-3 text-center">View</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @forelse($uploads as $index => $upload)
                                    <tr class="hover:bg-gray-50" data-district="{{ $upload->dist_id }}">
                                        <td class="px-2 py-3 text-center">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            {{ $upload->district->DSM_DSNM ?? 'N/A' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ \Carbon\Carbon::parse($upload->training_date)->format('d M Y') }}
                                        </td>

                                        {{-- <td class="px-4 py-3 text-gray-500">
                                            {{ $upload->created_at->format('d M Y, h:i A') }}
                                        </td> --}}
                                        @if(Auth::user()->role_id == 3)
                                            <td class="px-4 py-3 text-center">
                                                <div class="flex flex-wrap justify-center gap-2">
                                                    {{-- View --}}
                                                    @foreach($upload->onedrive_path as $index => $path)
                                                        <a href="{{ route('preview.files', [
                                                                'path' => $path,
                                                                'filename' => pathinfo($upload->file_name[$index], PATHINFO_FILENAME)
                                                            ]) }}"
                                                            target="_blank"
                                                            class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endforeach
                                                    {{-- Edit --}}
                                                    <button class="px-3 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600 cursor-pointer"
                                                        onclick="openEditModal({{ $upload->upload_id }}, '{{ $upload->file_type }}')">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </button>

                                                </div>
                                            </td>
                                        @elseif(Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                                            <td class="px-4 py-3 text-center">
                                                <div class="flex justify-center gap-2">
                                                    {{-- View --}}
                                                    @foreach($upload->onedrive_path as $index => $path)
                                                        <a href="{{ route('preview.files', [
                                                                'path' => $path,
                                                                'filename' => pathinfo($upload->file_name[$index], PATHINFO_FILENAME)
                                                            ]) }}"
                                                            target="_blank"
                                                            class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                            No training photos uploaded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>

    </div>
<!-- Edit Modal -->
<div id="editModal"
    class="hidden fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center z-50">
    <div
        class="bg-white rounded-lg p-6 w-full max-w-lg max-h-[80vh] overflow-y-auto shadow-lg relative">

        <h2 class="text-xl font-semibold mb-4">Edit Training Photos</h2>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')

            <!-- Existing Images -->
            <label class="block text-sm font-medium mb-2">
                Select Images to Delete
            </label>

            <div id="photoList" class="grid grid-cols-2 gap-3 mb-4">
                <!-- Images will load here dynamically -->
            </div>

            <!-- Add New -->
            <div class="mb-4">
                <label class="block text-sm font-medium">Add New Photos</label>
                <input type="file"
                    name="new_training_photo[]"
                    multiple
                    accept="image/*"
                    class="mt-2 border p-2 w-full rounded">
            </div>

            <div id="photoError" class="text-red-600 text-sm mb-2"></div>

            <div class="flex justify-end space-x-2">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded">
                    Update
                </button>
                <button type="button"
                    onclick="closeModal()"
                    class="px-4 py-2 bg-gray-400 rounded">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>



@endsection
    <script>
        function openEditModal(id) {
            fetch(`/upload/viewtrainingphoto/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                let html = '';

                data.file_name.forEach((name, index) => {
                    html += `
                        <div class="flex items-center space-x-3 border p-2 rounded">
                            <a href="/preview-files?path=${encodeURIComponent(data.onedrive_path[index])}" target="_blank"><img src="/preview-files?path=${encodeURIComponent(data.onedrive_path[index])}" class="w-16 h-16 rounded object-cover"></a>
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" name="delete_photos[]" value="${index}">
                                <span>${name}</span>
                            </label>
                        </div>
                    `;
                });
                document.querySelector('#photoList').innerHTML = html;
                document.querySelector('#editForm').action = `/trainingphoto/${id}/update`;
                document.querySelector('#editModal').classList.remove('hidden');
            });
        }

        function closeModal() {
            document.querySelector('#editModal').classList.add('hidden');
        }
    </script>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
   <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script>
        $(document).ready(function () {
            let rowsPerPage = parseInt($("#rowsPerPage").val());
            let currentPage = 1;
            let sortDirection = {}; // keep track of each column's sorting state

            function renderTable() {
                let searchText = $("#searchInput").val().toLowerCase();
                let rows = $("#filterTable tbody tr");

                // Filter rows
                rows.each(function () {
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
            $("#rowsPerPage").on("change", function () {
                rowsPerPage = parseInt($(this).val());
                currentPage = 1;
                renderTable();
            });

            // Search filter
            $("#searchInput").on("keyup", function () {
                currentPage = 1;
                renderTable();
            });

            // Pagination click
            $(document).on("click", ".page-btn", function () {
                currentPage = parseInt($(this).text());
                renderTable();
            });

            // Sorting click
            $(document).on("click", ".sort", function () {
                let columnIndex = $(this).data("column");
                sortDirection[columnIndex] = !sortDirection[columnIndex]; // toggle asc/desc
                let asc = sortDirection[columnIndex];

                let rows = $("#filterTable tbody tr").get();

                rows.sort(function (a, b) {
                    let A = $(a).children("td").eq(columnIndex).text().toLowerCase();
                    let B = $(b).children("td").eq(columnIndex).text().toLowerCase();

                    // numeric check
                    if ($.isNumeric(A) && $.isNumeric(B)) {
                        return asc ? A - B : B - A;
                    } else {
                        return asc ? A.localeCompare(B) : B.localeCompare(A);
                    }
                });

                $.each(rows, function (index, row) {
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
    document.addEventListener("DOMContentLoaded", function () {

        const districtFilter = document.getElementById("districtFilter");

        if (!districtFilter) return;

        districtFilter.addEventListener("change", function () {

            const selectedDistrict = this.value;
            const rows = document.querySelectorAll("#filterTable tbody tr");

            rows.forEach(row => {

                const rowDistrict = row.getAttribute("data-district");

                // If "All Districts" selected
                if (!selectedDistrict) {
                    row.style.display = "";
                }
                else if (rowDistrict === selectedDistrict) {
                    row.style.display = "";
                }
                else {
                    row.style.display = "none";
                }

            });

        });

    });
</script>