@extends('layouts.app')

@section('title', 'Participant')
@section('page-title', 'Import | Participant')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="px-3 mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Import Participants
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Import participant details for District AI training programs
                </p>
            </div>
            <div>
                {{-- <p class="text-sm font-medium opacity-80 badge bg-red-500 text-gray-900 mt-2 inline-block p-2 rounded-xl">
                    Max Participants: {{ $district->participant_count }}
                </p> --}}
            </div>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Participant Details
                </h3>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ asset('assets/excelImport/Officials_Bulk_Upload_Sample.xlsx') }}">
                        <button class="px-4 py-2 text-sm bg-purple-600 text-white rounded hover:bg-purple-700">
                            <i class="fas fa-download"> </i> Excel Sample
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
                    <form action="{{ route('official.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="dist_id" value="{{ $district->DSM_DSCD ?? '' }}">

                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-1">
                                Upload Excel File
                            </label>
                            <input type="file" name="excel_file" required
                                class="border rounded p-2 w-full">
                        </div>

                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            <i class="fas fa-file-excel mr-1"></i>
                            Import Participants
                        </button>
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