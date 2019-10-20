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

        $user = Auth::user();
        if ($user->roles[0]->name == 'pgo' || $user->roles[0]->name == 'ppo') {
            $data['baru'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->where('status', 0)->count();
            $data['proses'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->whereIn('status', [1,2])->count();
            $data['lulus'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->whereIn('status', [3,4])->count();
            $data['batal'] = $this->permohonan->getQuery()->where('pemohon_id', $user->id)->whereIn('status', [5,6,7,9])->count();
        } else {
        	$data['baru'] = $this->permohonan->getQuery()->where('status', 0)->count();
        	$data['proses'] = $this->permohonan->getQuery()->whereIn('status', [1,2])->count();
        	$data['lulus'] = $this->permohonan->getQuery()->whereIn('status', [3,4])->count();
        	$data['batal'] = $this->permohonan->getQuery()->whereIn('status', [5,6,7,9])->count();
        }


        return view('dashboard.index', compact('agensis', 'data'));
    }
}