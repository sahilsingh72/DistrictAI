<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrainerController extends Controller
{
    public function addTrainer()
    {
        $districts = District::orderBy('DSM_DSNM')->get();

        return view('trainer.addtrainer', compact( 'districts'));
    }

    public function storeTrainer(Request $request)
    {
        $request->validate([
            'trainer_name' => 'required|string|max:255',
            'email' => 'required|email|unique:trainer_mst,email',
            'phone' => 'required|integer|digits:10',
            'districts' => 'required|array'
        ]);

        $trainer = Trainer::create([
            'trainer_name' => $request->trainer_name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        $trainer->districts()->attach($request->districts);

        return redirect()->back()->with('success', 'Trainer added successfully');

    }

    public function viewTrainer()
    {

        $districts = District::select('DSM_DSCD', 'DSM_DSNM')
            ->orderBy('DSM_DSNM', 'asc')
            ->get();
            
        $trainers = Trainer::with('districts')
            ->orderBy('trainer_name')
            ->get();

        return view('trainer.viewtrainer', compact('districts', 'trainers'));
    }

    public function editTrainer($id)
    {
        $trainer = Trainer::with('districts')->findOrFail($id);

        return response()->json($trainer);
    }

    public function updateTrainer(Request $request, $id)
    {
        $trainer = Trainer::findOrFail($id);

        $request->validate([
            'trainer_name' => 'required|string|max:255',
            'email' => 'required|email|unique:trainer_mst,email,' . $id . ',id',
            'phone' => 'required|digits:10',
            'districts' => 'required|array'
        ]);

        DB::beginTransaction();

        try {

            $trainer->update([
                'trainer_name' => $request->trainer_name,
                'email' => $request->email,
                'phone' => $request->phone
            ]);

            // sync districts
            $trainer->districts()->sync($request->districts);

            DB::commit();

            return redirect()->route('trainer.view')
                ->with('success','Trainer updated successfully');

        } catch (\Exception $e){

            DB::rollBack();

            return back()->with('error','Update failed');
        }

    }
    

}
