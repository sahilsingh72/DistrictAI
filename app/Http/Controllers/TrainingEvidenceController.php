<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\TrainingUpload;
use Illuminate\Http\Request;
use App\Services\OneDriveService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TrainingEvidenceController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function uploadTrainingPhoto()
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

        return view('training_evidence.uploadtrainingphoto', compact('district', 'districts'));
    }
    public function storeTrainingPhoto(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'training_photo_file' => 'required|array|max:5',
            'training_photo_file.*' => 'required|image|max:102400',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');

        $fileNames = [];
        $paths = [];
        $urls = [];

        foreach ($request->file('training_photo_file') as $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $folder   = "OdishaAI/{$districtName}/training_photo";

            $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

            $fileNames[] = $file->getClientOriginalName();
            $paths[] = $result['path'] ?? null;
            $urls[] = $result['url'] ?? null;
        }

        TrainingUpload::create([
                'dist_id'        => $districtId,
                'file_type'      => 'training_photo',
                'filetype_id'    => $fileTypeMap['training_photo'] ?? null,
                'file_name'      => $fileNames,
                'onedrive_path'  => $paths,
                'onedrive_url'   => $urls,
                'uploaded_by'    => $userId,
                'training_date'  => $request->training_date,
                'description'    => $request->description,
            ]);

        try {
            return back()->with('success', 'Training photo uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed. Please try after sometime or contact support.');
        }
    }
    public function viewTrainingPhoto()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->where('file_type', 'training_photo');

        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('training_evidence.viewtrainingphoto', compact('uploads', 'districts'));
    }
    public function editTrainingPhoto($id)
    {
        $upload = TrainingUpload::findOrFail($id);

        if ($upload->file_type !== 'training_photo') {
            abort(403, 'Invalid file type');
        }

        return response()->json($upload); // we’ll load it dynamically in modal via JS
    }
    public function updateTrainingPhoto(Request $request, $id)
    {
        $user = Auth::user();

        $upload = TrainingUpload::where('upload_id', $id)
            ->when($user->role_id == 3, function ($q) use ($user) {
                $q->where('uploaded_by', $user->id);
            })
            ->firstOrFail();

        $existingPaths = $upload->onedrive_path ?? [];
        $existingNames = $upload->file_name ?? [];
        $existingUrls  = $upload->onedrive_url ?? [];

        $deleteIndexes = $request->delete_photos ?? [];

        $remainingPaths = $existingPaths;
        $remainingNames = $existingNames;
        $remainingUrls  = $existingUrls;

        foreach ($deleteIndexes as $index) {
            unset($remainingPaths[$index]);
            unset($remainingNames[$index]);
            unset($remainingUrls[$index]);
        }

        $remainingPaths = array_values($remainingPaths);
        $remainingNames = array_values($remainingNames);
        $remainingUrls  = array_values($remainingUrls);

        if (count($remainingPaths) < 1 && !$request->hasFile('new_training_photo')) {
            return back()->with('error', 'At least 1 image must remain.');
        }

        foreach ($deleteIndexes as $index) {
            if (isset($existingPaths[$index])) {
                try {
                    $this->oneDrive->deleteFile($existingPaths[$index]);
                } catch (\Exception $e) {
                    Log::warning("Delete failed", [
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }

        if ($request->hasFile('new_training_photo')) {

            $districtName = District::where('DSM_DSCD', $upload->dist_id)
                ->value('DSM_DSNM');

            $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $districtName);

            $folder = "OdishaAI/{$districtName}/training_photo";

            foreach ($request->file('new_training_photo') as $file) {

                $filename = time().'_'.uniqid().'_'.$file->getClientOriginalName();

                $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

                $remainingPaths[] = $result['path'];
                $remainingNames[] = $file->getClientOriginalName();
                $remainingUrls[]  = $result['url'];
            }
        }

        if (count($remainingPaths) < 1) {
            return back()->with('error', 'At least 1 image must remain.');
        }

        $upload->update([
            'onedrive_path' => $remainingPaths,
            'file_name'     => $remainingNames,
            'onedrive_url'  => $remainingUrls,
        ]);

        return back()->with('success', 'Training photos updated successfully.');
    }

    public function uploadTrainingVideo()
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

        return view('training_evidence.uploadtrainingvideo', compact('district', 'districts'));
    }
    public function storeTrainingVideo(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'training_video_file' => 'required|array|max:5',
            'training_video_file.*' => 'required|mimes:mp4,mov,avi,wmv|max:102400',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');

        $fileNames = [];
        $paths = [];
        $urls = [];

        foreach ($request->file('training_video_file') as $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $folder   = "OdishaAI/{$districtName}/training_video";

            $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

            $fileNames[] = $file->getClientOriginalName();
            $paths[] = $result['path'] ?? null;
            $urls[] = $result['url'] ?? null;
        }

        TrainingUpload::create([
                'dist_id'        => $districtId,
                'file_type'      => 'training_video',
                'filetype_id'    => $fileTypeMap['training_video'] ?? null,
                'file_name'      => $fileNames,
                'onedrive_path'  => $paths,
                'onedrive_url'   => $urls,
                'uploaded_by'    => $userId,
                'training_date'  => $request->training_date,
                'description'    => $request->description,
            ]);

        try {
            return response()->json([
                'status' => 'success',
                'message' => 'Training video uploaded successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Upload failed. Please try again.'
            ], 500);
        }
    }
    public function viewTrainingVideo()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->where('file_type', 'training_video');

        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('training_evidence.viewtrainingvideo', compact('uploads', 'districts'));
    }
    public function editTrainingVideo($id)
    {
        $upload = TrainingUpload::findOrFail($id);

        if ($upload->file_type !== 'training_video') {
            abort(403, 'Invalid file type');
        }

        return response()->json($upload); // we’ll load it dynamically in modal via JS
    }

    public function updateTrainingVideo(Request $request, $id)
    {
        $user = Auth::user();

        $upload = TrainingUpload::where('upload_id', $id)
            ->when($user->role_id == 3, function ($q) use ($user) {
                $q->where('uploaded_by', $user->id);
            })
            ->firstOrFail();

        $existingPaths = $upload->onedrive_path ?? [];
        $existingNames = $upload->file_name ?? [];
        $existingUrls  = $upload->onedrive_url ?? [];

        $deleteIndexes = $request->delete_videos ?? [];

        $remainingPaths = $existingPaths;
        $remainingNames = $existingNames;
        $remainingUrls  = $existingUrls;

        foreach ($deleteIndexes as $index) {
            unset($remainingPaths[$index]);
            unset($remainingNames[$index]);
            unset($remainingUrls[$index]);
        }

        $remainingPaths = array_values($remainingPaths);
        $remainingNames = array_values($remainingNames);
        $remainingUrls  = array_values($remainingUrls);

        if (count($remainingPaths) < 1 && !$request->hasFile('new_training_video')) {
            return back()->with('error', 'At least 1 video must remain.');
        }

        foreach ($deleteIndexes as $index) {
            if (isset($existingPaths[$index])) {
                try {
                    $this->oneDrive->deleteFile($existingPaths[$index]);
                } catch (\Exception $e) {
                    Log::warning("Delete failed", [
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }

        if ($request->hasFile('new_training_video')) {

            $districtName = District::where('DSM_DSCD', $upload->dist_id)
                ->value('DSM_DSNM');

            $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $districtName);

            $folder = "OdishaAI/{$districtName}/training_video";

            foreach ($request->file('new_training_video') as $file) {

                $filename = time().'_'.uniqid().'_'.$file->getClientOriginalName();

                $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

                $remainingPaths[] = $result['path'];
                $remainingNames[] = $file->getClientOriginalName();
                $remainingUrls[]  = $result['url'];
            }
        }

        if (count($remainingPaths) < 1) {
            return back()->with('error', 'At least 1 video must remain.');
        }

        $upload->update([
            'onedrive_path' => $remainingPaths,
            'file_name'     => $remainingNames,
            'onedrive_url'  => $remainingUrls,
        ]);

        return back()->with('success', 'Training videos updated successfully.');
    }

    public function uploadTrainingCompletion()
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

        return view('training_evidence.uploadtrainingcompletion', compact('district', 'districts'));
    }

    public function storeTrainingCompletion(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'trainingcompletion_file' => 'required|mimes:pdf|max:5120',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');

        $file = $request->file('trainingcompletion_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_completion_certificate";

        // Upload to OneDrive
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        TrainingUpload::create([
            'dist_id'        => $request->district,
            'file_type'      => 'training_completion_certificate',
            'filetype_id'    => $fileTypeMap['training_completion_certificate'] ?? null,
            'file_name'      => $file->getClientOriginalName(),
            'onedrive_path'  => $result['path'] ?? null,
            'onedrive_url'   => $result['url'] ?? null,
            'uploaded_by'    => $userId,
            'training_date'  => $request->training_date,
            'description'    => $request->description,
        ]);

        try {
            return back()->with('success', 'TrainingCompletion Certificate uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed. Please try after sometime or contact support .');
        }
    }

    public function viewTrainingCompletion()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->where('file_type', 'training_completion_certificate');

        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('training_evidence.viewtrainingcompletion', compact('uploads', 'districts'));
    }

    public function updateTrainingCompletion(Request $request, $id)
    {
        $request->validate([
            'trainingcompletion_file' => 'required|mimes:pdf|max:5120',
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

        $file = $request->file('trainingcompletion_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_completion_certificate";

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

        return back()->with('success', 'Training Completion Certificate updated successfully.');
    }
}
