@extends('layouts.app')

@section('title', 'Feedback Video')
@section('page-title', 'View | Feedback Video')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                View Feedback Video
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View feedback videos of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Feedback Video Uploads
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
                                    <th class="px-4 py-3">Designation</th>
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
                                        <td class="px-4 py-3">
                                            {{ $upload->description ?? 'N/A' }}
                                        </td>

                                        @php
                                            $fileName = null;
                                            $filePath = null;

                                            if (is_array($upload->file_name) && count($upload->file_name) > 0) {
                                                $fileName = $upload->file_name[0];
                                            } elseif (!is_array($upload->file_name)) {
                                                $fileName = $upload->file_name;
                                            }

                                            if (is_array($upload->onedrive_path) && count($upload->onedrive_path) > 0) {
                                                $filePath = $upload->onedrive_path[0];
                                            } elseif (!is_array($upload->onedrive_path)) {
                                                $filePath = $upload->onedrive_path;
                                            }
                                        @endphp
                                        @if(Auth::user()->role_id == 3)
                                            <td class="px-4 py-3 text-center">
                                                <div class="flex justify-center gap-2">
                                                    {{-- View --}}
                                                    <a href="{{ route('preview.files', [
                                                        'path' => $filePath,
                                                        'filename' => pathinfo($fileName, PATHINFO_FILENAME)
                                                    ]) }}"
                                                    target="_blank"
                                                    class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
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
                                                    <a href="{{ route('preview.files', [
                                                            'path' => $filePath,
                                                            'filename' => pathinfo($fileName, PATHINFO_FILENAME)
                                                        ]) }}"
                                                        target="_blank"
                                                        class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                            No feedback videos uploaded yet.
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
    <!-- Edit Feedback Modal -->
    <div id="editModal"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

        <div class="bg-white rounded-lg w-full max-w-md shadow-lg">
            <!-- Header -->
            <div class="flex justify-between items-center px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-700">
                    Edit Feedback Video
                </h3>
                <button onclick="closeEditModal()" class="text-gray-500 hover:text-gray-700">
                    ✕
                </button>
            </div>

            <!-- Form -->
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="px-6 py-4 space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Description <span class="text-red-500">*</span>
                        </label>

                        <textarea name="description"
                            id="editDescription"
                            rows="3"
                            required
                            placeholder="Enter Name, Designation, Office and Department"
                            class="w-full border-gray-300 rounded p-2"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                             Replace Video (Optional)
                        </label>
                        <input type="file"
                            name="feedback_video_file"
                            accept="video/*"
                            class="w-full border-gray-300 rounded p-2">
                        <p class="text-xs text-gray-500 mt-1">
                            Only video allowed. Max size 100MB.
                        </p>
                        <p class="text-xs text-blue-500 mt-1">
                            Leave empty if you don't want to replace video.
                        </p>
                    </div>

                </div>

                <!-- Footer -->
                <div class="px-6 py-4 border-t flex justify-end gap-2">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Cancel
                    </button>

                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Update File
                    </button>
                </div>
            </form>
        </div>
    </div>


@endsection
<script>
    function openEditModal(id) {

        fetch(`/feedbackvideo/${id}/edit`)
            .then(res => res.json())
            .then(data => {

                document.getElementById('editDescription').value = data.description ?? '';

                let form = document.getElementById('editForm');
                form.action = `/feedbackvideo/${id}/update`;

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