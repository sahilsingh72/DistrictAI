<?php

namespace App\Http\Controllers;

use App\Models\Coordinator;
use App\Models\District;
use App\Models\TrainingUpload;
use Illuminate\Support\Facades\Auth;

class DistrictController extends Controller
{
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

        return view('district.districtdetails', compact('district', 'uploads', 'coordinators'));
    }

}
