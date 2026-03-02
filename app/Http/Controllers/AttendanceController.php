<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\TrainingUpload;
use Illuminate\Http\Request;
use App\Services\OneDriveService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AttendanceController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function uploadAttendance()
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

        return view('attendance.uploadattendance', compact('district', 'districts'));
    }

    public function storeAttendance(Request $request)
    {
        $request->validate([
            'district'           => 'required|integer',
            'training_date'      => 'required|date',
            'attendance_file'    => 'required|mimes:pdf|max:5120',
        ]);

        $userId   = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $fileTypeMap = config('filetypes');

        $file = $request->file('attendance_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_attendance";

        // Upload to OneDrive
        $result = $this->oneDrive->uploadDirect($file, $folder, $filename);

        TrainingUpload::create([
            'dist_id'    => $request->district,
            'file_type'      => 'training_attendance',
            'filetype_id'    => $fileTypeMap['training_attendance'] ?? null,
            'file_name'      => $file->getClientOriginalName(),
            'onedrive_path'  => $result['path'] ?? null,
            'onedrive_url'   => $result['url'] ?? null,
            'uploaded_by'    => $userId,
            'training_date'  => $request->training_date,
            'description'    => $request->description,
        ]);

        try {
            return back()->with('success', 'Attendance uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Upload failed. Please try after sometime or contact support .');
        }
    }

    public function viewAttendance()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = TrainingUpload::with('district')
            ->where('file_type', 'training_attendance');

        if ($roleId == 3) {
            $query->where('dist_id', $user->district_id);
        }

        $uploads = $query
            ->orderBy('created_at', 'desc')
            ->get();

        return view('attendance.viewattendance', compact('uploads', 'districts'));
    }

    public function updateAttendance(Request $request, $id)
    {
        $request->validate([
            'attendance_file' => 'required|mimes:pdf|max:5120',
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

        $file = $request->file('attendance_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $folder   = "OdishaAI/{$districtName}/training_attendance";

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

        return back()->with('success', 'Attendance updated successfully.');
    }

}
