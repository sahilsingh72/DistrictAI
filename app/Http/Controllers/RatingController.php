<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Official;
use App\Models\FeedbackRating;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

}
