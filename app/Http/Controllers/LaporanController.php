<?php

namespace App\Http\Controllers;

use App\Models\Agensi;
use App\Models\Negeri;
use App\Models\Pesawat;
use App\Models\Pengkalan;
use App\Models\Penugasan;
use App\Models\FlyingCrew;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\PenugasanKategori;
use App\Models\Repository\RoleRepository;
use App\Models\Repository\UserRepository;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\LaporanUdaraRepository;

class LaporanController extends Controller
{
	protected $role;
	protected $user;
    protected $permohonan;
	protected $udara;

    public function __construct(
    	RoleRepository $role,
    	PermohonanRepository $permohonan,
    	UserRepository $user,
        LaporanUdaraRepository $udara
    ){
        $this->permohonan = $permohonan;
        $this->role = $role;
        $this->user = $user;
        $this->udara = $udara;
    }

    function statistikData(Request $request)
    {
    	$start = Carbon::parse($request->start);
    	$end = Carbon::parse($request->end);
    	if($request->start != '' & $request->end != '')
    	{
    		$permohonan = $this->permohonan->getQuery()->select('id', 'tarikh_penugasan')->with('penugasan')->whereBetween('tarikh_penugasan', [$start, $end])->get();
    	} elseif ($request->start != '' & $request->end == '') {
    		$permohonan = $this->permohonan->getQuery()->select('id', 'tarikh_penugasan')->with('penugasan')->whereDate('tarikh_penugasan','>=',$start)->get();
    	} elseif ($request->start == '' & $request->end != '') {
    		$permohonan = $this->permohonan->getQuery()->select('id', 'tarikh_penugasan')->with('penugasan')->whereDate('tarikh_penugasan','<=',$end)->get();
    	} elseif ($request->start == '' & $request->end == '') {
    		$permohonan = $this->permohonan->getQuery()->select('id', 'tarikh_penugasan')->with('penugasan')->get();
    	}

        $kategoris = PenugasanKategori::with(['penugasan' => function ($query) {
            // $query->where('active', 1);
        }])->get();

		$months = [
			['month' => '01', 'name' => 'jan'],
			['month' => '02', 'name' => 'feb'],
			['month' => '03', 'name' => 'mac'],
			['month' => '04', 'name' => 'apr'],
			['month' => '05', 'name' => 'may'],
			['month' => '06', 'name' => 'jun'],
			['month' => '07', 'name' => 'jul'],
			['month' => '08', 'name' => 'aug'],
			['month' => '09', 'name' => 'sep'],
			['month' => '10', 'name' => 'oct'],
			['month' => '11', 'name' => 'nov'],
			['month' => '12', 'name' => 'dec'],
		];

		$data = [];


        foreach ($kategoris as $key => $kategori) {
            foreach ($kategori->penugasan as $key => $fi) {
                foreach ($months as $key2 => $mo) {
                    $count = 0;
                    foreach ($permohonan as $key3 => $mohon) {
                        if($mo['month'] == $mohon->month)
                        {
                            if($mohon->penugasan[0]->kod_penugasan == $fi['kod_penugasan'])
                            {
                                $count++;
                            }
                        }
                    }
                    $data[$kategori->penugasan_kategori][$key]['name'] = $fi['kod_penugasan'];
                    $data[$kategori->penugasan_kategori][$key]['nama_penugasan'] = $fi['nama_penugasan'];
                    $data[$kategori->penugasan_kategori][$key]['fullname'] = $fi['kategori_kod'];
                    $data[$kategori->penugasan_kategori][$key]['kod_small'] = strtolower($fi['kod_penugasan']);
                    $data[$kategori->penugasan_kategori][$key]['month'][$mo['name']] = $count;
                    // $data[$key]['kategori_kod'] = $fi['kategori_kod'];
                }
            }
        }

		return $data;

    }

    public function statistik($value='')
    {
    	return view('laporan.statistik.v2.index');
    }



    public function flyingHour()
    {
    	$pilot = $this->user->getQuery()->withRole('pilot')->get();
    	$aqm = $this->user->getQuery()->withRole('aqm')->get();
    	$paskub = $this->user->getQuery()->withRole('paskub')->get();

    	$merge = $pilot->merge($aqm);
    	$pegawai = $merge->merge($paskub);

    	return view('laporan.flying.v2.index', compact('pegawai'));
    }

    public function flyingData(Request $request)
    {
    	$start = Carbon::parse($request->start);
    	$end = Carbon::parse($request->end);
    	$user = $this->user->getQuery()->with('greds')->where('id', $request->id)->first();
    	$records = FlyingCrew::with(
    		'laporan_udara.mission_brief.tugas_pesawat.penugasan_pesawat.permohonan',
    		'laporan_udara.mission_brief.tugas_pesawat.pesawat'
    	)->where('user_id', $request->id);

    	if($request->start != '' && $request->end != '')
    	{
    		$records = $records->whereBetween('mission_date', [$start, $end]);
    	} elseif ($request->start != '' && $request->end == '') {
    		$records = $records->whereDate('mission_date','>=',$start);
    	} elseif ($request->start == '' && $request->end != '') {
    		$records = $records->whereDate('mission_date','<=',$end);
    	}

    	$records = $records->get();

    	return view('laporan.flying.table', compact('user','records'));
    }

    public function janaData(Request $request)
    {
        // dd($request->all());
        $start = Carbon::parse($request->start);
        $end = Carbon::parse($request->end);
        $permohonan = $this->permohonan->getQuery()->whereIn('status', [4,8])->has('penugasan_pesawat.pesawat');

        if($request->start != null && $request->end != null)
        {
            $permohonan = $permohonan->whereBetween('tarikh_penugasan', [$start, $end]);
        } elseif ($request->start != null && $request->end == null) {
            $permohonan = $permohonan->whereDate('tarikh_penugasan','>=',$start);
        } elseif ($request->start == null && $request->end != null) {
            $permohonan = $permohonan->whereDate('tarikh_penugasan','<=',$end);
        }

        if(count($request->pesawat) > 0)
        {
            $permohonan = $permohonan->whereHas('penugasan_pesawat.pesawat.pesawat', function($query3) use ($request){
                $query3->whereIn('id', $request->pesawat);
            });
        }

        if(count($request->base) > 0)
        {
            $permohonan = $permohonan->whereIn('tindakan_pengkalan', $request->base);
        }

        if(count($request->agensi) > 0)
        {
            $permohonan = $permohonan->whereIn('agensi_id', $request->agensi);
        }

        if(count($request->state) > 0)
        {
            $permohonan = $permohonan->whereIn('negeri_id', $request->state);
        }

        $permohonan = $permohonan->with(['penugasan_pesawat.pesawat.pesawat', 'penugasan_pesawat.pesawat.brief.crew.user', 'penugasan_pesawat.pesawat.pegawai', 'agensi', 'negeri', 'pengkalan', 'peraku'])->get();

        return view('laporan.jana.table', compact('permohonan'));


    // 		$permohonan = $this->permohonan->getQuery()
    // 		->where('tindakan_pengkalan', 1)
    // 		->where('agensi_id', 1)
    // 		->where('negeri_id', 1)
    // 		->whereHas('penugasan_pesawat.pesawat.pesawat', function($query3){
				// 	$query3->where('id', 3);
				// })
    // 		->with(['penugasan_pesawat.pesawat.pesawat', 'penugasan_pesawat.pesawat.brief.crew', 'penugasan_pesawat.pesawat.pegawai'])
    // 		->get();
    }

    public function jana()
    {
        $bases = Pengkalan::get();
        $pesawats = Pesawat::get();
        $agensis = Agensi::get();
        $negeris = Negeri::get();

        return view('laporan.jana.v2.index', compact('bases', 'pesawats', 'agensis', 'negeris'));
    }

    public function sortie()
    {
        return view('laporan.sortie.v2.index');
    }

    public function sortieData(Request $request)
    {
        if($request->type == 1)
        {
            $sortie = $this->udara->getQuery()->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan', function($query3) use ($request){
                $query3->whereMonth('tarikh_penugasan', '>=', $request->bulan_mula)->whereMonth('tarikh_penugasan', '<=', $request->bulan_akhir)->whereYear('tarikh_penugasan', $request->tahun);
            })->get();;

            $kategoris = PenugasanKategori::with(['penugasan' => function ($query) {
                // $query->where('active', 1);
            }])->get();

            $months = [
                ['month' => '01', 'name' => 'jan'],
                ['month' => '02', 'name' => 'feb'],
                ['month' => '03', 'name' => 'mac'],
                ['month' => '04', 'name' => 'apr'],
                ['month' => '05', 'name' => 'may'],
                ['month' => '06', 'name' => 'jun'],
                ['month' => '07', 'name' => 'jul'],
                ['month' => '08', 'name' => 'aug'],
                ['month' => '09', 'name' => 'sep'],
                ['month' => '10', 'name' => 'oct'],
                ['month' => '11', 'name' => 'nov'],
                ['month' => '12', 'name' => 'dec'],
            ];

            $data = [];

            foreach ($kategoris as $key => $kategori) {
                foreach ($kategori->penugasan as $key => $fi) {
                    foreach ($months as $key2 => $mo) {
                        $count = 0;
                        foreach ($sortie as $key3 => $sort) {
                            if($mo['month'] == $sort->month)
                            {
                                if($sort->kod_penugasan == $fi['kod_penugasan'])
                                {
                                    $count = $count + ($sort->sortie ?? 0);
                                }
                            }
                        }

                        $data[$kategori->penugasan_kategori][$key]['name'] = $fi['kod_penugasan'];
                        $data[$kategori->penugasan_kategori][$key]['nama_penugasan'] = $fi['nama_penugasan'];
                        $data[$kategori->penugasan_kategori][$key]['fullname'] = $fi['kategori_kod'];
                        $data[$kategori->penugasan_kategori][$key]['kod_small'] = strtolower($fi['kod_penugasan']);
                        $data[$kategori->penugasan_kategori][$key]['month'][$mo['name']] = $count;
                    }
                }
            }

            return $data;
        } else {
            $sortie = $this->udara->getQuery()->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan', function($query3) use ($request){
                $query3->whereYear('tarikh_penugasan', '>=', $request->tahun_mula)->whereYear('tarikh_penugasan', '<=', $request->tahun_akhir);
            })->get();

            $months = [
                ['month' => '01', 'name' => 'jan'],
                ['month' => '02', 'name' => 'feb'],
                ['month' => '03', 'name' => 'mac'],
                ['month' => '04', 'name' => 'apr'],
                ['month' => '05', 'name' => 'may'],
                ['month' => '06', 'name' => 'jun'],
                ['month' => '07', 'name' => 'jul'],
                ['month' => '08', 'name' => 'aug'],
                ['month' => '09', 'name' => 'sep'],
                ['month' => '10', 'name' => 'oct'],
                ['month' => '11', 'name' => 'nov'],
                ['month' => '12', 'name' => 'dec'],
            ];

            $year = [];

            for ($i=$request->tahun_mula; $i <= $request->tahun_akhir ; $i++) {
                array_push($year, (int)$i);
            }

            $data = [];
            foreach ($year as $key => $y) {
                foreach ($months as $key2 => $m) {
                    $count = 0;
                    foreach ($sortie as $key3 => $sort) {
                        if($m['month'] == $sort->month && $y == $sort->year)
                        {
                            $count = $count + ($sort->sortie ?? 0);
                        }
                    }
                    // $data[$y][$m['name']] = $count;
                    $data[$key]['year'] = $y;
                    $data[$key]['data'][$m['name']] = $count;
                }
            }

            return $data;
        }
    }

    public function fly()
    {
        return view('laporan.flying_hours.v2.index');
    }

    public function flyData(Request $request)
    {
        if($request->type == 1)
        {
            $sortie = $this->udara->getQuery()->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan', function($query3) use ($request){
                $query3->whereMonth('tarikh_penugasan', '>=', $request->bulan_mula)->whereMonth('tarikh_penugasan', '<=', $request->bulan_akhir)->whereYear('tarikh_penugasan', $request->tahun);
            })->get();;

            $kategoris = PenugasanKategori::with(['penugasan' => function ($query) {
                // $query->where('active', 1);
            }])->get();

            $months = [
                ['month' => '01', 'name' => 'jan'],
                ['month' => '02', 'name' => 'feb'],
                ['month' => '03', 'name' => 'mac'],
                ['month' => '04', 'name' => 'apr'],
                ['month' => '05', 'name' => 'may'],
                ['month' => '06', 'name' => 'jun'],
                ['month' => '07', 'name' => 'jul'],
                ['month' => '08', 'name' => 'aug'],
                ['month' => '09', 'name' => 'sep'],
                ['month' => '10', 'name' => 'oct'],
                ['month' => '11', 'name' => 'nov'],
                ['month' => '12', 'name' => 'dec'],
            ];

            $data = [];

            foreach ($kategoris as $key => $kategori) {
                foreach ($kategori->penugasan as $key => $fi) {
                    foreach ($months as $key2 => $mo) {
                        $count = 0;
                        foreach ($sortie as $key3 => $sort) {
                            if($mo['month'] == $sort->month)
                            {
                                if($sort->kod_penugasan == $fi['kod_penugasan'])
                                {
                                    $count = $count + ($sort->flying_hour ?? 0);
                                }
                            }
                        }

                        $data[$kategori->penugasan_kategori][$key]['name'] = $fi['kod_penugasan'];
                        $data[$kategori->penugasan_kategori][$key]['nama_penugasan'] = $fi['nama_penugasan'];
                        $data[$kategori->penugasan_kategori][$key]['fullname'] = $fi['kategori_kod'];
                        $data[$kategori->penugasan_kategori][$key]['kod_small'] = strtolower($fi['kod_penugasan']);
                        $data[$kategori->penugasan_kategori][$key]['month'][$mo['name']] = $count;
                    }
                }
            }

            return $data;
        } else {
            $sortie = $this->udara->getQuery()->whereHas('mission_brief.tugas_pesawat.penugasan_pesawat.permohonan', function($query3) use ($request){
                $query3->whereYear('tarikh_penugasan', '>=', $request->tahun_mula)->whereYear('tarikh_penugasan', '<=', $request->tahun_akhir);
            })->get();

            $months = [
                ['month' => '01', 'name' => 'jan'],
                ['month' => '02', 'name' => 'feb'],
                ['month' => '03', 'name' => 'mac'],
                ['month' => '04', 'name' => 'apr'],
                ['month' => '05', 'name' => 'may'],
                ['month' => '06', 'name' => 'jun'],
                ['month' => '07', 'name' => 'jul'],
                ['month' => '08', 'name' => 'aug'],
                ['month' => '09', 'name' => 'sep'],
                ['month' => '10', 'name' => 'oct'],
                ['month' => '11', 'name' => 'nov'],
                ['month' => '12', 'name' => 'dec'],
            ];

            $year = [];

            for ($i=$request->tahun_mula; $i <= $request->tahun_akhir ; $i++) {
                array_push($year, (int)$i);
            }

            $data = [];
            foreach ($year as $key => $y) {
                foreach ($months as $key2 => $m) {
                    $count = 0;
                    foreach ($sortie as $key3 => $sort) {
                        if($m['month'] == $sort->month && $y == $sort->year)
                        {
                            $count = $count + ($sort->flying_hour ?? 0);
                        }
                    }
                    // $data[$y][$m['name']] = $count;
                    $data[$key]['year'] = $y;
                    $data[$key]['data'][$m['name']] = $count;
                }
            }

            return $data;
        }
    }
}
