<?php

namespace App\Http\Controllers;

use App\Models\Coordinator;
use App\Models\District;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CoordinatorController extends Controller
{
    public function addCoordinator()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = collect();

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
        }else {
            $district = null;
        }
        
        return view('coordinator.addcoordinator', compact('district', 'districts'));
    }

    public function storeCoordinator(Request $request)
    {
        $request->validate([
            'coordinator_name' => 'required|string|max:255',
            'email' => 'required|email|unique:coordinator_mst,email',
            'phone' => 'required|integer|digits:10',
            'whatsapp_number' => 'required|integer|digits:10',
            'address' => 'required|string|max:500',
            'pincode' => 'required|integer|digits:6',
            'photo' => 'required|image|max:5120',
            // 'cv'    => 'required|mimes:pdf|max:5120',
        ]);

        //  LIMIT CHECK
        $coordinatorCount = Coordinator::where('dist_id', $request->dist_id)->count();

        if ($coordinatorCount >= 4) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Maximum 4 coordinators are allowed per district.');
        }

        DB::beginTransaction();

        try {

            $user = User::create([
                'name'        => ucwords(strtolower($request->coordinator_name)),
                'email'       => strtolower($request->email),
                'district_id' => $request->dist_id,
                'password'    => Hash::make('Coordinator@okcl'),
                'role_id'     => 4, 
            ]);

            $data = $request->except([
                // 'education_certificates',
                'photo',
                // 'cv',
                // 'aadhar_card'
            ]);
            
            $data['user_id'] = $user->id;

            if ($request->highest_qual === 'Other') {
                $data['highest_qual'] = $request->other_qualification;
            }

            $distname = District::where('DSM_DSCD', $request->dist_id)->value('DSM_DSNM');
            $coordinatorName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->coordinator_name);

            $folder = 'manpower/coordinators/' . $distname . '/' . $coordinatorName . '/';

            if ($request->hasFile('photo')) {
                $data['photo'] = $request->file('photo')->store($folder, 'public');
            }

            // if ($request->hasFile('cv')) {
            //     $data['cv'] = $request->file('cv')->store($folder, 'public');
            // }

            // if ($request->hasFile('aadhar_card')) {
            //     $data['aadhar_card'] =
            //         $request->file('aadhar_card')->store($folder, 'public');
            // }

            // if ($request->hasFile('education_certificates')) {

            //     $certificates = [];

            //     foreach ($request->file('education_certificates') as $file) {
            //         $certificates[] = $file->store($folder, 'public');
            //     }

            //     $data['education_certificates'] = $certificates;
            // }
        
            Coordinator::create($data);
            DB::commit();

            return redirect()->route('coordinator.view')
                ->with('success', 'Coordinator and user account created successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }

    }

    public function viewCoordinator()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();
        
        $coordinators = Coordinator::with('district')
            ->where(function ($query) use ($roleId, $user) {
                if ($roleId == 3) {
                    $query->where('dist_id', $user->district_id);
                }
            })
            ->orderBy(District::select('DSM_DSNM')
                ->whereColumn('dst_mst01.DSM_DSCD', 'coordinator_mst.dist_id')
            )
            ->get();

        return view('coordinator.viewcoordinator', compact('coordinators', 'districts'));
    }

    public function editCoordinator($id)
    {
        $coordinator = Coordinator::findOrFail($id);

        return response()->json($coordinator);
    }

    public function updateCoordinator(Request $request, $id)
    {
        $coordinator = Coordinator::findOrFail($id);

        $request->validate([
            'coordinator_name' => 'required|string|max:255',
            'email' => 'required|email|unique:coordinator_mst,email,' . $id . ',coordinator_id'
                        . '|unique:users,email,' . $coordinator->user_id,
            'phone' => 'required|digits:10',
            'whatsapp_number' => 'nullable|digits:10',
            'address' => 'nullable|string|max:500',
            'pincode' => 'nullable|digits:6',
            'photo' => 'nullable|image|max:5120',
            // 'cv' => 'nullable|mimes:pdf|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $data = $request->only([
                'coordinator_name',
                'email',
                'phone',
                'whatsapp_number',
                'address',
                'pincode',
                'highest_qual'
            ]);

            if ($request->highest_qual === 'Other') {
                $data['highest_qual'] = $request->other_qualification;
            }

            $coordinatorName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->coordinator_name);

            $folder = 'manpower/coordinators/' . ($coordinator->district->DSM_DSNM ?? 'general') . '/' . $coordinatorName . '/';

            // Update Photo
            if ($request->hasFile('photo')) {

                if ($coordinator->photo && Storage::disk('public')->exists($coordinator->photo)) {
                    Storage::disk('public')->delete($coordinator->photo);
                }

                $data['photo'] = $request->file('photo')->store($folder, 'public');
            }

            // Update CV
            // if ($request->hasFile('cv')) {

            //     if ($coordinator->cv && Storage::disk('public')->exists($coordinator->cv)) {
            //         Storage::disk('public')->delete($coordinator->cv);
            //     }

            //     $data['cv'] = $request->file('cv')->store($folder, 'public');
            // }

            // Update Aadhar
            // if ($request->hasFile('aadhar_card')) {

            //     if ($coordinator->aadhar_card && Storage::disk('public')->exists($coordinator->aadhar_card)) {
            //         Storage::disk('public')->delete($coordinator->aadhar_card);
            //     }

            //     $data['aadhar_card'] = $request->file('aadhar_card')->store($folder, 'public');
            // }

            // Update Education Certificates
            // if ($request->hasFile('education_certificates')) {

            //     if (!empty($coordinator->education_certificates)) {
            //         foreach ($coordinator->education_certificates as $file) {
            //             Storage::disk('public')->delete($file);
            //         }
            //     }

            //     $certificates = [];

            //     foreach ($request->file('education_certificates') as $file) {
            //         $certificates[] = $file->store($folder, 'public');
            //     }

            //     $data['education_certificates'] = $certificates;
            // }

            $coordinator->update($data);
    
            if ($coordinator->user_id) {
    
                User::where('id', $coordinator->user_id)->update([
                    'name'  => $data['coordinator_name'],
                    'email' => $data['email'],
                ]);
            }
    
            DB::commit();
    
            return redirect()->route('coordinator.view')
                ->with('success', 'Coordinator and user updated successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong while updating.');
        }

    }
    public function filterCoordinator(Request $request)
    {
        $query = Coordinator::with('district');

        if ($request->district_id) {
            $query->where('dist_id', $request->district_id);
        }

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('coordinator_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('highest_qual', 'like', "%{$search}%")
                ->orWhereHas('district', function ($d) use ($search) {
                        $d->where('DSM_DSNM', 'like', "%{$search}%");
                });
            });
        }
        $rows = $request->rows_per_page ?? 10;

        $coordinators = $query
            ->orderBy(
                District::select('DSM_DSNM')
                    ->whereColumn('dst_mst01.DSM_DSCD', 'coordinator_mst.dist_id')
            )
            ->orderBy('coordinator_name')
            ->paginate($rows);
            // ->limit($rows)
            // ->get();

        return response()->json($coordinators);
    }

    

}
