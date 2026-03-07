@extends('layouts.app')

@section('title', 'District Details')
@section('page-title', 'District | Details')

@section('content')

    <div class="p-6">

        <div class="px-6 py-4 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    {{ $district->DSM_DSNM }} - Training Details
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Complete upload evidence for AI Training Program
                </p>
            </div>
            <p class="text-sm font-medium opacity-80 badge bg-yellow-300 text-yellow-600 mt-2 inline-block p-2 rounded-md">
                Training Date:
                {{ $district->DSM_training_date
        ? \Carbon\Carbon::parse($district->DSM_training_date)->format('d M Y')
        : 'Not Scheduled' }}
            </p>
        </div>

        @if(Auth::user()->role_id != 1)
            @if ($coordinators->count() > 0)
                <div class="bg-white rounded-xl shadow-xl border border-gray-200 p-6 mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2"><i
                                class="fas fa-user-tie text-indigo-600"></i>District Coordinators</h3>
                        <span class="text-xs bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full">
                            {{ $coordinators->count() }} Assigned
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($coordinators as $coordinator)
                            <div class="group relative bg-white border border-gray-200 
                                                        rounded-2xl p-6 shadow-md hover:shadow-xl 
                                                        transition duration-300 hover:-translate-y-1">

                                {{-- Glow Overlay --}}
                                <div class="absolute inset-0 bg-indigo-50 opacity-0 
                                                            group-hover:opacity-20 rounded-2xl transition">
                                </div>

                                <div class="relative z-10 flex flex-col items-center text-center">

                                    {{-- Profile Image --}}
                                    <div class="mb-4">
                                        @if($coordinator->photo)
                                            <img src="{{ asset('storage/' . $coordinator->photo) }}" class="w-20 h-20 rounded-full object-cover 
                                                                        border-4 border-white shadow-md mx-auto">
                                        @else
                                            <div class="w-20 h-20 rounded-full bg-indigo-200 
                                                                            flex items-center justify-center 
                                                                            text-indigo-700 font-bold text-2xl mx-auto">
                                                {{ strtoupper(substr($coordinator->coordinator_name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Name --}}
                                    <h4 class="text-lg font-semibold text-gray-800 break-words">
                                        {{ $coordinator->coordinator_name }}
                                    </h4>

                                    {{-- Qualification --}}
                                    <p class="text-sm text-gray-500 mb-4">
                                        {{ $coordinator->highest_qual }}
                                    </p>

                                    {{-- Divider --}}
                                    <div class="w-full border-t my-3"></div>

                                    {{-- Contact Info --}}
                                    <div class="w-full space-y-3 text-sm text-gray-600">

                                        <div class="flex items-center gap-2 justify-center">
                                            <i class="fas fa-envelope text-indigo-500"></i>
                                            <span class="truncate max-w-[180px]">
                                                {{ $coordinator->email }}
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-2 justify-center">
                                            <i class="fas fa-phone text-green-500"></i>
                                            <span>
                                                {{ $coordinator->phone }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>
                </div>
            @endif
        @endif

        {{-- Upload Progress Tracker --}}
        <div class="bg-white rounded-xl shadow-xl border p-6 mb-8">
            @php
                $types = [
                    'training_attendance' => [
                        'label' => 'Attendance',
                        'route' => route('attendance.uploadattendance')
                    ],
                    'training_photo' => [
                        'label' => 'Photos',
                        'route' => route('training_evidence.uploadtrainingphoto')
                    ],
                    'training_video' => [
                        'label' => 'Videos',
                        'route' => route('training_evidence.uploadtrainingvideo')
                    ],
                    'training_feedback' => [
                        'label' => 'Feedback PDF',
                        'route' => route('feedback.uploadfeedback')
                    ],
                    'feedback_video' => [
                        'label' => 'Feedback Video',
                        'route' => route('feedback.uploadfeedbackvideo')
                    ],
                    'training_survey' => [
                        'label' => 'Survey PDF',
                        'route' => route('survey.uploadsurvey')
                    ],
                    'training_completion_certificate' => [
                        'label' => 'Certificate',
                        'route' => route('training_evidence.uploadtrainingcompletion')
                    ],
                ];

                $total = count($types);
                $completed = 0;

                foreach ($types as $key => $value) {
                    if (isset($uploads[$key])) {
                        $completed++;
                    }
                }
                $percentage = ($completed / $total) * 100;
            @endphp

            <h3 class="text-lg font-semibold text-gray-700 mb-6 flex items-center gap-1 justify-center">
                Upload Completion Status
                <span class="text-sm font-medium opacity-80 text-blue-600">
                    @if($completed == $total)
                        (Completed)
                    @else
                        ({{ $completed }} of {{ $total }} Completed)
                    @endif
                </span>
            </h3>

            {{-- Progress Bar --}}
            <div class="w-full bg-gray-200 rounded-full h-3 mb-8">
                <div class="bg-green-500 h-3 rounded-full transition-all duration-500" style="width: {{ $percentage }}%">
                </div>
            </div>

            {{-- Status Row --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-7 gap-4">

                @foreach($types as $key => $data)
                    @php
                        $isUploaded = isset($uploads[$key]);
                    @endphp
                    <a @if(Auth::user()->role_id == 3) href="{{ $data['route'] }}" @endif
                        class="flex flex-col items-center text-center transition transform hover:scale-105">

                        {{-- Circle Icon --}}
                        <div class="w-12 h-12 flex items-center justify-center rounded-full
                                {{ $isUploaded ? 'bg-green-100 hover:bg-green-200' : 'bg-gray-200 hover:bg-gray-300' }}">

                            @if($isUploaded)
                                <i class="fas fa-check text-green-600 text-lg"></i>
                            @else
                                <i class="fas fa-times text-gray-400 text-lg"></i>
                            @endif

                        </div>

                        <p class="text-xs mt-2 font-medium
                                {{ $isUploaded ? 'text-green-700' : 'text-gray-400' }}">
                            {{ $data['label'] }}
                        </p>
                    </a>

                @endforeach
            </div>

        </div>

        {{-- PARTICIPANT RATING SECTION --}}
        @if(Auth::user()->role_id != 1)
            <div class="bg-white rounded-xl shadow-xl border p-6 mb-8">

                <h3 class="text-lg font-semibold text-gray-700 mb-6 text-center">
                    Participants Rating Status
                </h3>

                @php
                    $feedbackPercent = $participantsCount > 0 ? ($feedbackCount / $participantsCount) * 100 : 0;
                    $surveyPercent = $participantsCount > 0 ? ($surveyCount / $participantsCount) * 100 : 0;
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- Feedback Rating --}}
                    <a href="{{ route('officials.rating', ['district' => $district->DSM_DSCD]) }}" class="cursor-pointer">
                        <div class="border rounded-xl p-6 shadow-sm hover:shadow-md transition">
                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-semibold text-gray-700">
                                    Feedback Rating
                                </h4>
                                <span
                                    class="text-sm font-medium
                                            {{ $feedbackCount == $participantsCount && $participantsCount > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    ({{ $feedbackCount }} / {{ $participantsCount }})
                                </span>
                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-500 h-3 rounded-full transition-all duration-500"
                                    style="width: {{ $feedbackPercent }}%">
                                </div>
                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                {{ number_format($feedbackPercent, 0) }}% Completed
                            </p>
                        </div>
                    </a>

                    {{-- Survey Rating --}}
                    <a href="{{ route('officials.rating', ['district' => $district->DSM_DSCD]) }}" class="cursor-pointer">
                        <div class="border rounded-xl p-6 shadow-sm hover:shadow-md transition">

                            <div class="flex items-center justify-between mb-3">
                                <h4 class="font-semibold text-gray-700">
                                    Survey Rating
                                </h4>

                                <span
                                    class="text-sm font-medium
                                            {{ $surveyCount == $participantsCount && $participantsCount > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    ({{ $surveyCount }} / {{ $participantsCount }})
                                </span>
                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-green-500 h-3 rounded-full transition-all duration-500"
                                    style="width: {{ $surveyPercent }}%">
                                </div>
                            </div>

                            <p class="text-xs text-gray-500 mt-2">
                                {{ number_format($surveyPercent, 0) }}% Completed
                            </p>

                        </div>
                    </a>
                </div>
            </div>
        @endif

        {{-- District Confirmation Letter --}}
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-8 mb-8">

            <h3 class="text-xl font-semibold text-gray-800 mb-8 text-center flex items-center justify-center gap-2">
                District Confirmation Letter
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                {{-- VIEW LETTER --}}
                <div class="bg-gradient-to-br from-indigo-50 to-white border border-indigo-200 rounded-xl p-6 shadow-sm">

                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-semibold text-gray-700">Uploaded Confirmation Letter</h4>
                        @if($district->confirmation_path)
                            <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full">Uploaded</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-600 px-3 py-1 rounded-full">Not Uploaded</span>
                        @endif
                    </div>

                    @if($district->confirmation_path)
                        <div class="flex flex-col items-center py-6">
                            <div class="w-16 h-16 flex items-center justify-center bg-red-100 rounded-full mb-4">
                                <i class="fas fa-file-pdf text-red-600 text-2xl"></i>
                            </div>
                            <p class="text-sm text-gray-700 font-medium">Confirmation Letter</p>

                            <div class="flex gap-3 mt-4">

                                {{-- View Button --}}
                                <a href="{{ route('preview.files', [
                                        'path' => $district->confirmation_path,
                                        'filename' => 'confirmation_letter'
                                    ]) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">

                                    <i class="fas fa-eye"></i>
                                    View
                                </a>

                                {{-- Edit Button --}}
                                @if(Auth::user()->id == 35 || Auth::user()->id == 31)
                                    <button onclick="openReplaceModal()"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-yellow-500 text-white text-sm rounded-lg hover:bg-yellow-600">

                                        <i class="fas fa-edit"></i>
                                        Replace
                                    </button>
                                @endif

                            </div>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <i class="fas fa-file-circle-xmark text-4xl mb-2"></i>
                            <p>No confirmation letter uploaded</p>
                        </div>
                    @endif
                </div>

                {{-- UPLOAD LETTER --}}
                @if(Auth::user()->id == 35 || Auth::user()->id == 31)
                    <div class="bg-gradient-to-br from-green-50 to-white border border-green-200 rounded-xl p-6 shadow-sm">

                        <h4 class="font-semibold text-gray-700 mb-4">
                            Upload Confirmation Letter
                        </h4>

                        <form method="POST" action="{{ route('district.upload.confirmation') }}" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="district_id" value="{{ $district->DSM_DSCD }}">
                            <div class="border-2 border-dashed border-green-300 rounded-xl p-8 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 flex items-center justify-center bg-green-100 rounded-full mb-4">
                                        <i class="fas fa-upload text-green-600 text-2xl"></i>
                                    </div>
                                    <label class="cursor-pointer bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm">
                                        Choose PDF
                                        <input type="file" name="confirmation_file" accept="application/pdf" class="hidden" required>
                                    </label>
                                    <p class="text-xs text-gray-400 mt-3">
                                        Only PDF allowed
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 text-center">
                                <button type="submit"
                                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm">
                                    Upload Letter
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
        {{-- Replace Confirmation Letter Modal --}}
        <div id="replaceModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Replace Confirmation Letter
                    </h3>
                    <button onclick="closeReplaceModal()"
                        class="text-gray-500 hover:text-red-500">
                        ✕
                    </button>
                </div>

                <form action="{{ route('district.replace.confirmation') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="district_id" value="{{ $district->DSM_DSCD }}">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                        <p class="text-sm text-gray-600 mb-3">
                            Upload new confirmation letter
                        </p>
                        <input type="file"
                            name="confirmation_file"
                            accept="application/pdf"
                            required
                            class="block w-full text-sm text-gray-500">
                        <p class="text-xs text-gray-400 mt-2">
                            Only PDF allowed (Max 5MB)
                        </p>
                    </div>
                    <div class="mt-6 flex justify-end gap-3">
                        <button type="button"
                                onclick="closeReplaceModal()"
                                class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                            Cancel
                        </button>
                        <button type="submit"
                                class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Replace File
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Upload Sections --}}
        <div class="space-y-8">

            @php
                $types = [
                    'training_attendance' => 'Training Attendance',
                    'training_photo' => 'Training Photos',
                    'training_video' => 'Training Videos',
                    'training_feedback' => 'Training Feedback (PDF)',
                    'feedback_video' => 'Video Feedback',
                    'training_survey' => 'Training Survey (PDF)',
                    'training_completion_certificate' => 'Completion Certificate'
                ];
            @endphp

            @foreach($types as $key => $label)

                <div class="bg-white rounded-xl shadow-xl border">

                    <div class="px-6 py-4 border bg-gray-50 flex justify-between items-center">
                        <h4 class="font-semibold text-gray-700">{{ $label }}</h4>

                        <span
                            class="text-xs px-3 py-1 rounded-full
                                                {{ isset($uploads[$key]) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                            {{ isset($uploads[$key]) ? 'Uploaded' : 'Not Uploaded' }}
                        </span>
                    </div>

                    <div class="p-6">

                        @if(isset($uploads[$key]))

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                                @foreach($uploads[$key] as $upload)

                                    @php
                                        $paths = is_array($upload->onedrive_path) ? $upload->onedrive_path : [$upload->onedrive_path];
                                        $names = is_array($upload->file_name) ? $upload->file_name : [$upload->file_name];
                                    @endphp

                                    @foreach($paths as $index => $path)

                                            <div class="border rounded-lg p-4 hover:shadow-md transition">

                                                <p class="text-sm font-medium text-gray-700 truncate">
                                                    {{ $names[$index] ?? 'File' }}
                                                </p>

                                                <div class="mt-3">
                                                    <a href="{{ route('preview.files', [
                                            'path' => $path,
                                            'filename' => pathinfo($names[$index] ?? '', PATHINFO_FILENAME)
                                        ]) }}" target="_blank"
                                                        class="inline-block px-4 py-2 text-xs bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                                        View File
                                                    </a>
                                                </div>

                                                <p class="text-xs text-gray-400 mt-2">
                                                    Uploaded:
                                                    {{ $upload->created_at->format('d M Y, h:i A') }}
                                                </p>

                                            </div>

                                    @endforeach

                                @endforeach

                            </div>

                        @else
                            <p class="text-sm text-gray-400">
                                No uploads available.
                            </p>
                        @endif

                    </div>
                </div>

            @endforeach

        </div>

    </div>

@endsection
<script>

    function openReplaceModal(){
        document.getElementById('replaceModal').classList.remove('hidden');
    }

    function closeReplaceModal(){
        document.getElementById('replaceModal').classList.add('hidden');
    }

</script>