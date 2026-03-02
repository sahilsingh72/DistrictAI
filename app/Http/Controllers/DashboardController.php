<?php

namespace App\Http\Controllers;

use App\Models\Coordinator;
use App\Models\District;
use App\Models\Official;
use App\Services\OneDriveService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $oneDrive;

    public function __construct(OneDriveService $oneDrive)
    {
        $this->oneDrive = $oneDrive;
    }
    public function dashboard()
    {
        $user = Auth::user();
        $role = $user->role_id;

        $distCount = District::count();
        if($role == 1 || $role == 2 || $role == 5) {
            $coordinatorCount = Coordinator::count();
            $officialCount = Official::count();
        } else {
            $coordinatorCount = Coordinator::whereHas('district', function ($query) use ($user) {
                $query->where('dist_id', $user->district_id);
            })->count();
            $officialCount = Official::whereHas('district', function ($query) use ($user) {
                $query->where('dist_id', $user->district_id);
            })->count();
        }

        $districts = District::whereNotNull('DSM_training_date')->get();

        $colors = [
            '#4f46e5', '#16a34a', '#dc2626',
            '#ea580c', '#0891b2', '#7c3aed',
            '#be123c', '#15803d', '#b45309'
        ];

        $events = $districts->map(function ($district, $index) use ($colors) {
            return [
                'title' => $district->DSM_DSNM,
                'district_id' => $district->DSM_DSCD,
                'start' => $district->DSM_training_date,
                'color' => $colors[$index % count($colors)],
            ];
        });

        $today = Carbon::today();

        $total = $districts->count();

        $completed = District::whereDate('DSM_training_date', '<', $today)->count();
        $pending = District::whereDate('DSM_training_date', $today)->count();
        $remaining = District::whereDate('DSM_training_date', '>', $today)->count();

        $completedPercent = $total > 0 ? round(($completed / $total) * 100) : 0;
        $pendingPercent = $total > 0 ? round(($pending / $total) * 100) : 0;
        $remainingPercent = $total > 0 ? round(($remaining / $total) * 100) : 0;

        $upcomingTrainings = District::whereDate('DSM_training_date', '>=', $today)
            ->orderBy('DSM_training_date', 'asc')
            ->take(5)
            ->get();

        return view('dashboard', [
            'events'            => $events,
            'upcomingTrainings' => $upcomingTrainings,
            'total'             => $total,
            'completed'         => $completed,
            'pending'           => $pending,
            'remaining'         => $remaining,
            'completedPercent'  => $completedPercent,
            'pendingPercent'    => $pendingPercent,
            'remainingPercent'  => $remainingPercent,
            'coordinatorCount'  => $coordinatorCount,
            'distCount'         => $distCount,
            'officialCount'     => $officialCount,
        ]);
    }


}
