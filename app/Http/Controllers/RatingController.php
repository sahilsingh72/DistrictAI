<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Official;
use App\Models\FeedbackRating;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    
    public function ratingOfficial(Request $request)
    {
        $user = Auth::user();

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM','asc')
            ->get();

        $query = Official::with('district')
            ->orderBy('official_name', 'asc');
        
        if ($user->role_id == 3) {
            $query->where('dist_id', $user->district_id);
        }
        if ($request->district) {
            $query->whereHas('district', function ($q) use ($request) {
                $q->where('DSM_DSCD', $request->district);
            });
        }

        $officials = $query->get();

        return view('ratings.officialsrating', compact('officials', 'districts'));
    }
    
    public function feedbackForm(Request $request, $official)
    {
        $official = Official::with('district')->findOrFail($official);

        $rating = FeedbackRating::where('official_id', $official->id)->first();

        $selectedDistrict = $request->district;

        return view('ratings.feedback_form', compact('official', 'rating', 'selectedDistrict'));
    }
   public function feedbackStore(Request $request)
    {
        $rules = [
            'official_id' => 'required|exists:officials_mst,id',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $rules['q'.$i] = 'required|integer|min:1|max:5';
        }
        $validated = $request->validate($rules, [
            '*.required' => 'This field is required.',
        ]);

        FeedbackRating::updateOrCreate(
            ['official_id' => $request->official_id],
            $validated);

        return back()->with('success', 'Feedback rating saved successfully.');
    }
    public function surveyForm(Request $request, $official)
    {
        $official = Official::with('district')->findOrFail($official);

        $rating = SurveyResponse::where('official_id', $official->id)->first();

        $selectedDistrict = $request->district;

        return view('ratings.survey_form', compact('official', 'rating', 'selectedDistrict'));
    }
    public function surveyStore(Request $request)
    {
        $validated = $request->validate([

            'official_id' => 'required|exists:officials_mst,id',

            'computer_proficiency' => 'required',
            'tools_used' => 'required|array|min:1',
            'excel_usage' => 'required|array|min:1',
            'heard_ai' => 'required',
            'used_ai_tool' => 'required',
            'weekly_drafting_time' => 'required',
            'ai_improves_productivity' => 'required',
            'prior_ai_training' => 'required',
            'familiar_terms' => 'required|array|min:1',
            'ai_tools_used' => 'required|array|min:1',
            'time_consuming_tasks' => 'required|array|min:1',
            'work_challenges' => 'required|array|min:1',
            'interest_areas' => 'required|array|min:1',
            'aware_risks' => 'required|array|min:1',

            'drafting_communication' => 'required|integer|min:1|max:5',
            'excel_data_handling' => 'required|integer|min:1|max:5',
            'understanding_ai' => 'required|integer|min:1|max:5',
            'digital_tool_usage' => 'required|integer|min:1|max:5',

        ], [
            '*.required' => 'This field is required.',
            '*.min' => 'Please select at least one option.',
        ]);

        SurveyResponse::updateOrCreate(
            ['official_id' => $request->official_id],
            $request->all()
        );

        return back()->with('success', 'Survey submitted successfully.');
    }
    public function analyticsReport()
    {
        // $ratings = FeedbackRating::with('official.district')->get();
        $ratings = FeedbackRating::whereHas('official.district')
            ->with('official.district')
            ->get();;

        $totalRatings = $ratings->count();

        $avgOverall = $ratings->avg(function ($r) {
            return collect(range(1,20))->avg(fn($q)=>$r->{'q'.$q});
        });

        // SECTION AVERAGES
        $sections = [
            'Section A' => ['name'=>'Programme Content & Relevance','qs'=>range(1,5)],
            'Section B' => ['name'=>'Trainer & Delivery','qs'=>range(6,10)],
            'Section C' => ['name'=>'Logistics & Overall Experience','qs'=>range(11,15)],
            'Section D' => ['name'=>'Future Interest & Programme Continuation','qs'=>range(16,20)],
        ];

        $sectionLabels = [];
        $sectionFullLabels = [];
        $sectionData = [];


        foreach ($sections as $short => $data) {

            $avg = $ratings->avg(function ($r) use ($data) {
                return collect($data['qs'])->avg(fn($q)=>$r->{'q'.$q});
            });

            $sectionLabels[] = $short;
            $sectionFullLabels[] = $data['name'];
            $sectionData[] = round($avg,2);
        }

        $questionAvg = [];

        for ($i=1;$i<=20;$i++) {
            $questionAvg[] = round($ratings->avg("q$i"),2);
        }
        
        // DISTRICT RANKING
        // $districtRatings = $ratings->groupBy(fn($r)=>$r->official->district->DSM_DSNM);
        $districtRatings = $ratings
            ->filter(fn($r) => $r->official && $r->official->district)
            ->groupBy(fn($r) => $r->official->district->DSM_DSNM);

        $districtRanking = [];

        foreach ($districtRatings as $district => $records) {

            $avg = $records->avg(function ($r) {
                return collect(range(1,20))->avg(fn($q)=>$r->{'q'.$q});
            });

            $districtRanking[$district] = round($avg,2);
        }

        arsort($districtRanking);

        return view('ratings.ratinggraph',[
            'totalRatings'=>$totalRatings,
            'avgOverall'=>round($avgOverall,2),
            'sectionLabels'=>$sectionLabels,
            'sectionFullLabels'=>$sectionFullLabels,
            'sectionData'=>$sectionData,
            'questionData'=>$questionAvg,
            'districtLabels'=>array_keys($districtRanking),
            'districtData'=>array_values($districtRanking)
        ]);
    }
    public function analyticsSurvey()
{
    $responses = SurveyResponse::with('official.district')->get();

    $totalResponses = $responses->count();

    $computer = $responses->groupBy('computer_proficiency')->map->count();

    $heardAI = $responses->groupBy('heard_ai')->map->count();

    $usedAI = $responses->groupBy('used_ai_tool')->map->count();

    $challengeCounts = [];
    foreach ($responses as $r) {
        $challenges = $r->work_challenges;

        if (is_string($challenges)) {
            $challenges = json_decode($challenges, true);
        }

        foreach ($challenges ?? [] as $c) {
            $challengeCounts[$c] = ($challengeCounts[$c] ?? 0) + 1;
        }
    }

    $interestCounts = [];

foreach ($responses as $r) {

    $areas = $r->interest_areas;

    if (is_string($areas)) {
        $areas = json_decode($areas, true);
    }

    foreach ($areas ?? [] as $c) {
        $interestCounts[$c] = ($interestCounts[$c] ?? 0) + 1;
    }
}

    $skillLabels = [
        "Drafting Communication",
        "Excel/Data Handling",
        "Understanding AI",
        "Digital Tool Usage"
    ];

    $skillData = [
        round($responses->avg('drafting_communication'),2),
        round($responses->avg('excel_data_handling'),2),
        round($responses->avg('understanding_ai'),2),
        round($responses->avg('digital_tool_usage'),2),
    ];

    return view('ratings.surveyanalytics',[
        'totalResponses'=>$totalResponses,

        'computerLabels'=>$computer->keys()->values()->toArray(),
        'computerData'=>$computer->values()->toArray(),

        'heardLabels'=>$heardAI->keys()->values()->toArray(),
        'heardData'=>$heardAI->values()->toArray(),

        'usedLabels'=>$usedAI->keys()->values()->toArray(),
        'usedData'=>$usedAI->values()->toArray(),

        'challengeLabels'=>array_keys($challengeCounts),
        'challengeData'=>array_values($challengeCounts),

        'interestLabels'=>array_keys($interestCounts),
        'interestData'=>array_values($interestCounts),

        'skillLabels'=>$skillLabels,
        'skillData'=>$skillData
    ]);
}

}
