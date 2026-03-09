<?php

namespace App\Http\Controllers;

use App\Models\Coordinator;
use App\Models\District;
use App\Models\FeedbackRating;
use App\Models\Official;
use Illuminate\Http\Request;
use App\Services\OneDriveService;
use App\Models\SurveyResponse;
use App\Models\TrainingUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DistrictController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function districtView()
    {
        $user = Auth::user();

        $query = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
            ->orderBy('DSM_DSNM');

        if ($user->role_id == 3) {
            $query->where('DSM_DSCD', $user->district_id);
        }

        $districts = $query->get();

        return view('district.viewdistrict', compact('districts'));
    }

    public function districtDetails($id)
    {
        $district = District::where('DSM_DSCD', $id)->firstOrFail();

        $uploads = TrainingUpload::where('dist_id', $id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('file_type');

        $coordinators = Coordinator::where('dist_id', $id)->get();

        $participantsCount = Official::where('dist_id', $id)->count();

        $feedbackCount = FeedbackRating::whereHas('official', function ($q) use ($id) {
            $q->where('dist_id', $id);
        })->count();

        $surveyCount = SurveyResponse::whereHas('official', function ($q) use ($id) {
            $q->where('dist_id', $id);
        })->count();

        return view('district.districtdetails', compact('district', 'uploads', 'coordinators', 'participantsCount', 'feedbackCount', 'surveyCount'));
    }

    public function uploadConfirmationLetter(Request $request)
    {
        $request->validate([
            'district_id' => 'required',
            'confirmation_file' => 'required|mimes:pdf|max:5120'
        ]);

        $district = District::where('DSM_DSCD', $request->district_id)->firstOrFail();

        $distname = $district->DSM_DSNM ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $file = $request->file('confirmation_file');

        $filename = time().'_'.$file->getClientOriginalName();

        $folder = "OdishaAI/{$districtName}/confirmation_letter";

        // Upload to OneDrive
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        // Save path in district table
        $district->update([
            'confirmation_path' => $result['path'] ?? null,
            'confirmation_url'  => $result['url'] ?? null
        ]);

        return back()->with('success','Confirmation letter uploaded successfully.');
    }
    public function replaceConfirmationLetter(Request $request)
    {
        $request->validate([
            'district_id' => 'required',
            'confirmation_file' => 'required|mimes:pdf|max:5120'
        ]);

        $district = District::where('DSM_DSCD',$request->district_id)->firstOrFail();

        $oldPath = $district->confirmation_path;

        $distname = $district->DSM_DSNM ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $file = $request->file('confirmation_file');

        $filename = time().'_'.$file->getClientOriginalName();

        $folder = "OdishaAI/{$districtName}/confirmation_letter";

        // Upload new file
        $result = $this->oneDrive->uploadDirect($file,$folder,$filename);

        // Update DB
        $district->update([
            'confirmation_path' => $result['path'] ?? null,
            'confirmation_url'  => $result['url'] ?? null
        ]);

        // Delete old file AFTER successful update
        try {
            if (!empty($oldPath)) {
                $this->oneDrive->deleteFile($oldPath);
            }
        } catch (\Exception $e) {

            Log::warning('Old OneDrive file deletion failed', [
                'path' => $oldPath,
                'error' => $e->getMessage()
            ]);
        }

        return back()->with('success','Confirmation letter replaced successfully.');
    }
    public function trainingSummary(Request $request)
    {
        $districts = District::orderBy('DSM_DSNM')->get();

        $summary = [];

        foreach ($districts as $district) {

            $districtId = $district->DSM_DSCD;

            $uploads = TrainingUpload::where('dist_id', $districtId)
                ->pluck('file_type')
                ->unique();

            $participants = Official::where('dist_id',$districtId)->count();

            $feedbackRating = FeedbackRating::whereHas('official', function($q) use ($districtId){
                $q->where('dist_id',$districtId);
            })->count();

            $surveyRating = SurveyResponse::whereHas('official', function($q) use ($districtId){
                $q->where('dist_id',$districtId);
            })->count();

            $summary[] = [
                'district_id' => $districtId,
                'district' => $district->DSM_DSNM,
                'training_date' => $district->DSM_training_date,

                'attendance' => $uploads->contains('training_attendance'),
                'photo' => $uploads->contains('training_photo'),
                'video' => $uploads->contains('training_video'),
                'feedback_pdf' => $uploads->contains('training_feedback'),
                'feedback_video' => $uploads->contains('video_feedback'),
                'survey_pdf' => $uploads->contains('training_survey'),
                'certificate' => $uploads->contains('training_completion_certificate'),

                'feedback_rating' => $participants > 0 && $feedbackRating == $participants,
                'survey_rating' => $participants > 0 && $surveyRating == $participants,

                'participants_count' => $participants,
                'feedback_rating_count' => $feedbackRating,
                'survey_rating_count' => $surveyRating
            ];
        }

        return view('district.trainingsummary', compact('summary'));
    }
}
