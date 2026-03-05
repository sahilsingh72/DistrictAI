@extends('layouts.app')

@section('title', 'Survey Rating')

@section('content')

    <div class="p-6 max-w-8xl mx-auto">

        <div class="flex items-center justify-between mb-4">

            <div>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Survey Rating of {{ $official->official_name }}
                    <span class="text-sm text-gray-500">
                        {{ $official->designation }}, {{ $official->department}} ({{ $official->district->DSM_DSNM }}).
                    </span>
                </h2>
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

        <form action="{{ route('ratings.survey.store') }}" method="POST" x-data>
            @csrf
            <input type="hidden" name="official_id" value="{{ $official->id }}">
            @php
                $survey = $rating ?? null;
            @endphp
            <div class="space-y-12">

                {{-- ================= SECTION 1 ================= --}}
                <div class="card p-6 border rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-6 border-b pb-2">
                        Section 1: Digital Literacy & AI Awareness
                    </h3>

                    {{-- 1. Computer Proficiency --}}
                    <div class="mb-6">
                        <label class="font-medium">1. Computer Proficiency</label>
                        <div class="flex gap-6 mt-2">
                            @foreach(['Beginner','Intermediate','Advanced'] as $level)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="computer_proficiency" value="{{ $level }}"
                                        {{ old('computer_proficiency', $survey->computer_proficiency ?? '') == $level ? 'checked' : '' }}>
                                    {{ $level }}
                                </label>
                            @endforeach
                        </div>
                        @error('computer_proficiency')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 2. Tools Used --}}
                    @php $tools = old('tools_used', $survey->tools_used ?? []); @endphp
                    <div class="mb-6">
                        <label class="font-medium">2. Tools Used</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['Word','Excel','PowerPoint','Google Docs/Sheets','Email','None'] as $tool)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="tools_used[]" value="{{ $tool }}"
                                        {{ in_array($tool, $tools) ? 'checked' : '' }}>
                                    {{ $tool }}
                                </label>
                            @endforeach
                        </div>
                        @error('tools_used')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 3. Excel Usage --}}
                    @php $excel = old('excel_usage', $survey->excel_usage ?? []); @endphp
                    <div class="mb-6">
                        <label class="font-medium">3. Excel Usage</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['Data Entry','Charts','Analysis','Not Using'] as $item)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="excel_usage[]" value="{{ $item }}"
                                        {{ in_array($item, $excel) ? 'checked' : '' }}>
                                    {{ $item }}
                                </label>
                            @endforeach
                        </div>
                        @error('excel_usage')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 4. Heard of AI --}}
                    <div class="mb-6">
                        <label class="font-medium">4. Heard of AI?</label>
                        <div class="flex gap-6 mt-2">
                            @foreach(['Yes','No'] as $ans)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="heard_ai" value="{{ $ans }}"
                                        {{ old('heard_ai', $survey->heard_ai ?? '') == $ans ? 'checked' : '' }}>
                                    {{ $ans }}
                                </label>
                            @endforeach
                        </div>
                        @error('heard_ai')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 5. Familiar Terms --}}
                    @php $terms = old('familiar_terms', $survey->familiar_terms ?? []); @endphp
                    <div class="mb-6">
                        <label class="font-medium">5. Familiar Terms</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['AI','ML','Generative AI','ChatGPT/Gemini/Copilot','None'] as $term)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="familiar_terms[]" value="{{ $term }}"
                                        {{ in_array($term,  $terms) ? 'checked' : '' }}>
                                    {{ $term }}
                                </label>
                            @endforeach
                        </div>
                        @error('familiar_terms')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 6. Used AI Tool --}}
                    <div class="mb-6">
                        <label class="font-medium">6. Used AI Tool?</label>
                        <div class="flex gap-6 mt-2">
                            @foreach(['Regularly','Occasionally','No'] as $ans)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="used_ai_tool" value="{{ $ans }}"
                                       {{ old('used_ai_tool', $survey->used_ai_tool ?? '') == $ans ? 'checked' : '' }}>
                                    {{ $ans }}
                                </label>
                                
                                
                            @endforeach
                        </div>
                        @error('used_ai_tool')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 7. AI Tools Used --}}
                    @php $aiTools = old('ai_tools_used', $survey->ai_tools_used ?? []); @endphp
                    <div class="mb-6">
                        <label class="font-medium">7. AI Tools Used</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['ChatGPT','Gemini','Copilot','Translate','OCR'] as $tool)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="ai_tools_used[]" value="{{ $tool }}"
                                        {{ in_array($tool, $aiTools) ? 'checked' : '' }}>
                                    {{ $tool }}
                                </label>
                            @endforeach
                            <input type="text" name="ai_tools_other" placeholder="Other..."
                                class="border rounded px-2 py-1">
                        </div>
                        @error('ai_tools_used')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ================= SECTION 2 ================= --}}
                @php
                    $tasks = old('time_consuming_tasks', $survey->time_consuming_tasks ?? []);
                    $challenges = old('work_challenges', $survey->work_challenges ?? []);
                @endphp
                <div class="card p-6 border rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-6 border-b pb-2">
                        Section 2: Work Challenges
                    </h3>

                    {{-- 8 --}}
                    <div class="mb-6">
                        <label class="font-medium">8. Time-Consuming Tasks</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['Drafting','Reports','Data Entry','Analysis','PPT','Translation','Minutes'] as $task)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="time_consuming_tasks[]" value="{{ $task }}"
                                        {{ in_array($task, $tasks) ? 'checked' : '' }}>
                                    {{ $task }}
                                </label>
                                
                            @endforeach
                        </div>
                        @error('time_consuming_tasks')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 9 --}}
                    <div class="mb-6">
                        <label class="font-medium">9. Challenges</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['Summarization','Drafting','Data Analysis','Presentations','Multilingual','None'] as $challenge)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="work_challenges[]" value="{{ $challenge }}"
                                        {{ in_array($challenge, $challenges) ? 'checked' : '' }}>
                                    {{ $challenge }}
                                </label>
                                
                            @endforeach
                        </div>
                        @error('work_challenges')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 10 --}}
                    <div class="mb-6">
                        <label class="font-medium">10. Weekly Drafting Time</label>
                        <div class="flex gap-6 mt-2">
                            @foreach(['<5 hrs','5–10 hrs','10–20 hrs','20+ hrs'] as $time)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="weekly_drafting_time" value="{{ $time }}"
                                        {{ old('weekly_drafting_time', $survey->weekly_drafting_time ?? '') == $time ? 'checked' : '' }}>
                                    {{ $time }}
                                </label>
                            @endforeach
                        </div>
                        @error('weekly_drafting_time')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ================= SECTION 3 ================= --}}
                @php
                    $areas = old('interest_areas', $survey->interest_areas ?? []);
                @endphp
                <div class="card p-6 border rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-6 border-b pb-2">
                        Section 3: Expectations
                    </h3>

                    {{-- 11 --}}
                    <div class="mb-6">
                        <label class="font-medium">11. Interest Areas</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['Drafting','Summarization','Data Analysis','OCR','Translation','Presentations'] as $area)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="interest_areas[]" value="{{ $area }}"
                                        {{ in_array($area, $areas) ? 'checked' : '' }}>
                                    {{ $area }}
                                </label>
                            @endforeach
                        </div>
                        @error('interest_areas')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- 12 --}}
                    <div class="mb-6">
                        <label class="font-medium">12. AI Improves Productivity?</label>
                        <div class="flex gap-6 mt-2">
                            @foreach(['Yes','No','Not Sure'] as $ans)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="ai_improves_productivity" value="{{ $ans }}"
                                        {{ old('ai_improves_productivity', $survey->ai_improves_productivity ?? '') == $ans ? 'checked' : '' }}>
                                    {{ $ans }}
                                </label>
                            @endforeach
                        </div>
                        @error('ai_improves_productivity')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ================= SECTION 4 ================= --}}
                @php
                    $risks = old('aware_risks', $survey->aware_risks ?? []);
                @endphp
                <div class="card p-6 border rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-6 border-b pb-2">
                        Section 4: Responsible AI Awareness
                    </h3>

                    {{-- 13 --}}
                    <div class="mb-6">
                        <label class="font-medium">13. Aware of Risks</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mt-2">
                            @foreach(['Data Privacy','AI Errors','Bias','Confidentiality','Not Aware'] as $risk)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="aware_risks[]" value="{{ $risk }}"
                                        {{ in_array($risk, $risks) ? 'checked' : '' }}>
                                    {{ $risk }}
                                </label>
                                
                            @endforeach
                        </div>
                        @error('aware_risks')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                    </div>

                    {{-- 14 --}}
                    <div class="mb-6">
                        <label class="font-medium">14. Prior AI Training?</label>
                        <div class="flex gap-6 mt-2">
                            @foreach(['Yes','No'] as $ans)
                                <label class="flex items-center gap-2">
                                    <input type="radio" name="prior_ai_training" value="{{ $ans }}"
                                        {{ old('prior_ai_training', $survey->prior_ai_training ?? '') == $ans ? 'checked' : '' }}>
                                    {{ $ans }}
                                </label>
                            @endforeach
                        </div>
                        @error('prior_ai_training')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- ================= SECTION 5 (RATING) ================= --}}
                <div class="card p-6 border rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-800 mb-6 border-b pb-2">
                        Section 5: Self-Assessment (1 = Very Low, 5 = Very High)
                    </h3>

                    @php
                        $ratings = [
                            'drafting_communication' => 'Drafting Communication',
                            'excel_data_handling' => 'Excel/Data Handling',
                            'understanding_ai' => 'Understanding AI',
                            'digital_tool_usage' => 'Digital Tool Usage',
                        ];
                    @endphp

                    @foreach($ratings as $name => $label)
                        <div class="mb-8" x-data="{ rating: {{ old($name, $survey->$name ?? 0) }} }">
                            <label class="font-medium">{{ $label }}</label>

                            <div class="flex gap-2 text-6xl mt-2 cursor-pointer">
                                @for($i=1;$i<=5;$i++)
                                    <span @click="rating={{$i}}"
                                        :class="rating >= {{$i}} ? 'text-yellow-400' : 'text-gray-300'"
                                        class="transition hover:scale-110">
                                        ★
                                    </span>
                                @endfor
                            </div>

                            <input type="hidden" name="{{ $name }}" :value="rating">

                            @error($name)
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                </div>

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
                            Submit Survey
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