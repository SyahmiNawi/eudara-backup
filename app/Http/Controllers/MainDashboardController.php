<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\AircraftStatusRepository;

class MainDashboardController extends Controller
{
    protected $status;
    protected $pesawat;

    public function __construct(
        AircraftStatusRepository $status,
        PesawatRepository $pesawat
    ) {
        $this->status = $status;
        $this->pesawat = $pesawat;
    }

    public function index(Request $request)
    {
        $statuses = $this->status->getQuery()->with('pesawat')->get();
        return view('main_dashboard.index', compact('statuses'));
    }
}
