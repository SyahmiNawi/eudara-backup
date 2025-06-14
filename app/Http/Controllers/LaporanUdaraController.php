<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FlyingCrew;
use App\Models\FlightDetail;
use Illuminate\Http\Request;
use App\Models\PermohonanLog;
use App\Jobs\LaporanSiapEmailJob;
use Illuminate\Support\Facades\DB;
use App\Models\Repository\LogsRepository;
use App\Models\Repository\BriefRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\LaporanUdaraRepository;
use App\Models\Repository\PenugasanPesawatRepository;

class LaporanUdaraController extends Controller
{
    protected $permohonan;
    protected $penugasan_pesawat;
    protected $logs;
    protected $udara;
    protected $brief;

    public function __construct(
        PermohonanRepository $permohonan,
        LaporanUdaraRepository $udara,
        LogsRepository $logs,
        PenugasanPesawatRepository $penugasan_pesawat,
        BriefRepository $brief
    ){
        $this->permohonan = $permohonan;
        $this->logs = $logs;
        $this->brief = $brief;
        $this->udara = $udara;
        $this->penugasan_pesawat = $penugasan_pesawat;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->udara->jsGrid($request);
        }

        return view('laporan.udara.v2.index');
    }

    public function list(Request $request)
    {
        $brief = $this->brief->getQuery()->where('id', $request->route('id'))->with('tugas_pesawat.penugasan_pesawat.permohonan')->first();
        $permohonan = $brief->tugas_pesawat->penugasan_pesawat->permohonan;

        if ($request->wantsJson()) {
            return $this->udara->jsGrid2($request, $request->route('id'));
        }

        return view('laporan.udara.v2.index_sub', compact('permohonan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = $request->route('id');

        $brief = $this->brief->getQuery()->where('id', $id)->with(
            'crew.user',
            'tugas_pesawat.pesawat',
            'tugas_pesawat.pegawai',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan'
        )->first();

        return view('laporan.udara.v2.form', compact('id', 'brief'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // get id from route
        $brief_id = $request->route('id');
        $input = $request->all();
        $input['mission_brief_id'] = $brief_id;

        $laporan_udara = $this->udara->create($input);

        $brief = $this->brief->getQuery()->where('id', $laporan_udara->mission_brief_id)->with('crew', 'tugas_pesawat.pegawai', 'tugas_pesawat.penugasan_pesawat.permohonan', 'tugas_pesawat.pesawat')->first();

        $pic = $brief->tugas_pesawat->pegawai->id ?? null;

        foreach ($brief->crew as $key => $crew) {
            if($pic != $crew->id)
            {
                FlyingCrew::create([
                    'user_id' => $crew->crew_id,
                    'laporan_udara_id' => $laporan_udara->id,
                    'hour' => $laporan_udara->flying_hour,
                    'mission_date' => \Carbon\Carbon::parse($request->date)
                ]);
            }
        }

        if($request->actual_date)
        {
            foreach ($request->actual_date as $key => $value) {
                FlightDetail::create(
                    [
                        'laporan_udara_id' => $laporan_udara->id,
                        'actual_date' => $request->actual_date[$key],
                        'actual_time' => $request->actual_time[$key],
                        'flight_time' => $request->flight_time[$key],
                        'route' => $request->route[$key],
                        'pax' => $request->pax[$key],
                        'freight_detail' => $request->freight_detail[$key]
                    ]);
            }
        }

        FlyingCrew::create([
            'user_id' => $pic,
            'laporan_udara_id' => $laporan_udara->id,
            'hour' => $laporan_udara->flying_hour,
            'mission_date' => \Carbon\Carbon::parse($request->date),
            'type' => 1
        ]);

        PermohonanLog::create([
            'permohonan_id' => $brief->tugas_pesawat->penugasan_pesawat->permohonan->id,
            'pengguna_id' => \Auth::user()->id,
            'message' => 'Laporan Udara '. $brief->tugas_pesawat->pesawat->nama_pesawat.' dicipta oleh '
        ]);

        //email ke ketua pgou pilot dah isi laporan udara
        $kpgou = User::withRole('ketua_pgou')->get();
        $permohonan = $brief->tugas_pesawat->penugasan_pesawat->permohonan;
        foreach ($kpgou as $key => $value) {
            LaporanSiapEmailJob::dispatch($permohonan, $value, 'Laporan Udara bagi permohonan '.$permohonan->no_permohonan, $laporan_udara->id, \Auth::user(), 1);
        }

        return redirect()->route('laporan_udara.show', $laporan_udara->mission_brief_id)->withMessage('Laporan Udara berjaya dicipta');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $brief = $this->brief->getQuery()->where('id', $id)->with(
            'laporan_udara.flight',
            'crew.user',
            'tugas_pesawat.pesawat',
            'tugas_pesawat.pegawai',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan'
        )->first();

        if(!isset($brief->laporan_udara->id))
        {
            return redirect()->route('laporan_udara.create', $brief->id);
        }

        $logs = $this->logs->getQuery()->where('permohonan_id', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)->with('user.jawatans')->orderBy('created_at', 'desc')->take(20)->get();

        return view('laporan.udara.v2.view', compact('id', 'brief', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $udara = $this->udara->find($id);

        $brief = $this->brief->getQuery()->where('id', $udara->mission_brief_id)->with(
            'laporan_udara',
            'crew.user',
            'tugas_pesawat.pesawat',
            'tugas_pesawat.pegawai',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan'
        )->first();



        return view('laporan.udara.v2.form', compact('brief'));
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
        $laporan_udara = $this->udara->update($id, $request->all());

        $brief = $this->brief->getQuery()->where('id', $laporan_udara->mission_brief_id)->with('crew', 'tugas_pesawat.pegawai', 'tugas_pesawat.penugasan_pesawat.permohonan', 'tugas_pesawat.pesawat')->first();

        $pic = $brief->tugas_pesawat->pegawai->id;
        FlyingCrew::where('laporan_udara_id', $laporan_udara->id)->delete();
        foreach ($brief->crew as $key => $crew) {
            if($pic != $crew->id)
            {
                FlyingCrew::create([
                    'user_id' => $crew->crew_id,
                    'laporan_udara_id' => $laporan_udara->id,
                    'hour' => $laporan_udara->flying_hour,
                    'mission_date' => \Carbon\Carbon::parse($request->date)
                ]);
            }
        }

        FlyingCrew::create([
            'user_id' => $pic,
            'laporan_udara_id' => $laporan_udara->id,
            'hour' => $laporan_udara->flying_hour,
            'mission_date' => \Carbon\Carbon::parse($request->date),
            'type' => 1
        ]);


        if($request->actual_date)
        {
            DB::table('flight_detail')->where('laporan_udara_id', $laporan_udara->id)->delete();
            foreach ($request->actual_date as $key => $value) {
                FlightDetail::create(
                    [
                        'laporan_udara_id' => $laporan_udara->id,
                        'actual_date' => $request->actual_date[$key],
                        'actual_time' => $request->actual_time[$key],
                        'flight_time' => $request->flight_time[$key],
                        'route' => $request->route[$key],
                        'pax' => $request->pax[$key],
                        'freight_detail' => $request->freight_detail[$key]
                    ]);
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $brief->tugas_pesawat->penugasan_pesawat->permohonan->id,
            'pengguna_id' => \Auth::user()->id,
            'message' => 'Laporan Udara '. $brief->tugas_pesawat->pesawat->nama_pesawat.' dikemaskini oleh '
        ]);

        return redirect()->route('laporan_udara.show', $laporan_udara->mission_brief_id)->withMessage('Laporan Udara berjaya dikemaskini');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    function cetak($id)
    {
        $brief = $this->brief->getQuery()->where('id', $id)->with(
            'laporan_udara',
            'crew.user',
            'tugas_pesawat.pesawat',
            'tugas_pesawat.pegawai',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan'
        )->first();

        return view('laporan.udara.cetak', compact('brief'));
    }
}
