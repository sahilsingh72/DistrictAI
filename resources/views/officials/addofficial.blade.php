@extends('layouts.app')

@section('title', 'Participants')
@section('page-title', 'Add | Participants')
@section('content')

    <div class="max-w-8xl mx-auto p-6">

        {{-- Page Header --}}
        <div class="px-3 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Add Participants
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Add new participant details for District AI training programs
                </p>
            </div>
            <div>
                {{-- <p class="text-sm font-medium opacity-80 badge bg-red-500 text-gray-900 mt-2 inline-block p-2 rounded-xl">
                    Max Participants: {{ $district->participant_count }}
                </p> --}}
            </div>
        </div>

        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Participants Details
                </h3>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('official.import.page') }}">
                        <button class="px-4 py-2 text-sm bg-green-600 text-white rounded hover:bg-green-700">
                            <i class="fas fa-file-excel"> </i> Import Participants
                        </button>
                    </a>
                    <a href="{{ route('official.view') }}">
                        <button class="px-4 py-2 text-sm bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            <i class="fas fa-list"> </i> View Participants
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
                    <form method="POST" action="{{ route('official.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- District --}}
                            {{-- <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    District
                                </label>
                                <input type="text" value="{{ $district->DSM_DSNM ?? 'N/A' }}" disabled
                                    class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm cursor-not-allowed p-2">
                            </div> --}}
                            <input type="hidden" name="dist_id" value="{{ $district->DSM_DSCD ?? '' }}">

                            {{-- Official Name --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Participant's Name
                                </label>
                                <input type="text" name="official_name" placeholder="Enter full name (e.g. Rahul Kumar)"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            {{--Designation --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Designation
                                </label>
                                <input type="text" name="designation" placeholder="Enter designation" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>

                            {{--Department --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Office/Department
                                </label>
                                <input type="text" name="department" placeholder="Enter office/department name" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>
                            {{-- Email --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Email ID
                                </label>
                                <input type="email" name="email" placeholder="Enter email address" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Mobile Number
                                </label>
                                <input type="text" name="phone" placeholder="Enter 10-digit mobile number" maxlength="10"
                                    pattern="[6-9]{1}[0-9]{9}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm p-2">
                            </div>
                        </div>


                        {{-- Divider --}}
                        <div class="border-t my-8"></div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md
                                                       hover:bg-green-700 transition">
                                <i class="fas fa-user-plus mr-1"></i>
                                Save Participant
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
    document.addEventListener('DOMContentLoaded', function () {

        const numberFields = document.querySelectorAll('input[name="phone"]');

        numberFields.forEach(field => {
            field.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });

    });
</script>