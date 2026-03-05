@extends('layouts.app')

@section('title', 'Feedback Rating')

@section('content')

    <div class="p-6 max-w-8xl mx-auto">

        <div class="flex items-center justify-between mb-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Feedback Rating of {{ $official->official_name }}
                    <span class="text-sm text-gray-500">
                        {{ $official->designation }}, {{ $official->department}} ({{ $official->district->DSM_DSNM }}).
                    </span>
                </h2>
                
                <p class="text-sm text-gray-500">
                    Please rate each statement from 1 (Poor) to 5 (Excellent)
                </p>
            </div>

            <a href="{{ route('officials.rating', [
                    'district' => request('district')
                ]) }}"
                class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition shadow-sm">
                Back
            </a>

        </div>

        @if(session('success'))
            <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-4 text-green-800">
                <div class="flex items-center justify-between">
                    <div>
                        <strong class="font-semibold">Success:</strong>
                        {{ session('success') }}
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-600 hover:text-green-800">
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
        <form action="{{ route('ratings.feedback.store') }}" method="POST" x-data>
            @csrf
            <input type="hidden" name="official_id" value="{{ $official->id }}">

            @php
                $sections = [

                    "A. Programme Content & Relevance" => [
                        1 => "The objectives of the training were clearly explained",
                        2 => "The training content was relevant to my day-to-day office work",
                        3 => "The topics covered were appropriate for district-level administration",
                        4 => "The balance between theory and practical sessions was appropriate",
                        5 => "The training enhanced my understanding of AI applications in governance",
                    ],

                    "B. Trainer & Delivery" => [
                        6 => "The trainer demonstrated strong subject knowledge",
                        7 => "The trainer explained concepts clearly and effectively",
                        8 => "Hands-on demonstrations and examples were useful",
                        9 => "Queries and doubts were addressed satisfactorily",
                        10 => "The overall delivery of the session was engaging",
                    ],

                    "C. Logistics & Overall Experience" => [
                        11 => "The training venue and facilities were adequate",
                        12 => "The duration and schedule of the programme were appropriate",
                        13 => "Training materials and resources were useful",
                        14 => "The programme met my expectations",
                        15 => "I would recommend similar AI training programmes for other officials",
                    ],

                    "D. Future Interest & Programme Continuation" => [
                        16 => "I am interested in attending higher-level advanced training programmes after this workshop",
                        17 => "I would like to participate in a Cyber Security training programme for government officials",
                        18 => "I am interested in advanced IT proficiency and digital skills programmes",
                        19 => "Capacity-building programmes improve government service delivery",
                        20 => "Advanced-level courses should be regularly conducted",
                    ],
                ];
            @endphp

            <div class="space-y-12">

                @foreach($sections as $sectionTitle => $questions)

                    {{-- Section Title --}}
                    <div class="card p-3">
                        <h3 class="text-lg font-semibold text-blue-800 mb-6 border-b pb-2">
                            {{ $sectionTitle }}
                        </h3>

                        {{-- Two Column Layout --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">

                            @foreach($questions as $key => $question)

                                <div x-data="{ rating: {{ old('q'.$key, $rating->{'q'.$key} ?? 0) }} }">

                                    {{-- Question --}}
                                    <div class="text-sm text-gray-800 font-medium mb-3">
                                        {{ $key }}. {{ $question }}
                                    </div>

                                    {{-- Stars --}}
                                    <div class="flex gap-2 text-5xl cursor-pointer select-none pl-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span @click="rating = {{ $i }}"
                                                :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300'"
                                                class="transition duration-200 hover:scale-110">
                                                ★
                                            </span>
                                        @endfor
                                    </div>
                                    
                                    @error('q' . $key)
                                        <div class="text-red-500 text-xs mt-2 pl-2">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <input type="hidden" name="q{{ $key }}" :value="rating">

                                </div>

                            @endforeach

                        </div>
                    </div>

                @endforeach

            </div>
            <div class="flex items-center justify-between mb-4">

                <a href="{{ route('officials.rating', [
                        'district' => request('district')
                    ]) }}"
                    class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg transition shadow-sm">
                    Back
                </a>
                @if (Auth::user()->role_id == 3)
                    {{-- Submit --}}
                    <div class="mt-12 text-center">
                        <button type="submit"
                            class="bg-indigo-600 text-white px-10 py-3 rounded-lg hover:bg-indigo-700 transition shadow-md">
                            Submit Feedback
                        </button>
                    </div>
                @endif
            </div>
        </form>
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