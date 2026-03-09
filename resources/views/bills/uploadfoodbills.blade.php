@extends('layouts.app')

@section('title', 'Food Bills')
@section('page-title', 'Upload | Food Bills')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Upload Food Bills
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Upload food bills of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Food Bill Details
                </h3>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('bills.viewfoodbills') }}">
                        <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-list"> </i> View Food Bills
                        </button>
                    </a>
                </div>
            </div>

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
                    <form method="POST" action="{{ route('bills.storefoodbills') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            @if(Auth::user()->role_id == 3)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        District
                                    </label>

                                    <input type="text" value="{{ $district->DSM_DSNM ?? 'N/A' }}" disabled
                                        class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed p-2">

                                    <input type="hidden" name="district" value="{{ $district->DSM_DSCD ?? '' }}">
                                </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Training Date
                                </label>

                                <input type="date" id="training_date" name="training_date" readonly class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm
                                                        cursor-not-allowed p-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Total Members <span class="text-red-500">*</span>
                                </label>

                                <input type="number"
                                    id="total_members"
                                    name="members"
                                    min="1"
                                    max="45"
                                    class="border p-2 rounded w-full border-gray-300"
                                    placeholder="Enter total members"
                                    required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Amount Per Member (₹) <span class="text-red-500">*</span>
                                </label>

                                <input type="number"
                                    id="amount_per_person"
                                    name="amount_per_person"
                                    min="1"
                                    class="border p-2 rounded w-full border-gray-300"
                                    placeholder="Enter amount per member"
                                    required>

                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Total Amount (₹)
                                </label>

                                <input type="number"
                                    id="total_amount"
                                    name="amount"
                                    readonly
                                    class="border p-2 rounded w-full bg-gray-100 cursor-not-allowed">

                                <p class="text-xs text-gray-500 m-2">Auto calculated based on training members</p>
                            </div> 
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Food Bill (PDF) <span class="text-red-500">*</span>
                                </label>

                                <input type="file" name="food_bill" accept=".pdf" required
                                    class="w-full rounded-md border-gray-300 p-2 border p-2 rounded w-full">

                            </div>
                            <div>
                                <div class="bg-gray-50 border rounded-lg p-2 text-sm text-gray-700">

                                    <h4 class="font-semibold mb-2 text-center text-gray-800">Training Members Summary</h4>

                                    <div class="grid grid-cols-5 gap-4 text-center">

                                        <div>
                                            <span class="font-medium text-indigo-600">{{ $coordinatorCount }}</span>
                                            <p class="text-xs text-gray-500">Coordinators</p>
                                        </div>

                                        <div>
                                            <span class="font-medium text-indigo-600">{{ $trainerCount }}</span>
                                            <p class="text-xs text-gray-500">Trainers</p>
                                        </div>
                                        <div>
                                            <span class="font-medium text-indigo-600">1</span>
                                            <p class="text-xs text-gray-500">DLC</p>
                                        </div>

                                        <div>
                                            <span class="font-medium text-indigo-600">{{ $participantCount }}</span>
                                            <p class="text-xs text-gray-500">Participants</p>
                                        </div>

                                        <div>
                                            <span class="font-medium text-indigo-600" id="buffer_count">0</span>
                                            <p class="text-xs text-gray-500">Buffer</p>
                                        </div>

                                    </div>

                                   <div class="mt-3 text-xs text-gray-500 text-center">
                                        <b>Amount:</b> ₹<span id="amount_per_head_display">0</span>
                                        × <span id="member_display">0</span>
                                        = ₹<span id="total_display">0</span>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <div class="border-t my-8"></div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md
                                                       hover:bg-green-700 transition">
                                <i class="fas fa-upload mr-1"></i>
                                Submit Food Bill
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
@endsection
<script>
    //for sucess and error message auto hide after 6 seconds
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(() => {
            document.querySelectorAll('.bg-green-50, .bg-red-50, .bg-yellow-50')
                .forEach(el => el.remove());
        }, 6000);
    });
</script>

<script>
    //for fetching training date based on district selection and for role 3 auto fetching on page load
    document.addEventListener('DOMContentLoaded', function () {

        const districtSelect = document.getElementById('district');
        const trainingDateInput = document.getElementById('training_date');

        function loadTrainingDate(districtCode) {
            if (!districtCode) {
                trainingDateInput.value = '';
                return;
            }

            fetch(`/district-training-date/${districtCode}`)
                .then(response => response.json())
                .then(data => {
                    trainingDateInput.value = data.training_date ?? '';
                })
                .catch(() => {
                    trainingDateInput.value = '';
                });
        }

        if (districtSelect) {
            districtSelect.addEventListener('change', function () {
                loadTrainingDate(this.value);
            });
        }

        @if(Auth::user()->role_id == 3 && $district)
            loadTrainingDate('{{ $district->DSM_DSCD }}');
        @endif
});
</script>
<script>

   document.addEventListener("DOMContentLoaded", function(){

    const memberInput = document.getElementById('total_members');
    const amountInput = document.getElementById('amount_per_person');
    const totalInput = document.getElementById('total_amount');

    const amountHeadDisplay = document.getElementById('amount_per_head_display');
    const totalDisplay = document.getElementById('total_display');
    const memberDisplay = document.getElementById('member_display');
    const bufferDisplay = document.getElementById('buffer_count');

    const coordinator = {{ $coordinatorCount }};
    const trainer = {{ $trainerCount }};
    const participant = {{ $participantCount }};
    const dlc = 1;

    const fixedMembers = coordinator + trainer + participant + dlc;

    function calculateTotal(){

        let members = parseFloat(memberInput.value) || 0;
        let amount = parseFloat(amountInput.value) || 0;

        let total = members * amount;

        totalInput.value = total;

        amountHeadDisplay.innerText = amount;
        totalDisplay.innerText = total;
        memberDisplay.innerText = members;

        let buffer = members - fixedMembers;

        bufferDisplay.innerText = buffer >= 0 ? buffer : 0;

    }

    memberInput.addEventListener('input', calculateTotal);
    amountInput.addEventListener('input', calculateTotal);

});
</script>