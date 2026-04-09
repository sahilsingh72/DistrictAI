<?php

namespace App\Http\Controllers;

use App\Exports\OfficialsExport;
use App\Models\District;
use App\Models\Official;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Imports\OfficialsImport;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class OfficialController extends Controller
{
    public function addOfficial()
    {
        $user = Auth::user();
        $roleId = $user->role_id;

        $districts = collect();

        if ($roleId == 3) {
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date', 'participant_count')
                ->where('DSM_DSCD', $user->district_id)
                ->first();
        }else {
            $district = null;
        }
        
        return view('officials.addofficial', compact('district', 'districts'));
    }

    public function storeOfficial(Request $request)
    {
        $request->validate([
            'dist_id' => 'required|integer',
            'official_name' => 'required|string|max:150',
            'designation' => 'required|string|max:150',
            'department' => 'required|string|max:150',
            'email' => 'required|email|unique:officials_mst,email',
            'phone' => 'required|integer|digits:10|unique:officials_mst,phone',
        ]);

        $district = District::where('DSM_DSCD', $request->dist_id)->first();

        if (!$district) {
            return back()->with('error', 'District not found.');
        }

        $allowedLimit = $district->participant_count ?? 30;

        $currentCount = Official::where('dist_id', $request->dist_id)->count();

        if ($currentCount >= $allowedLimit) {
            return back()->with('error', 'Participant limit reached for this district.');
        }
            
        Official::create([
            'dist_id' => $request->dist_id,
            'official_name' => $request->official_name,
            'designation' => $request->designation,
            'department' => $request->department,
            'email' => $request->email,
            'phone' => $request->phone,
        ])
        ->save();
        return back()->with('success','Participant added successfully.');

    }

    public function viewOfficial()
    {
        $user = Auth::user();

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM','asc')
            ->get();
        
        
        if ($user->role_id == 3) {
            $officials = Official::with('district')
                ->where('dist_id', $user->district_id)
                ->orderBy('official_name', 'asc')
                ->get();
        } else {
            $officials = collect();
        }

        return view('officials.viewofficial', compact('officials', 'districts'));
    }

    public function editOfficial($id)
    {
        $official = Official::findOrFail($id);

        return response()->json($official);
    }

    public function updateOfficial(Request $request, $id)
    {
        $official = Official::findOrFail($id);

        $request->validate([
            'official_name' => 'required|string|max:150',
            'designation' => 'required|string|max:150',
            'department' => 'required|string|max:150',
            'email' => [
                'required',
                'email',
                Rule::unique('officials_mst', 'email')->ignore($official->id),
            ],
            'phone' => [
                'required',
                'digits:10',
                Rule::unique('officials_mst', 'phone')->ignore($official->id),
            ],
        ]);

        $official->update($request->only([
            'official_name',
            'designation',
            'department',
            'email',
            'phone'
        ]));

        return back()->with('success', 'Official updated successfully.');
    }
    public function destroy($id)
    {
        $official = Official::findOrFail($id);

        // Only district user can delete their own district official
        if (Auth::user()->role_id == 3) {
            if ($official->dist_id != Auth::user()->district_id) {
                return back()->with('error', 'Unauthorized action.');
            }
        }

        $official->delete();

        return back()->with('success', 'Official deleted successfully.');
    }

    public function importOfficialPage()
    {
        $user = Auth::user();
        $district = null;

        if ($user->role_id == 3) {
            $district = District::where('DSM_DSCD', $user->district_id)
                ->first();
        }

        return view('officials.importofficial', compact('district'));
    }
    public function importOfficial(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:5120',
            'dist_id' => 'required|integer'
        ]);

        try {
            $district = District::where('DSM_DSCD', $request->dist_id)->first();

            if (!$district) {
                return back()->with('error', 'District not found.');
            }

            $allowedLimit = $district->participant_count ?? 30;

            $currentCount = Official::where('dist_id', $request->dist_id)->count();

            $data = Excel::toArray([], $request->file('excel_file'));
            $excelRows = count($data[0]) - 1;

            if (($currentCount + $excelRows) > $allowedLimit) {

                return back()->with('error',
                    "Participant limit reached for this district."
                );
            }

            $import = new OfficialsImport($request->dist_id);
            Excel::import($import, $request->file('excel_file'));
            if ($import->failures()->isNotEmpty()) {

                $errorMessages = [];

                foreach ($import->failures() as $failure) {
                    $row = $failure->row();
                    $errors = implode(', ', $failure->errors());

                    $errorMessages[] = "Row {$row}: {$errors}";
                }

                return back()->withErrors($errorMessages);
            }

            return back()->with('success', 'Participants imported successfully!');

        } catch (ValidationException $e) {

            $failures = $e->failures();

            $errorMessages = [];

            foreach ($failures as $failure) {
                $row = $failure->row();
                $errors = implode(', ', $failure->errors());

                $errorMessages[] = "Row {$row}: {$errors}";
            }

            return back()->withErrors($errorMessages);

        } catch (\Exception $e) {
            return back()->with('error', 'Import failed. Please check file format.');
        }
    }
    public function filterOfficial(Request $request)
    {
        $user = Auth::user();

        $query = Official::with('district');

        if ($user->role_id == 3) {
            $query->where('dist_id', $user->district_id);
        } else {
            // Other roles filter by selected district
            if ($request->district_id) {
                $query->where('dist_id', $request->district_id);
            } else {
                // If no district selected for role 1/2/5 → return empty
                return response()->json([]);
            }
        }
        
        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('official_name', 'like', "%{$search}%")
                ->orWhere('designation', 'like', "%{$search}%")
                ->orWhere('department', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhereHas('district', function ($d) use ($search) {
                    $d->where('DSM_DSNM', 'like', "%{$search}%");
                });
            });
        }

        $officials = $query->orderBy('official_name')->get();

        return response()->json($officials);
    }

    public function exportOfficials()
    {
        $user = Auth::user();
        $districtId = $user->role_id == 3 ? $user->district_id : null;
        $fileName = $districtId
            ? "participants_district_{$districtId}.xlsx"
            : 'all_participants.xlsx';

        return Excel::download(new OfficialsExport($districtId), $fileName);
    }
    
}
