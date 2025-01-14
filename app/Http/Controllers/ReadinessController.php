<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\ReadinessAircraft;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ReadinessRequest;
use App\Models\ReadinessAircraftHistory;
use App\Models\Repository\UserRepository;
use App\Models\Repository\PesawatRepository;
use App\Models\Repository\PengkalanRepository;
use App\Models\Repository\ReadinessRepository;
use App\Models\Repository\ReadinessHistoryRepository;

class ReadinessController extends Controller
{
    protected $readiness;
    protected $pengkalan;
    protected $pegawai;
    protected $pesawat;
    protected $history;

    public function __construct(
        ReadinessRepository $readiness,
        ReadinessHistoryRepository $history,
        PengkalanRepository $pengkalan,
        UserRepository $pegawai,
        PesawatRepository $pesawat
    ) {
        $this->readiness = $readiness;
        $this->pengkalan = $pengkalan;
        $this->pegawai = $pegawai;
        $this->pesawat = $pesawat;
        $this->history = $history;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->pengkalan->jsGrid($request);
        }

        $pengkalans = $this->pengkalan->getJsGridCategory();

        $today = date('Y-m-d ');
        $utara = $this->readiness->getQuery()->with(
            'pengkalan',
            'pegawai_operasi.jawatans',
            'pegawai_bertugas.jawatans',
            'bowser.jawatans',
            'opsroom.jawatans',
            'pemandu.jawatans',
            'pemandu_oc.jawatans',
            'pengelia.jawatans',
            'aircraft.pesawat',
            'aircraft.komander.jawatans',
            'aircraft.pilot.jawatans',
            'aircraft.engineer.jawatans',
            'aircraft.aqm1.jawatans',
            'aircraft.aqm2.jawatans',
            'aircraft.ketua_paskub.jawatans',
            'aircraft.paskub1.jawatans',
            'aircraft.paskub2.jawatans',
            'aircraft.paskub3.jawatans',
            'aircraft.paskub4.jawatans'
        )->where('pengkalan_id', 1)->whereDate('updated_at', Carbon::today())->first();
        $serawak = $this->readiness->getQuery()->with(
            'pengkalan',
            'pegawai_operasi.jawatans',
            'pegawai_bertugas.jawatans',
            'bowser.jawatans',
            'opsroom.jawatans',
            'pemandu.jawatans',
            'pemandu_oc.jawatans',
            'pengelia.jawatans',
            'aircraft.pesawat',
            'aircraft.komander.jawatans',
            'aircraft.pilot.jawatans',
            'aircraft.engineer.jawatans',
            'aircraft.aqm1.jawatans',
            'aircraft.aqm2.jawatans',
            'aircraft.ketua_paskub.jawatans',
            'aircraft.paskub1.jawatans',
            'aircraft.paskub2.jawatans',
            'aircraft.paskub3.jawatans',
            'aircraft.paskub4.jawatans'
        )->where('pengkalan_id', 2)->whereDate('updated_at', Carbon::today())->first();
        $tengah = $this->readiness->getQuery()->with(
            'pengkalan',
            'pegawai_operasi.jawatans',
            'pegawai_bertugas.jawatans',
            'bowser.jawatans',
            'opsroom.jawatans',
            'pemandu.jawatans',
            'pemandu_oc.jawatans',
            'pengelia.jawatans',
            'aircraft.pesawat',
            'aircraft.komander.jawatans',
            'aircraft.pilot.jawatans',
            'aircraft.engineer.jawatans',
            'aircraft.aqm1.jawatans',
            'aircraft.aqm2.jawatans',
            'aircraft.ketua_paskub.jawatans',
            'aircraft.paskub1.jawatans',
            'aircraft.paskub2.jawatans',
            'aircraft.paskub3.jawatans',
            'aircraft.paskub4.jawatans'
        )->where('pengkalan_id', 3)->whereDate('updated_at', Carbon::today())->first();

        return view('readiness.v2.index', compact('pengkalans', 'utara', 'serawak', 'tengah'));
    }

    public function pengkalan(Request $request, $id)
    {
        $request->request->add(['pengkalan_id' => $id]);
        if ($request->wantsJson()) {
            return $this->readiness->jsGrid($request);
        }

        $pengkalan = $this->pengkalan->find($id);

        return view('readiness.v2.pengkalan', compact('pengkalan', 'id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pengkalans = $this->pengkalan->getJsGridCategory();
        $pegawais = $this->pegawai->getQuery()->with('jawatans')->get();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('readiness.v2.form', compact('pengkalans', 'pegawais', 'pesawats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ReadinessRequest $request)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['created_by'] = $user->id;
        $input['date'] = Carbon::parse($input['date']);
        $readiness =  $this->readiness->create($input);

        if ($request->pesawat_id) {
            foreach ($request->pesawat_id as $key => $value) {
                ReadinessAircraft::create(
                    [
                        'readiness_id' => $readiness->id,
                        'pesawat_id' => $request->pesawat_id[$key] ?? null,
                        'lokasi_terkini' => $request->lokasi_terkini[$key] ?? '-',
                        'komander_id' => $request->komander_id[$key] != '-' ? $request->komander_id[$key] : null,
                        'pilot_id' => $request->pilot_id[$key] != '-' ? $request->pilot_id[$key] : null,
                        'engineer_id' => $request->engineer_id[$key] != '-' ? $request->engineer_id[$key] : null,
                        'aqm1_id' => $request->aqm1_id[$key] != '-' ? $request->aqm1_id[$key] : null,
                        'aqm2_id' => $request->aqm2_id[$key] != '-' ? $request->aqm2_id[$key] : null,
                        'ketua_paskub_id' => $request->ketua_paskub_id[$key] != '-' ? $request->ketua_paskub_id[$key] : null,
                        'paskub1_id' => $request->paskub1_id[$key] != '-' ? $request->paskub1_id[$key] : null,
                        'paskub2_id' => $request->paskub2_id[$key] != '-' ? $request->paskub2_id[$key] : null,
                        'paskub3_id' => $request->paskub3_id[$key] != '-' ? $request->paskub3_id[$key] : null,
                        'paskub4_id' => $request->paskub4_id[$key] != '-' ? $request->paskub4_id[$key] : null,
                    ]
                );
            }
        }

        $input2 = $request->all();
        $input2['created_by'] = $user->id;
        $input2['readiness_id'] = $readiness->id;
        $input2['date'] = Carbon::parse($input['date']);
        $history =  $this->history->create($input2);

        if ($request->pesawat_id) {
            foreach ($request->pesawat_id as $key => $value) {
                ReadinessAircraftHistory::create(
                    [
                        'readiness_id' => $history->id,
                        'pesawat_id' => $request->pesawat_id[$key] ?? null,
                        'lokasi_terkini' => $request->lokasi_terkini[$key] ?? '-',
                        'komander_id' => $request->komander_id[$key] != '-' ? $request->komander_id[$key] : null,
                        'pilot_id' => $request->pilot_id[$key] != '-' ? $request->pilot_id[$key] : null,
                        'engineer_id' => $request->engineer_id[$key] != '-' ? $request->engineer_id[$key] : null,
                        'aqm1_id' => $request->aqm1_id[$key] != '-' ? $request->aqm1_id[$key] : null,
                        'aqm2_id' => $request->aqm2_id[$key] != '-' ? $request->aqm2_id[$key] : null,
                        'ketua_paskub_id' => $request->ketua_paskub_id[$key] != '-' ? $request->ketua_paskub_id[$key] : null,
                        'paskub1_id' => $request->paskub1_id[$key] != '-' ? $request->paskub1_id[$key] : null,
                        'paskub2_id' => $request->paskub2_id[$key] != '-' ? $request->paskub2_id[$key] : null,
                        'paskub3_id' => $request->paskub3_id[$key] != '-' ? $request->paskub3_id[$key] : null,
                        'paskub4_id' => $request->paskub4_id[$key] != '-' ? $request->paskub4_id[$key] : null,
                    ]
                );
            }
        }

        return redirect()->route('aircrew_readiness.index')->withMessage('Aircraft Readiness berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $data = $this->readiness->getQuery()->with(
            'pengkalan',
            'pegawai_operasi.jawatans',
            'pegawai_bertugas.jawatans',
            'bowser.jawatans',
            'opsroom.jawatans',
            'pemandu.jawatans',
            'pemandu_oc.jawatans',
            'pengelia.jawatans',
            'aircraft.pesawat',
            'aircraft.komander.jawatans',
            'aircraft.pilot.jawatans',
            'aircraft.engineer.jawatans',
            'aircraft.aqm1.jawatans',
            'aircraft.aqm2.jawatans',
            'aircraft.ketua_paskub.jawatans',
            'aircraft.paskub1.jawatans',
            'aircraft.paskub2.jawatans',
            'aircraft.paskub3.jawatans',
            'aircraft.paskub4.jawatans'
        )->where('id',$id)->first();

        $request->request->add(['readiness_id' => $id]);
        if ($request->wantsJson()) {
            return $this->history->jsGrid($request);
        }

        return view('readiness.v2.show', compact('data', 'id'));
    }

    public function print(Request $request, $id)
    {
        $data = $this->readiness->getQuery()->with(
            'pengkalan',
            'pegawai_operasi.jawatans',
            'pegawai_bertugas.jawatans',
            'bowser.jawatans',
            'opsroom.jawatans',
            'pemandu.jawatans',
            'pemandu_oc.jawatans',
            'pengelia.jawatans',
            'aircraft.pesawat',
            'aircraft.komander.jawatans',
            'aircraft.pilot.jawatans',
            'aircraft.engineer.jawatans',
            'aircraft.aqm1.jawatans',
            'aircraft.aqm2.jawatans',
            'aircraft.ketua_paskub.jawatans',
            'aircraft.paskub1.jawatans',
            'aircraft.paskub2.jawatans',
            'aircraft.paskub3.jawatans',
            'aircraft.paskub4.jawatans'
        )->where('id',$id)->first();

        return view('readiness.print', compact('data', 'id'));
    }

    public function history(Request $request, $id)
    {
        $data = $this->history->getQuery()->with(
            'pengkalan',
            'pegawai_operasi.jawatans',
            'pegawai_bertugas.jawatans',
            'bowser.jawatans',
            'opsroom.jawatans',
            'pemandu.jawatans',
            'pemandu_oc.jawatans',
            'pengelia.jawatans',
            'aircraft.pesawat',
            'aircraft.komander.jawatans',
            'aircraft.pilot.jawatans',
            'aircraft.engineer.jawatans',
            'aircraft.aqm1.jawatans',
            'aircraft.aqm2.jawatans',
            'aircraft.ketua_paskub.jawatans',
            'aircraft.paskub1.jawatans',
            'aircraft.paskub2.jawatans',
            'aircraft.paskub3.jawatans',
            'aircraft.paskub4.jawatans'
        )->where('id',$id)->first();



        return view('readiness.v2.history', compact('data'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $data = $this->readiness->find($id);

        $pengkalans = $this->pengkalan->getJsGridCategory();
        $pegawais = $this->pegawai->getQuery()->with('jawatans')->get();
        $pesawats = $this->pesawat->getJsGridCategory();

        return view('readiness.v2.form', compact('pengkalans', 'pegawais', 'pesawats', 'data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $input = $request->all();
        $input['updated_by'] = $user->id;
        $input['date'] = Carbon::parse($input['date']);
        $readiness =  $this->readiness->update($id, $input);

        if ($request->pesawat_id) {
            DB::table('readiness_aircraft')->where('readiness_id', $id)->delete();
            foreach ($request->pesawat_id as $key => $value) {
                ReadinessAircraft::create(
                    [
                        'readiness_id' => $readiness->id,
                        'pesawat_id' => $request->pesawat_id[$key] ?? null,
                        'lokasi_terkini' => $request->lokasi_terkini[$key] ?? '-',
                        'komander_id' => $request->komander_id[$key] != '-' ? $request->komander_id[$key] : null,
                        'pilot_id' => $request->pilot_id[$key] != '-' ? $request->pilot_id[$key] : null,
                        'engineer_id' => $request->engineer_id[$key] != '-' ? $request->engineer_id[$key] : null,
                        'aqm1_id' => $request->aqm1_id[$key] != '-' ? $request->aqm1_id[$key] : null,
                        'aqm2_id' => $request->aqm2_id[$key] != '-' ? $request->aqm2_id[$key] : null,
                        'ketua_paskub_id' => $request->ketua_paskub_id[$key] != '-' ? $request->ketua_paskub_id[$key] : null,
                        'paskub1_id' => $request->paskub1_id[$key] != '-' ? $request->paskub1_id[$key] : null,
                        'paskub2_id' => $request->paskub2_id[$key] != '-' ? $request->paskub2_id[$key] : null,
                        'paskub3_id' => $request->paskub3_id[$key] != '-' ? $request->paskub3_id[$key] : null,
                        'paskub4_id' => $request->paskub4_id[$key] != '-' ? $request->paskub4_id[$key] : null,
                    ]
                );
            }
        }

        $input2 = $request->all();
        $input2['updated_by'] = $user->id;
        $input2['readiness_id'] = $readiness->id;
        $input2['date'] = Carbon::parse($input['date']);
        $history =  $this->history->create($input2);

        if ($request->pesawat_id) {
            foreach ($request->pesawat_id as $key => $value) {
                ReadinessAircraftHistory::create(
                    [
                        'readiness_id' => $history->id,
                        'pesawat_id' => $request->pesawat_id[$key] ?? null,
                        'lokasi_terkini' => $request->lokasi_terkini[$key] ?? '-',
                        'komander_id' => $request->komander_id[$key] != '-' ? $request->komander_id[$key] : null,
                        'pilot_id' => $request->pilot_id[$key] != '-' ? $request->pilot_id[$key] : null,
                        'engineer_id' => $request->engineer_id[$key] != '-' ? $request->engineer_id[$key] : null,
                        'aqm1_id' => $request->aqm1_id[$key] != '-' ? $request->aqm1_id[$key] : null,
                        'aqm2_id' => $request->aqm2_id[$key] != '-' ? $request->aqm2_id[$key] : null,
                        'ketua_paskub_id' => $request->ketua_paskub_id[$key] != '-' ? $request->ketua_paskub_id[$key] : null,
                        'paskub1_id' => $request->paskub1_id[$key] != '-' ? $request->paskub1_id[$key] : null,
                        'paskub2_id' => $request->paskub2_id[$key] != '-' ? $request->paskub2_id[$key] : null,
                        'paskub3_id' => $request->paskub3_id[$key] != '-' ? $request->paskub3_id[$key] : null,
                        'paskub4_id' => $request->paskub4_id[$key] != '-' ? $request->paskub4_id[$key] : null,
                    ]
                );
            }
        }

        return redirect()->route('aircrew_readiness.index')->withMessage('Aircraft Readiness berjaya dikemaskini.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->readiness->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Aircraft Readiness berjaya dipadam.');
        }
    }
}
