<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\AgensiRepository;
use App\Models\Repository\PermohonanRepository;

class DashboardController extends Controller
{

	protected $permohonan;
	protected $agensi;

    function __construct(PermohonanRepository $permohonan, AgensiRepository $agensi)
    {
    	$this->permohonan = $permohonan;
    	$this->agensi = $agensi;
    }

    public function index(Request $request)
    {
    	$agensis = $this->agensi->getJsGridCategory();

        if ($request->wantsJson()) {
            return $this->permohonan->jsGrid($request);
        }


        $month = Carbon::now()->format('m');
        $year = Carbon::now()->format('Y');
        $user = Auth::user();

        $data = [];
        foreach ($user->roles as $key => $value) {
            array_push($data,$value->name);
        }

        if ((in_array("pgo", $data)) || (in_array("ppo", $data))) {
            $data['baru'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->where('status', 0)->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
            $data['proses'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->whereIn('status', [1,2])->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
            $data['lulus'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->whereIn('status', [3,4])->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
            $data['batal'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->whereIn('status', [5,6,7,9])->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
        } else {
        	$data['baru'] = $this->permohonan->getQuery()->where('status', 0)->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
        	$data['proses'] = $this->permohonan->getQuery()->whereIn('status', [1,2])->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
        	$data['lulus'] = $this->permohonan->getQuery()->whereIn('status', [3,4])->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
        	$data['batal'] = $this->permohonan->getQuery()->whereIn('status', [5,6,7,9])->whereMonth('tarikh_penugasan', $month)->whereYear('tarikh_penugasan', $year)->count();
        }


        return view('dashboard.v2.index', compact('agensis', 'data'));
    }
}
