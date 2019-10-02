<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Repository\PermohonanRepository;

class LaporanController extends Controller
{
	protected $permohonan;

    public function __construct(
    	PermohonanRepository $permohonan
    ){
        $this->permohonan = $permohonan;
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

		$penugasans = [
			['name' => 'A1', 'value' => false],
			['name' => 'A2', 'value' => false],
			['name' => 'A3', 'value' => false],
			['name' => 'A4', 'value' => false],
			['name' => 'B1', 'value' => false],
			['name' => 'B2', 'value' => false],
			['name' => 'B3', 'value' => false],
			['name' => 'B4', 'value' => false],
			['name' => 'C1', 'value' => false],
			['name' => 'C2', 'value' => false],
			['name' => 'D1', 'value' => false],
			['name' => 'D2', 'value' => false],
			['name' => 'D3', 'value' => false],
			['name' => 'D4', 'value' => false],
		];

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
		foreach ($penugasans as $key => $fi) {
			foreach ($months as $key2 => $mo) {
				$count = 0;
				foreach ($permohonan as $key3 => $mohon) {
					if($mo['month'] == $mohon->month)
					{
						if($mohon->penugasan[0]->kod_penugasan == $fi['name'])
						{
							$count++;
						}
					}
				}
				$data[$key]['name'] = $fi['name'];
				$data[$key]['name_small'] = strtolower($fi['name']);
				$data[$key]['month'][$mo['name']] = $count;
			}
		}

		return $data;

    }

    public function statistik($value='')
    {
    	return view('laporan.statistik.index');
    }
}
