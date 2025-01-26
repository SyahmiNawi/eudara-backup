<?php

namespace App\Http\Controllers;

use App\Models\AircraftStatusHistory;
use Illuminate\Http\Request;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\AircraftStatusRepository;
use App\Models\Repository\DroneStatusRepository;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MainDashboardController extends Controller
{
    protected $status;
    protected $pesawat;
    protected $drone_status;

    public function __construct(
        AircraftStatusRepository $status,
        PesawatRepository $pesawat,
        DroneStatusRepository $drone_status
    ) {
        $this->status = $status;
        $this->pesawat = $pesawat;
        $this->drone_status = $drone_status;
    }

    public function index(Request $request)
    {
        $statuses = $this->status->getQuery()->with('pesawat')->orderBy('status', 'desc')->get();

        //get this month total days
        $totalDays = Carbon::now()->daysInMonth;
        $monthPercentage = 100 * $totalDays;
        //loop statuses
        $currentMonth = Carbon::now()->format('Y-m');
        foreach ($statuses as $key => $value) {
            $aircraftStatusHistory = DB::table('aircraft_status_history')->where('aircraft_status_id', '=', $value->id)
                ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = '{$currentMonth}'")
                ->join(
                    DB::raw('(SELECT DATE(created_at) as date, MAX(created_at) as max_created_at FROM aircraft_status_history GROUP BY DATE(created_at)) as latest_history'),
                    function ($join) {
                        $join->on(DB::raw('DATE(aircraft_status_history.created_at)'), '=', 'latest_history.date')
                            ->on('aircraft_status_history.created_at', '=', 'latest_history.max_created_at');
                    }
                )
                ->select('aircraft_status_history.*')
                ->get();

            $addedPercentage = 0;
            foreach ($aircraftStatusHistory as $key2 => $value2) {
                $addedPercentage += $value2->percentage ?? 0;
            }

            $statuses[$key]['current_percentage'] = $addedPercentage;
            $statuses[$key]['monthly_percentage'] = ($addedPercentage / $monthPercentage) * 100;
        }

        return view('main_dashboard.v2.index', compact('statuses'));
    }

    public function drone(Request $request) {
        $statuses = $this->drone_status->getQuery()->with('drone')->orderBy('status', 'desc')->get();

        return view('main_dashboard.v2.drone', compact('statuses'));
    }
}
