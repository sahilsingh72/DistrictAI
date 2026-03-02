<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\TrainingUpload;
use Illuminate\Http\Request;
use App\Services\OneDriveService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FeedbackController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function uploadOfficialSurvey()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $district = null;
        $districts = collect();

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
        } else {
            $districts = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->orderBy('DSM_DSNM', 'asc')
                ->get();
        }

        return view('feedback.uploadsurvey', compact('district', 'districts'));
    }

    public function storeOfficialSurvey(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'survey_file'        => 'required|mimes:pdf|max:30720',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');

        $file = $request->file('survey_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_survey";

        // Upload to OneDrive
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        TrainingUpload::create([
            'dist_id'    => $request->district,
            'file_type'      => 'training_survey',
            'filetype_id'    => $fileTypeMap['training_survey'] ?? null,
            'file_name'      => $file->getClientOriginalName(),
            'onedrive_path'  => $result['path'] ?? null,
            'onedrive_url'   => $result['url'] ?? null,
            'uploaded_by'    => $userId,
            'training_date'  => $request->training_date,
            'description'    => $request->description,
        ]);

        try {
            return back()->with('success', 'Survey uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed. Please try after sometime or contact support .');
        }
    }

    public function viewOfficialSurvey()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->where('file_type', 'training_survey');

        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('feedback.viewsurvey', compact('uploads', 'districts'));
    }

    public function updateSurvey(Request $request, $id)
    {
        $request->validate([
            'survey_file' => 'required|mimes:pdf|max:30720',
        ]);

        $user = Auth::user();

        // Role-based access (admin can edit all, district only own)
        $query = TrainingUpload::where('upload_id', $id);
        if ($user->role_id == 3) {
            $query->where('uploaded_by', $user->id);
        }

        $upload = $query->firstOrFail();

        // Keep old path for deletion later
        $oldPath = $upload->onedrive_path;

        $districtName = District::where('DSM_DSCD', $upload->dist_id)
            ->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $districtName);

        $file = $request->file('survey_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_survey";

        //  Upload new file FIRST
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        if (empty($result['path'])) {
            return back()->with('error', 'File upload failed. Old file not deleted.');
        }

        //  Update DB with new file details
        $upload->update([
            'file_name'     => $file->getClientOriginalName(),
            'onedrive_path' => $result['path'],
            'onedrive_url'  => $result['url'] ?? $upload->onedrive_url,
        ]);

        //  Delete old file AFTER successful update
        try {
            if (!empty($oldPath)) {
                $this->oneDrive->deleteFile($oldPath);
            }
        } catch (\Exception $e) {
            // Log but don’t fail user action
            Log::warning('Old OneDrive file deletion failed', [
                'path' => $oldPath,
                'error' => $e->getMessage()
            ]);
        }

        return back()->with('success', 'Survey updated successfully.');
    }
    public function uploadFeedback()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $district = null;
        $districts = collect();

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
        } else {
            $districts = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->orderBy('DSM_DSNM', 'asc')
                ->get();
        }

        return view('feedback.uploadfeedback', compact('district', 'districts'));
    }

    public function getTrainingDateByDistrict($districtCode)
    {
        $district = District::select('DSM_training_date')
            ->where('DSM_DSCD', $districtCode)
            ->first();

        return response()->json([
            'training_date' => $district->DSM_training_date ?? null
        ]);
    }

    public function storeFeedback(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'feedback_file'      => 'required|mimes:pdf|max:30720',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');

        $file = $request->file('feedback_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_feedback";

        // Upload to OneDrive
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        TrainingUpload::create([
            'dist_id'    => $request->district,
            'file_type'      => 'training_feedback',
            'filetype_id'    => $fileTypeMap['training_feedback'] ?? null,
            'file_name'      => $file->getClientOriginalName(),
            'onedrive_path'  => $result['path'] ?? null,
            'onedrive_url'   => $result['url'] ?? null,
            'uploaded_by'    => $userId,
            'training_date'  => $request->training_date,
            'description'    => $request->description,
        ]);

        try {
            return back()->with('success', 'Feedback uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed. Please try after sometime or contact support .');
        }
    }

    public function viewFeedback()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->where('file_type', 'training_feedback');

        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('feedback.viewfeedback', compact('uploads', 'districts'));
    }

    public function updateFeedback(Request $request, $id)
    {
        $request->validate([
            'feedback_file' => 'required|mimes:pdf|max:30720',
        ]);

        $user = Auth::user();

        // Role-based access (admin can edit all, district only own)
        $query = TrainingUpload::where('upload_id', $id);
        if ($user->role_id == 3) {
            $query->where('uploaded_by', $user->id);
        }

        $upload = $query->firstOrFail();

        // Keep old path for deletion later
        $oldPath = $upload->onedrive_path;

        $districtName = District::where('DSM_DSCD', $upload->dist_id)
            ->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $districtName);

        $file = $request->file('feedback_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_feedback";

        //  Upload new file FIRST
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        if (empty($result['path'])) {
            return back()->with('error', 'File upload failed. Old file not deleted.');
        }

        //  Update DB with new file details
        $upload->update([
            'file_name'     => $file->getClientOriginalName(),
            'onedrive_path' => $result['path'],
            'onedrive_url'  => $result['url'] ?? $upload->onedrive_url,
        ]);

        //  Delete old file AFTER successful update
        try {
            if (!empty($oldPath)) {
                $this->oneDrive->deleteFile($oldPath);
            }
        } catch (\Exception $e) {
            // Log but don’t fail user action
            Log::warning('Old OneDrive file deletion failed', [
                'path' => $oldPath,
                'error' => $e->getMessage()
            ]);
        }

        return back()->with('success', 'Feedback updated successfully.');
    }
    public function uploadFeedbackVideo()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $district = null;
        $districts = collect();

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
        } else {
            $districts = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->orderBy('DSM_DSNM', 'asc')
                ->get();
        }

        return view('feedback.uploadfeedbackvideo', compact('district', 'districts'));
    }
    public function storeFeedbackVideo(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'description'        => 'required|string|max:500',
            'feedback_video_file' => 'required|mimes:mp4,mov,avi,wmv|max:102400',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');
        
        $file = $request->file('feedback_video_file');

        $filename = time() . '_' . $file->getClientOriginalName();

        $folder   = "OdishaAI/{$districtName}/feedback_video";

        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        TrainingUpload::create([
                'dist_id'        => $districtId,
                'file_type'      => 'video_feedback',
                'filetype_id'    => $fileTypeMap['video_feedback'] ?? null,
                'file_name'      => $file->getClientOriginalName(),
                'onedrive_path'  => $result['path'] ?? null,
                'onedrive_url'   => $result['url'] ?? null,
                'uploaded_by'    => $userId,
                'training_date'  => $request->training_date,
                'description'    => $request->description,
            ]);

        try {
            return back()->with('success', 'Feedback video uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed. Please try after sometime or contact support.');
        }
    }
    public function viewFeedbackVideo()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->whereIn('file_type', ['feedback_video', 'video_feedback']);
        
        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('feedback.viewfeedbackvideo', compact('uploads', 'districts'));
    }

    public function editFeedbackVideo($id)
    {
        $user = Auth::user();

        $upload = TrainingUpload::where('upload_id', $id)
            ->when($user->role_id == 3, function ($q) use ($user) {
                $q->where('uploaded_by', $user->id);
            })
            ->firstOrFail();

        return response()->json([
            'description'   => $upload->description,
            'file_name'     => $upload->file_name,
            'onedrive_path' => $upload->onedrive_path,
        ]);
    }


    public function updateFeedbackVideo(Request $request, $id)
    {
        $request->validate([
            'description' => 'required|string|max:500', 
            'feedback_video_file' => 'nullable|mimes:mp4,mov,avi|max:102400'
        ]);
        $user = Auth::user();

        $upload = TrainingUpload::where('upload_id', $id)
            ->when($user->role_id == 3, function ($q) use ($user) {
                $q->where('uploaded_by', $user->id);
            })
            ->firstOrFail();

        $updateData = [
            'description' => $request->description
        ];

        if ($request->hasFile('feedback_video_file')) {

            try {
                if ($upload->onedrive_path) {
                    $this->oneDrive->deleteFile($upload->onedrive_path);
                }
            } catch (\Exception $e) {
                Log::warning("Old video delete failed", [
                    'error' => $e->getMessage()
                ]);
            }

            $file = $request->file('feedback_video_file');

            $districtName = District::where('DSM_DSCD', $upload->dist_id)
                ->value('DSM_DSNM');

            $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $districtName);

            $folder = "OdishaAI/{$districtName}/feedback_video";

            $filename = time().'_'.$file->getClientOriginalName();

            $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

            $updateData['file_name']     = $file->getClientOriginalName();
            $updateData['onedrive_path'] = $result['path'] ?? null;
            $updateData['onedrive_url']  = $result['url'] ?? null;

        }

        $upload->update($updateData);

        return back()->with('success', 'Feedback videos updated successfully.');
    }

}
