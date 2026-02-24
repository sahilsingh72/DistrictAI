<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Official;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Imports\OfficialsImport;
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
            $district = District::select('DSM_DSCD', 'DSM_DSNM', 'DSM_training_date')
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
        
        Official::create([
            'dist_id' => $request->dist_id,
            'official_name' => $request->official_name,
            'designation' => $request->designation,
            'department' => $request->department,
            'email' => $request->email,
            'phone' => $request->phone,
        ])
        ->save();
        return back()->with('success','Official added successfully.');

    }

    public function viewOfficial()
    {
        $user = Auth::user();
        
        if ($user->role_id == 3) {
            $officials = Official::with('district')
                ->where('dist_id', $user->district_id)
                ->orderBy('official_name', 'asc')
                ->get();
        } else {
            $officials = Official::with('district')
                ->orderBy('official_name', 'asc')
                ->get();
        }

        return view('officials.viewofficial', compact('officials'));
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
            'email' => 'required|email|unique:officials_mst,email,' . $official->id,
            'phone' => 'required|digits:10|unique:officials_mst,phone,' . $official->id,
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

            $import = new OfficialsImport($request->dist_id);
            Excel::import($import, $request->file('excel_file'));
            if ($import->failures()->isNotEmpty()) {

                $errorMessages = [];

                foreach ($import->failures() as $failure) {
                    $row = $failure->row(); // row number
                    $errors = implode(', ', $failure->errors());

                    $errorMessages[] = "Row {$row}: {$errors}";
                }

                return back()->withErrors($errorMessages);
            }

            return back()->with('success', 'Officials imported successfully!');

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
    
}
