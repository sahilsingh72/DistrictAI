@extends('layouts.app')

@section('title', 'Food Bills')
@section('page-title', 'View | Food Bills')
@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <div class="max-w-8xl mx-auto p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                View Food Bills
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                View food bills of District AI training programs
            </p>
        </div>
        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Food Bills Uploads
                </h3>
            </div>
            
            @if(in_array(Auth::user()->role_id, [2, 5]))
                <div class="px-6 py-4 border-b">

                    <form method="GET"
                        action="{{ route('bills.viewfoodbills') }}"
                        class="w-full flex flex-col md:flex-row items-center gap-4">

                        {{-- District Filter --}}
                        <div class="w-full md:w-1/3">
                            <select name="district_id"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="">-- All Districts --</option>
                                @foreach($districts as $d)
                                    <option value="{{ $d->DSM_DSCD }}"
                                        {{ request('district_id') == $d->DSM_DSCD ? 'selected' : '' }}>
                                        {{ $d->DSM_DSNM }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status Filter --}}
                        <div class="w-full md:w-1/3">
                            <select name="status"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                                <option value="">-- All Status --</option>
                                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                                <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        {{-- Buttons --}}
                        <div class="w-full md:w-1/3 flex gap-3">
                            <button type="submit"
                                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
                                Filter
                            </button>

                            <a href="{{ route('bills.viewfoodbills') }}"
                            class="w-full text-center bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition">
                                Reset
                            </a>
                        </div>

                    </form>

                </div>
            @endif

            <div class="flex-1 overflow-y-auto p-6">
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
                    <table id="filterTable" class="min-w-full border border-gray-200">
                        <thead class="bg-gray-300 text-left">
                            <tr>
                                <th class="border border-gray-400"></th>
                                <th class="px-4 py-3 border border-gray-400">District</th>
                                <th class="px-4 py-3 border border-gray-400">Training Date</th>
                                <th class="px-4 py-3 border border-gray-400">Total Amount (₹)</th>
                                <th class="px-4 py-3 border border-gray-400">Bill</th>
                                <th class="px-4 py-3 border border-gray-400">Status</th>
                                @if (in_array(Auth::user()->role_id, [3, 5]))
                                    <th class="px-4 py-3 border border-gray-400">Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($groupedBills as $districtId => $districtBills)

                                @php
                                    $district = $districtBills->first()->district;
                                    $totalAmount = $districtBills->sum('amount');
                                    $collapseId = 'district_' . $districtId;
                                @endphp

                                {{-- DISTRICT HEADER ROW --}}
                                <tr class="bg-gray-100 font-semibold cursor-pointer"
                                    onclick="toggleDistrict('{{ $collapseId }}')">

                                    <td class="text-center border border-gray-300">
                                        <i class="fas fa-chevron-down" id="icon-{{ $collapseId }}"></i>
                                    </td>

                                    <td class="px-4 py-3 border border-gray-300">
                                        {{ $district->DSM_DSNM ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        {{ $districtBills->first() ? \Carbon\Carbon::parse($districtBills->first()->training_date)->format('d M Y') : 'N/A' }}

                                    <td class="px-4 py-3 text-green-700 border border-gray-300">
                                        ₹{{ number_format($totalAmount, 2) }}
                                    </td>

                                    <td class="px-4 py-3 border border-gray-300">
                                        <span class="bg-[#17A2B8] text-white px-2 py-1 rounded text-xs">
                                            {{ $districtBills->count() }} Bills
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 border border-gray-300">
                                        @php
                                            $statuses = $districtBills->pluck('status')->unique();
                                        @endphp
                                        @if ($statuses->count() === 1)
                                            @if ($statuses->first() == 'Pending')
                                                <span
                                                    class="bg-yellow-500 text-black font-medium px-2 py-1 rounded text-xs">All
                                                    Pending</span>
                                            @elseif($statuses->first() == 'Approved')
                                                <span
                                                    class="bg-green-500 text-black font-medium px-2 py-1 rounded text-xs">All
                                                    Approved</span>
                                            @else
                                                <span
                                                    class="bg-red-500 text-black font-medium px-2 py-1 rounded text-xs">All
                                                    Rejected</span>
                                            @endif
                                        @else
                                            <span class="bg-gray-500 text-black font-medium px-2 py-1 rounded text-xs">Mixed
                                                Statuses</span>
                                        @endif
                                    </td>
                                    @if (in_array(Auth::user()->role_id, [3, 5]))
                                        <td class="px-4 py-3 border border-gray-300"><i class="fas fa-folder-open"></i></td>
                                    @endif
                                </tr>
                                {{-- PROGRESS ROW --}}
                                <tr class="bg-white {{ $collapseId }} hidden border border-gray-300">
                                    <td colspan="100%" class="px-4 py-3 border border-gray-300">
                                        @php
                                            $progress = $districtProgress[$districtId] ?? [];
                                            $participantsCount = $progress['participants_count'] ?? 0;
                                            $feedbackRatingCount = $progress['feedback_rating_count'] ?? 0;
                                            $surveyRatingCount = $progress['survey_rating_count'] ?? 0;

                                            $feedbackRatingDone = $participantsCount > 0 && $feedbackRatingCount == $participantsCount;
                                            $surveyRatingDone = $participantsCount > 0 && $surveyRatingCount == $participantsCount;

                                            $steps = [
                                                'Training Attendance' => $progress['attendance'] ?? false,
                                                'Training Photos' => $progress['photos'] ?? false,
                                                'Training Video' => $progress['video'] ?? false,
                                                'Training Feedback' => $progress['feedback'] ?? false,
                                                'Feedback Rating' => $feedbackRatingDone,
                                                'Training Survey' => $progress['survey'] ?? false,
                                                'Survey Rating' => $surveyRatingDone,
                                                'Video Feedback' => $progress['video_feedback'] ?? false,
                                                'Completion Certificate' => $progress['certificate'] ?? false,
                                            ];

                                            $allCompleted = collect($steps)->every(fn($v) => $v === true);
                                            $completed = collect($steps)->filter()->count();
                                            $total = count($steps);
                                            $percent = ($completed / $total) * 100;
                                        @endphp

                                        <!-- Progress Bar -->
                                        <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                                            <div class="h-3 bg-green-600" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <small class="text-muted">
                                            {{ $completed }} / {{ $total }} steps completed
                                        </small>
                                        <!-- Step Icons -->
                                        <div class="flex justify-between text-sm mt-2">
                                            @foreach ($steps as $label => $done)
                                                @php
                                                    $isRating = in_array($label, ['Feedback Rating', 'Survey Rating']);

                                                    $map = [
                                                        'Training Attendance' => 'training_attendance',
                                                        'Training Photos' => 'training_photo',
                                                        'Training Video' => 'training_video',
                                                        'Training Feedback' => 'training_feedback',
                                                        'Training Survey' => 'training_survey',
                                                        'Video Feedback' => 'video_feedback',
                                                        'Completion Certificate' => 'training_completion_certificate',
                                                    ];
                                                    $type = $map[$label] ?? null;
                                                @endphp
                                                <div class="flex flex-col items-center gap-1">

                                                    @if ($done)
                                                        <i class="fas fa-check-circle text-green-600 text-lg"></i>
                                                    @else
                                                        <i class="fas fa-clock text-gray-400 text-lg"></i>
                                                    @endif

                                                    @if ($isRating)

                                                        <a href="{{ route('officials.rating', ['district' => $districtId]) }}"
                                                        class="{{ $done ? 'text-green-700' : 'text-gray-500' }} hover:underline text-sm">
                                                            {{ $label }}
                                                        </a>

                                                        <span class="text-xs text-gray-500">
                                                            @if($label == 'Feedback Rating')
                                                                ({{ $feedbackRatingCount }} / {{ $participantsCount }})
                                                            @else
                                                                ({{ $surveyRatingCount }} / {{ $participantsCount }})
                                                            @endif
                                                        </span>

                                                    @else

                                                        <div class="flex items-center gap-1 cursor-pointer"
                                                            onclick="loadUploads({{ $districtId }}, '{{ $type }}', '{{ $label }}')">

                                                            <span class="{{ $done ? 'text-green-700' : 'text-gray-500' }} text-sm">
                                                                {{ $label }}
                                                            </span>
                                                        </div>

                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>

                            {{-- CHILD BILL ROWS --}}
                            @foreach ($districtBills as $index => $bill)
                                <tr class="bg-white {{ $collapseId }} hidden">
                                    <td class="px-2 py-3 border border-gray-300 text-center font-medium">
                                        {{ $index + 1 }}</td>
                                    <td colspan="2" class="px-4 py-3 border border-gray-300">

                                        <strong class="text-sm text-gray-800">{{ $bill->bill_type }}</strong>
                                        <strong class="text-ml text-indigo-600">|</strong>

                                        <small class="text-gray-800">
                                            Applied on:
                                            {{ \Carbon\Carbon::parse($bill->created_at)->format('d-m-Y') }}
                                        </small>

                                        {{-- Training Member Summary --}}
                                        <div class="mt-1 p-1">

                                            <div class="grid grid-cols-5 text-center text-xs">
                                                @php
                                                    $members = $districtMembers[$districtId] ?? [];
                                                    $buffer = $bill->member - ($members['fixedMembers'] ?? 0);
                                                @endphp
                                                <div class="">
                                                    <div class="text-gray-500">Coordinators</div>
                                                    <div class="text-indigo-600 font-semibold">
                                                        {{ $members['coordinators'] ?? 0 }}
                                                    </div>
                                                </div>

                                                <div class="">
                                                    <div class="text-gray-500">Trainers</div>
                                                    <div class="text-indigo-600 font-semibold">
                                                        {{ $members['trainers'] ?? 0 }}
                                                    </div>
                                                </div>

                                                <div class="">
                                                    <div class="text-gray-500">DLC</div>
                                                    <div class="text-indigo-600 font-semibold">
                                                        1
                                                    </div>
                                                </div>

                                                <div class="">
                                                    <div class="text-gray-500">Participants</div>
                                                    <div class="text-indigo-600 font-semibold">
                                                        {{ $members['participants'] ?? 0 }}
                                                    </div>
                                                </div>

                                                <div class="">
                                                    <div class="text-gray-500">Buffer</div>
                                                    <div class="text-indigo-600 font-semibold">
                                                        {{ $buffer > 0 ? $buffer : 0 }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 border border-gray-300">
                                    <div class="mt-2 text-center text-xs text-gray-600">
                                            ₹{{ $bill->amount_per_person }}
                                            × {{ $bill->member }}<br>
                                            =<span class="font-semibold text-green-700"> ₹{{ number_format($bill->amount,2) }}</span>
                                        </div>
                                    </td>


                                    <td class="px-4 py-3 border border-gray-300">
                                        @if ($bill->bill_url)
                                            <a href="{{ route('preview.files', [
                                                            'path' => $bill->bill_path,
                                                            'filename' => pathinfo($bill->file_name, PATHINFO_FILENAME)
                                                        ]) }}" target="_blank"
                                                class="px-3 py-1 text-xs bg-blue-600 text-white rounded hover:bg-blue-700">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td class="px-4 pr-3 border border-gray-300">
                                        @if ($bill->status == 'Pending')
                                            <span class="bg-yellow-500 px-2 rounded text-xs font-medium">Pending</span>
                                        @elseif($bill->status == 'Approved')
                                            <span class="bg-green-500 px-2 rounded text-xs font-medium">Approved</span>
                                        @elseif($bill->status == 'Rejected')
                                            <span class="bg-red-500 px-2 rounded text-xs font-medium">Rejected</span>
                                        @endif
                                        @if ($bill->status_updated_by)
                                            <br>
                                            <small class="text-muted">
                                                Updated by: {{ optional($bill->statusUpdatedByUser)->name }}
                                                <br>
                                                Remarks: {{ $bill->remarks }} <br>
                                            </small>
                                        @endif
                                    </td>
                                    @if (in_array(Auth::user()->role_id, [3]))
                                        <td class="px-4 pr-3 border border-gray-300">
                                            @if ($bill->status !== 'Approved')
                                                {{-- Edit allowed for Pending & Rejected --}}
                                                <button class="btn btn-sm btn-warning mt-1 p-2"
                                                    onclick="openEditModal(
                                                        {{ $bill->id }},
                                                        '{{ $bill->member }}',
                                                        '{{ $bill->amount_per_person }}'
                                                    )" title="Edit Bill">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger mt-1 p-2"
                                                    onclick="if(confirm('Are you sure you want to delete this record?')) { window.location='{{ route('camp.expense.delete', $bill->id) }}' }"
                                                    title="Delete Bill">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @else
                                                {{-- Edit disabled when Approved --}}
                                                <button class="btn btn-sm btn-secondary mt-1" title="Approved bills cannot be edited"
                                                    disabled>
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger mt-1"
                                                    onclick="if(confirm('Are you sure you want to delete this record?')) { window.location='{{ route('camp.expense.delete', $bill->id) }}' }"
                                                    title="Approved bills cannot be deleted" disabled>
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            @endif

                                        </td>
                                    @elseif (in_array(Auth::user()->role_id, [5]))
                                        <td class="px-4 pr-3 border border-gray-300">
                                            @if ($bill->status == 'Pending')
                                                <form method="POST" action="{{ route('camp.expense.approve', $bill->id) }}"
                                                    class="inline">
                                                    @csrf
                                                    @if ($allCompleted)
                                                        <button type="submit" class="btn btn-sm btn-success mt-1" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-secondary mt-1" disabled
                                                            title="Complete all uploads before approval">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    @endif

                                                </form>
                                                <button class="btn btn-danger btn-sm mt-1" data-bs-toggle="modal"
                                                    data-bs-target="#rejectModal{{ $bill->id }}" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            @else
                                                {{-- SHOW REVERT BUTTON WHEN APPROVED OR REJECTED- --}}
                                                <form action="{{ route('camp.expense.revert', $bill->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-warning btn-sm mt-1" title="Revert">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>

                                        {{-- reject modal --}}
                                        <div class="modal fade" id="rejectModal{{ $bill->id }}">
                                            <div class="modal-dialog">
                                                <form action="{{ route('camp.expense.reject', $bill->id) }}" method="POST">
                                                    @csrf

                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title">Reject Expense Bill</h5>
                                                        </div>

                                                        <div class="modal-body">
                                                            <label>Remarks (Reason for Rejection)</label>
                                                            <textarea name="remarks" class="form-control" required></textarea>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button class="btn btn-danger">Reject</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </tr>
                            @endforeach

                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-500">
                                        No food bills uploaded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
                <div class="modal fade" id="uploadViewerModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="uploadViewerTitle"></h5>
                                <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                            </div>

                            <div class="modal-body">
                                <div id="uploadList" class="list-group"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg w-full max-w-md p-6">

        <h3 class="text-lg font-semibold mb-4">Edit Food Bill</h3>

        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm mb-1">Total Members</label>
                <input type="number"
                       name="member"
                       id="edit_members"
                       min="1"
                       max="45"
                       class="w-full border rounded p-2"
                       required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Amount Per Person (₹)</label>
                <input type="number"
                       name="amount_per_person"
                       id="edit_amount_per_person"
                       min="1"
                       class="w-full border rounded p-2"
                       required>
            </div>
            <div class="mb-4">
                <label class="block text-sm mb-1">Total Amount</label>
                <input type="number"
                       id="edit_total_amount"
                       readonly
                       class="w-full border rounded p-2 bg-gray-100">
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-1">Replace PDF (optional)</label>
                <input type="file" name="bill_file"
                       class="w-full border rounded p-2"
                       accept="application/pdf">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-500 text-white rounded">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>


@endsection

<script>
    function openEditModal(id, members, amountPerPerson) {

        document.getElementById('edit_members').value = members;
        document.getElementById('edit_amount_per_person').value = amountPerPerson;

        calculateEditTotal();

        document.getElementById('editForm').action = `/food-bills/${id}`;

        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('editModal').classList.add('flex');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.getElementById('editModal').classList.remove('flex');
    }

    document.addEventListener("DOMContentLoaded", function () {

        const memberInput = document.getElementById('edit_members');
        const amountInput = document.getElementById('edit_amount_per_person');
        const totalInput = document.getElementById('edit_total_amount');

        function calculateEditTotal() {

            let members = parseFloat(memberInput.value) || 0;
            let amount = parseFloat(amountInput.value) || 0;

            totalInput.value = members * amount;
        }

        memberInput.addEventListener('input', calculateEditTotal);
        amountInput.addEventListener('input', calculateEditTotal);

        window.calculateEditTotal = calculateEditTotal; // expose globally
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    function toggleDistrict(id) {

        let rows = document.querySelectorAll("." + id);
        let icon = document.getElementById("icon-" + id);

        rows.forEach(row => {
            row.classList.toggle("hidden");
        });

        icon.classList.toggle("fa-chevron-down");
        icon.classList.toggle("fa-chevron-up");
    }
</script>
    <script>
        function loadUploads(districtId, type, title) {

            let url = `/district_${districtId}-uploads-${type}`;

            fetch(url)
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Request failed');
                    }
                    return res.json();
                })
                .then(files => {

                    document.getElementById('uploadViewerTitle').innerText = title;
                    const list = document.getElementById('uploadList');
                    list.innerHTML = '';

                    if (!files.length) {
                        list.innerHTML = `<div class="text-muted">No files uploaded</div>`;
                        var modal = new bootstrap.Modal(document.getElementById('uploadViewerModal'));
                        modal.show();

                        return;
                    }

                    files.forEach(file => {

                        list.innerHTML += `
                            <a href="/preview-files?path=${encodeURIComponent(file.file_path)}"
                                target="_blank"
                                class="list-group-item list-group-item-action">
                                <i class="fas fa-eye mr-2 text-primary"></i>
                                Uploaded on ${new Date(file.created_at).toLocaleDateString()}
                            </a>
                        `;
                    });

                    var modal = new bootstrap.Modal(document.getElementById('uploadViewerModal'));
                        modal.show();
                })
                .catch(err => {
                    console.error(err);
                    alert('Unable to load uploads');
                });

        }
    </script>