@extends('layouts.app')

@section('title', 'Analytics')
@section('page-title', 'Analytics | Rating')
@section('content')

    <div class="h-full p-6">

        {{-- Page Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-semibold text-gray-800">
                Participants Rating
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Feedback and survey rating of participants of District AI training programs
            </p>
        </div>


        {{-- Main Content Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 h-[calc(100%-80px)] flex flex-col">

            {{-- Card Header --}}
            <div class="px-6 py-4 border-b flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-700">
                    Participants rating
                </h3>

                @if (Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)
                    <div class="flex items-center gap-3">
                        <div class="relative w-64">
                            <form method="GET" action="{{ route('officials.rating') }}">
                                <select name="district"
                                    onchange="this.form.submit()"
                                    class="w-full appearance-none bg-white/70 backdrop-blur-md border border-gray-300 
                                        rounded-xl px-4 py-2 pr-10
                                        focus:outline-none focus:ring-2 focus:ring-indigo-500 
                                        focus:border-indigo-500 transition duration-200">

                                    <option value="">Select Districts</option>

                                    @foreach ($districts as $district)
                                        <option value="{{ $district->DSM_DSCD }}"
                                            {{ request('district') == $district->DSM_DSCD ? 'selected' : '' }}>
                                            {{ $district->DSM_DSNM }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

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

                    @if((Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5) && !request('district'))
                        <div id="selectDistrictMessage" class="text-center py-10 text-gray-500 font-medium">
                            Please select a district to view officials.
                        </div>
                    @endif

                    <div id="officialTableWrapper" class="overflow-x-auto bg-white rounded-lg border border-gray-200
                            @if((Auth::user()->role_id == 1 || Auth::user()->role_id == 2 || Auth::user()->role_id == 5)&& !request('district'))
                                hidden
                            @endif">
                        <table id="filterTable" class="min-w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">Sno</th>
                                    <th class="px-4 py-3">District</th>
                                    <th class="px-4 py-3">Official's Name</th>
                                    <th class="px-4 py-3">Designation</th>
                                    <th class="px-4 py-3">Department</th>
                                    <th class="p-2 text-center">Feedback Rating</th>
                                    <th class="p-2 text-center">Survey Rating</th>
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

                                        <td class="p-2 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('ratings.feedback.form', [
                                                        'official' => $official->id,
                                                        'district' => request('district')
                                                    ]) }}"
                                                    class="p-2 bg-blue-500 text-white rounded hover:bg-blue-600 inline-block">
                                                    <i class="fas fa-star"></i>
                                                </a>
                                               @if($official->feedbackRating)
                                                    <span class="w-3 h-3 rounded-full bg-green-500" title="Feedback Submitted"></span>
                                                @else
                                                    <span class="w-3 h-3 rounded-full bg-red-500" title="Feedback Not Submitted"></span>
                                                @endif

                                            </div>
                                        </td>
                                        <td class="p-2 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('ratings.survey.form', [
                                                        'official' => $official->id,
                                                        'district' => request('district')
                                                    ]) }}"
                                                    class="p-2 bg-green-500 text-white rounded hover:bg-green-600 inline-block">
                                                    <i class="fas fa-poll"></i>
                                                </a>
                                                @if($official->surveyResponse)
                                                    <span class="w-3 h-3 rounded-full bg-green-500" title="Survey Submitted"></span>
                                                @else
                                                    <span class="w-3 h-3 rounded-full bg-red-500" title="Survey Not Submitted"></span>
                                                @endif

                                            </div>
                                        </td>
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

@endsection