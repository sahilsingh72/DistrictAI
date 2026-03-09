<?php

namespace App\Http\Controllers;

use App\Models\CampExpenseBill;
use App\Models\Coordinator;
use App\Models\District;
use App\Models\FeedbackRating;
use App\Models\Official;
use App\Models\SurveyResponse;
use App\Models\Trainer;
use App\Models\TrainingUpload;
use Illuminate\Http\Request;
use App\Services\OneDriveService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class BillController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function uploadFoodBills(){

        $user = Auth::user();
        $roleId = $user->role_id;

        $district = null;
        $coordinatorCount = 0;
        $trainerCount = 0;
        $participantCount = 0;

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
            
            $districtId = $user->district_id;

            $coordinatorCount = Coordinator::where('dist_id',$districtId)->count();

            $trainerCount = Trainer::whereHas('districts', function($q) use ($districtId){
                $q->where('district_id',$districtId);
            })->count();

            $participantCount = Official::where('dist_id',$districtId)->count();

        }

        return view('bills.uploadfoodbills', compact('district', 'coordinatorCount', 'trainerCount', 'participantCount'));
    }

    public function storeFoodBills(Request $request){
        $request->validate([
            'district' => 'required|integer',
            'training_date' => 'required|date',
            'members' => 'required|integer|min:1|max:45',
            'amount_per_person' => 'required|numeric|min:1|max:770',
            'food_bill' => 'required|file|mimes:pdf|max:5120',
        ],
        [
            'amount_per_person.max' => 'Enter valid amount per person.',
            'amount_per_person.numeric' => 'Enter valid amount per person.',
        ]);

        $userId = Auth::id();
        $districtId = $request->district;
        
        $members = $request->members;
        $amountPerPerson = $request->amount_per_person;

        $newAmount = $members * $amountPerPerson;
            
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $billType = 'Camp Fooding';
        $trainingDate = $request->training_date;

        $billExists = CampExpenseBill::where('dst_id', $districtId)
            ->where('bill_type', $billType)
            ->where('training_date', $trainingDate)
            ->exists();

        if ($billExists) {
            return back()->with(
                'error',
                'Bill is already submitted. If you want to change, please go for edit.'
            );
        }

        $file = $request->file('food_bill');

        $fileName = time() . '_' . $file->getClientOriginalName();
            
        $folder = "OdishaAI/{$districtName}/Camp_Expenses/{$billType}";
        $upload = $this->oneDrive->uploadDirect($file, $folder, $fileName);

        CampExpenseBill::create([
            'dst_id'        => $districtId,
            'uploaded_by'   => $userId,
            'bill_type'     => $billType,
            'training_date' => $trainingDate,
            'member'        => $members,
            'amount_per_person' => $amountPerPerson,
            'amount'        => $newAmount,
            'bill_path'     => $upload['path'] ?? null,
            'bill_url'      => $upload['url'] ?? null,
        ]);

        return redirect()->route('bills.viewfoodbills')->with('success', 'Food bills uploaded successfully.');
    }

    public function viewFoodBills(Request $request)
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = CampExpenseBill::with('uploadedBy', 'district')
            ->where('bill_type', 'Camp Fooding');

        if ($roleId == 3) {
            $query->where('dst_id', $user->district_id);
        } 
        if ($request->filled('district_id')) {
            $query->where('dst_id', $request->district_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $bills = $query->orderBy('created_at', 'desc')->get();
        $groupedBills = $bills->groupBy('dst_id');

        $districtProgress = $groupedBills->map(function ($districtBills, $districtId) {
        
            $uploads = TrainingUpload::where('dist_id', $districtId)
                ->pluck('file_type')
                ->unique();
                
            $participantsCount = Official::where('dist_id', $districtId)->count();

            $feedbackCount = FeedbackRating::whereHas('official', function ($q) use ($districtId) {
                $q->where('dist_id', $districtId);
            })->count();

            $surveyCount = SurveyResponse::whereHas('official', function ($q) use ($districtId) {
                $q->where('dist_id', $districtId);
            })->count();

            return [
                'attendance'            => $uploads->contains('training_attendance'), 
                'photos'                => $uploads->contains('training_photo'), 
                'video'                 => $uploads->contains('training_video'), 
                'feedback'              => $uploads->contains('training_feedback'), 
                'survey'                => $uploads->contains('training_survey'), 
                'video_feedback'        => $uploads->contains('video_feedback'), 
                'certificate'           => $uploads->contains('training_completion_certificate'),
                'participants_count'    => $participantsCount,
                'feedback_rating_count' => $feedbackCount,
                'survey_rating_count'   => $surveyCount,
            ];
        });

        $districtMembers = [];

        foreach ($groupedBills as $districtId => $districtBills) {

            $coordinators = Coordinator::where('dist_id',$districtId)->count();

            $trainers = Trainer::whereHas('districts', function($q) use ($districtId){
                $q->where('district_id',$districtId);
            })->count();

            $participants = Official::where('dist_id',$districtId)->count();

            $dlc = 1;

            $fixedMembers = $coordinators + $trainers + $participants + $dlc;

            $districtMembers[$districtId] = [
                'coordinators' => $coordinators,
                'trainers' => $trainers,
                'participants' => $participants,
                'dlc' => $dlc,
                'fixedMembers' => $fixedMembers
            ];
        }
        
        return view('bills.viewfoodbills', compact('groupedBills', 'districtProgress', 'districts', 'districtMembers'));
    }
    public function updateFoodBills(Request $request, $id)
    {
        $bill = CampExpenseBill::findOrFail($id);

        if ($bill->status === 'Approved') {
            return back()->with('error', 'Approved bills cannot be edited.');
        }

        $request->validate([
            'member' => 'required|integer|min:1|max:45',
            'amount_per_person' => 'required|numeric|min:1|max:770',
            'bill_file' => 'nullable|file|mimes:pdf|max:5120',
        ],[
            'amount_per_person.max' => 'Enter valid amount per person.',
            'amount_per_person.numeric' => 'Enter valid amount per person.',
        ]);
        
        $members = $request->member;
        $amountPerPerson = $request->amount_per_person;

        $totalAmount = $members * $amountPerPerson;

        if ($request->hasFile('bill_file')) {
            $districtId = $bill->dst_id;
            $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';
            
            $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

            $file = $request->file('bill_file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $folder = "OdishaAI/{$districtName}/Camp_Expenses/Camp Fooding";
            
            $upload = $this->oneDrive->uploadDirect($file, $folder, $fileName);

            $bill->bill_path = $upload['path'] ?? $bill->bill_path;
            $bill->bill_url  = $upload['url'] ?? $bill->bill_url;
        }

        $bill->member = $members;
        $bill->amount_per_person = $amountPerPerson;
        $bill->amount = $totalAmount;

        if ($bill->status === 'Rejected') {
            $bill->status = 'Pending';
            $bill->remarks = null;
            $bill->status_updated_at = null;
            $bill->status_updated_by = null;
        }

        $bill->save();

        return back()->with('success', 'Food bill updated successfully!');
    }
    public function uploadBannerBills(){

        $user = Auth::user();
        $roleId = $user->role_id;

        $district = null;

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
        }

        return view('bills.uploadbannerbills', compact('district'));
    }

    public function storeBannerBills(Request $request){
        $request->validate([
            'district' => 'required|integer',
            'training_date' => 'required|date',
            'amount' => 'required|numeric|min:1|max:1000',    
            'banner_bill' => 'required|file|mimes:pdf|max:5120',

        ]);

        $userId = Auth::id();
        $districtId = $request->district;
        $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';

        $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

        $billType = 'Banner and AIRmap';
        $trainingDate = $request->training_date;
        $newAmount = $request->amount;

        $existingTotal = CampExpenseBill::where('dst_id', $districtId)
            ->where('bill_type', $billType)
            ->where('training_date', $trainingDate)
            ->sum('amount');

        if (($existingTotal + $newAmount) > 1000) {
            return back()->with(
                'error',
                'Total bill amount for this district cannot exceed ₹1000.'
            );
        }

        $file = $request->file('banner_bill');

        $fileName = time() . '_' . $file->getClientOriginalName();
            
        $folder = "OdishaAI/{$districtName}/Camp_Expenses/{$billType}";
        $upload = $this->oneDrive->uploadDirect($file, $folder, $fileName);

        CampExpenseBill::create([
            'dst_id'        => $districtId,
            'uploaded_by'   => $userId,
            'bill_type'     => $billType,
            'training_date' => $trainingDate,
            'amount'        => $newAmount,
            'bill_path'     => $upload['path'] ?? null,
            'bill_url'      => $upload['url'] ?? null,
        ]);

        return redirect()->route('bills.viewbannerbills')->with('success', 'Banner and AIRmap bills uploaded successfully.');
    }

    public function viewBannerBills(Request $request)
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();

        $query = CampExpenseBill::with('uploadedBy', 'district')
            ->where('bill_type', 'Banner and AIRmap');

        if ($roleId == 3) {
            $query->where('dst_id', $user->district_id);
        } 
        if ($request->filled('district_id')) {
            $query->where('dst_id', $request->district_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $bills = $query->orderBy('created_at', 'desc')->get();
        $groupedBills = $bills->groupBy('dst_id');

        $districtProgress = $groupedBills->map(function ($districtBills, $districtId) {
        
            $uploads = TrainingUpload::where('dist_id', $districtId)
                ->pluck('file_type')
                ->unique();
                
            $participantsCount = Official::where('dist_id', $districtId)->count();

            $feedbackCount = FeedbackRating::whereHas('official', function ($q) use ($districtId) {
                $q->where('dist_id', $districtId);
            })->count();

            $surveyCount = SurveyResponse::whereHas('official', function ($q) use ($districtId) {
                $q->where('dist_id', $districtId);
            })->count();

            return [
                'attendance'            => $uploads->contains('training_attendance'), 
                'photos'                => $uploads->contains('training_photo'), 
                'video'                 => $uploads->contains('training_video'), 
                'feedback'              => $uploads->contains('training_feedback'), 
                'survey'                => $uploads->contains('training_survey'), 
                'video_feedback'        => $uploads->contains('video_feedback'), 
                'certificate'           => $uploads->contains('training_completion_certificate'),
                'participants_count'    => $participantsCount,
                'feedback_rating_count' => $feedbackCount,
                'survey_rating_count'   => $surveyCount,
            ];
        });
        
        return view('bills.viewbannerbills', compact('groupedBills', 'districtProgress', 'districts'));
    }
    public function updateBannerBills(Request $request, $id)
    {
        $bill = CampExpenseBill::findOrFail($id);

        if ($bill->status === 'Approved') {
            return back()->with('error', 'Approved bills cannot be edited.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:1|max:1000',
            'bill_file' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $existingTotal = CampExpenseBill::where('dst_id', $bill->dst_id)
            ->where('bill_type', 'Banner and AIRmap')
            ->where('id', '!=', $bill->id)
            ->sum('amount');

        if (($existingTotal + $request->amount) > 1000) {
            return back()->withErrors([
                'amount' => 'Total bill amount cannot exceed ₹1000.'
            ]);
        }
        
        if ($request->hasFile('bill_file')) {
            $districtId = $bill->dst_id;
            $distname = District::where('DSM_DSCD', $districtId)->value('DSM_DSNM') ?? 'UnknownDistrict';
            
            $districtName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $distname);

            $file = $request->file('bill_file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $folder = "OdishaAI/{$districtName}/Camp_Expenses/Banner and AIRmap";
            
            $upload = $this->oneDrive->uploadDirect($file, $folder, $fileName);

            $bill->bill_path = $upload['path'] ?? $bill->bill_path;
            $bill->bill_url  = $upload['url'] ?? $bill->bill_url;
        }

        $bill->amount = $request->amount;

        if ($bill->status === 'Rejected') {
            $bill->status = 'Pending';
            $bill->remarks = null;
            $bill->status_updated_at = null;
            $bill->status_updated_by = null;
        }

        $bill->save();

        return back()->with('success', 'Banner and AIRmap bill updated successfully!');
    }
    public function campexpenseDelete($id)
    {
        $bill = CampExpenseBill::findOrFail($id);

        // delete bill file from OneDrive if exists
        $existingBill = $bill->bill_path;
        if (is_array($existingBill)) {
            $existingBill = $existingBill[0] ?? null;
        }
        if (!empty($existingBill)) {
            try {
                $this->oneDrive->deleteFile($existingBill);
            } catch (\Exception $e) {
                Log::warning("Failed to delete camp expense bill file: " . $e->getMessage());
            }
        }
        $bill->delete();
        return back()->with('success', 'Camp expense bill deleted successfully!');
    }
     public function CampExpenseapprove(Request $request, $id)
    {
        $bill = CampExpenseBill::findOrFail($id);

        $bill->status = 'Approved';
        $bill->remarks = $request->remarks;
        $bill->status_updated_at = now();
        $bill->status_updated_by = Auth::id();
        $bill->save();

        return back()->with('success', 'bill approved successfully!');
    }
    public function CampExpensereject(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'required|string|max:500'
        ]);

        $bill = CampExpenseBill::findOrFail($id);

        $bill->status = 'Rejected';
        $bill->remarks = $request->remarks;
        $bill->status_updated_at = now();
        $bill->status_updated_by = Auth::id();
        $bill->save();

        return back()->with('error', 'bill rejected.');
    }
    public function CampExpenserevert($id)
    {
        $record = CampExpenseBill::findOrFail($id);

        $record->status = 'Pending';
        $record->remarks = null;
        $record->status_updated_at = now();
        $record->status_updated_by = Auth::id();
        $record->save();

        return back()->with('success', 'Status reverted to Pending.');
    }
    public function getTrainingUploads($districtId, $type)
    {
        $uploads = TrainingUpload::where('dist_id', $districtId)
            ->where('file_type', $type)
            ->get();

        $files = collect();

        foreach ($uploads as $upload) {

            // Normalize URL
            $urls = is_array($upload->onedrive_url)
                ? $upload->onedrive_url
                : [$upload->onedrive_url];

            // Normalize Path
            $paths = is_array($upload->onedrive_path)
                ? $upload->onedrive_path
                : [$upload->onedrive_path];

            foreach ($urls as $index => $url) {
                if (!$url) continue;

                $files->push([
                    'file_url'   => $url,
                    'file_path'  => $paths[$index] ?? $paths[0] ?? null,
                    'file_type'  => $upload->file_type,
                    'district'   => $upload->district->DSM_DSNM,
                    'created_at' => $upload->created_at,
                ]);
            }
        }

        return response()->json($files->values());
    }


}
