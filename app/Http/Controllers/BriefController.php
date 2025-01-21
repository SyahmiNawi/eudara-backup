<?php

namespace App\Http\Controllers;

use App\Models\Brief;
use App\Models\AnakKapal;
use Illuminate\Http\Request;
use App\Models\PermohonanLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Repository\LogsRepository;
use App\Models\Repository\BriefRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\TugasPesawatRepository;

class BriefController extends Controller
{
    protected $tugas_pesawat;
    protected $permohonan;
    protected $mission_brief;
    protected $logs;

    public function __construct(
        TugasPesawatRepository $tugas_pesawat,
        PermohonanRepository $permohonan,
        BriefRepository $mission_brief,
        LogsRepository $logs
    ){
        $this->permohonan = $permohonan;
        $this->logs = $logs;
        $this->tugas_pesawat = $tugas_pesawat;
        $this->mission_brief = $mission_brief;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->mission_brief->jsGrid($request);
        }

        return view('brief.v2.index');
    }

    public function list(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->mission_brief->jsGrid2($request, $request->route('id'));
        }

        $data = $this->tugas_pesawat->getQuery()->where('penugasan_pesawat_id', $request->route('id'))->with('penugasan_pesawat.permohonan')->first();
        return view('brief.v2.index_sub', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = $request->route('id');
        $tugas_pesawat = $this->tugas_pesawat->getQuery()->where('id', $id)->with('pesawat', 'penugasan_pesawat.permohonan.lokasi', 'brief', 'pesawat', 'penugasan_pesawat.permohonan.pengkalan')->first();

        if(isset($tugas_pesawat->brief->id) && $tugas_pesawat->brief->new == 1){
            return redirect()->route('mission_brief.show', $tugas_pesawat->id);
        }

        return redirect()->route('mission_brief.edit', $tugas_pesawat->brief->id);

        // $permohonan = $this->permohonan->getQuery()->where('id', $tugas_pesawat->penugasan_pesawat->permohonan->id)->with(
        //     'agensi',
        //     'negeri',
        //     'pemohon.jawatans',
        //     'penugasan',
        //     'penugasan_pesawat'
        // )->first();


        // return view('brief.v2.form', compact('id', 'permohonan', 'tugas_pesawat'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $tugas_pesawat = $this->tugas_pesawat->getQuery()->where('id', $request->tugas_pesawat_id)->with('brief')->first();

        if($tugas_pesawat->brief == null)
        {
            $brief = $this->mission_brief->create($request->all());
            if($request->crew_id)
            {
                foreach ($request->crew_id as $key => $value) {
                    AnakKapal::create(
                        [
                            'mission_brief_id' => $brief->id,
                            'crew_id' => $request->crew_id[$key],
                            'catatan' => $request->catatan_crew[$key]
                        ]);
                }
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $tugas_pesawat->penugasan_pesawat->permohonan_id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Mission Brief ' . $tugas_pesawat->pesawat->nama_pesawat . ' dicipta oleh '
        ]);

        return redirect()->route('mission_brief.show', $tugas_pesawat->id)->withMessage('Mission Brief berjaya dicipta');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $brief = $this->mission_brief->getQuery()->where('tugas_pesawat_id', $id)->with(
            'crew',
            'tugas_pesawat.pesawat',
            'tugas_pesawat.pegawai',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.pemohon',
            'tugas_pesawat.penugasan_pesawat.permohonan.agensi',
            'tugas_pesawat.penugasan_pesawat.permohonan.negeri',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan',
            'tugas_pesawat.penugasan_pesawat.departure_arrival'
        )->first();

        $logs = $this->logs->getQuery()->where('permohonan_id', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)->with('user.jawatans')->orderBy('created_at', 'desc')->take(20)->get();

        return view('brief.v2.view', compact('brief', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $brief = $this->mission_brief->getQuery()->where('id', $id)->with('tugas_pesawat.penugasan_pesawat.permohonan.lokasi', 'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan', 'tugas_pesawat.pesawat', 'crew', 'tugas_pesawat.penugasan_pesawat.departure_arrival','tugas_pesawat.pegawai')->first();
        $permohonan = $this->permohonan->getQuery()->where('id', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)->with(
            'agensi',
            'negeri',
            'pemohon.jawatans',
            'penugasan',
            'penugasan_pesawat'
        )->first();

        return view('brief.v2.form', compact('brief', 'permohonan'));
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
        $input = $request->all();
        $input['new'] = 1;
        $input['kemaskini_pegawai_id'] = Auth::user()->id;
        $brief = $this->mission_brief->update($id, $input);

        // if($request->crew_id)
        // {
        //     DB::table('anak_kapal')->where('mission_brief_id', $id)->delete();
        //     foreach ($request->crew_id as $key => $value) {
        //         AnakKapal::create(
        //             [
        //                 'mission_brief_id' => $brief->id,
        //                 'crew_id' => $request->crew_id[$key],
        //                 'catatan' => $request->catatan_crew[$key]
        //             ]);
        //     }
        // }

        $mission_brief = $this->mission_brief->getQuery()->where('id', $id)->with('tugas_pesawat.penugasan_pesawat', 'tugas_pesawat.pesawat')->first();

        PermohonanLog::create([
            'permohonan_id' => $mission_brief->tugas_pesawat->penugasan_pesawat->permohonan_id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Mission Brief ' . $mission_brief->tugas_pesawat->pesawat->nama_pesawat . ' dikemaskini oleh '
        ]);

        return redirect()->route('mission_brief.show', $mission_brief->tugas_pesawat->id)->withMessage('Mission Brief berjaya diubah');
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

    public function crew($id)
    {
        $brief = $this->mission_brief->getQuery()->where('tugas_pesawat_id', $id)->with(
            'tugas_pesawat.pesawat',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.pemohon',
            'tugas_pesawat.penugasan_pesawat.permohonan.agensi',
            'tugas_pesawat.penugasan_pesawat.permohonan.negeri',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan'
        )->first();

        $logs = $this->logs->getQuery()->where('permohonan_id', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)->with('user.jawatans')->orderBy('created_at', 'desc')->take(20)->get();

        return view('brief.v2.crew', compact('brief', 'logs'));
    }

    public function crew_update(Request $request, $id)
    {
        DB::table('anak_kapal')->where('mission_brief_id', $id)->delete();
        if($request->crew_id)
        {
            foreach ($request->crew_id as $key => $value) {
                if($request->crew_id[$key] > 1)
                {
                    AnakKapal::create(
                    [
                        'mission_brief_id' => $id,
                        'crew_id' => $request->crew_id[$key],
                        'catatan' => $request->catatan_crew[$key]
                    ]);
                }
            }
        }

        return redirect()->route('penugasan_pesawat.show', $request->permohonan)->withMessage('Crew Dikemaskini');
    }

    public function print($id)
    {
        $brief = $this->mission_brief->getQuery()->where('id', $id)->with(
            'crew',
            'pegawai',
            'tugas_pesawat.pesawat',
            'tugas_pesawat.pegawai',
            'tugas_pesawat.penugasan_pesawat.permohonan.penugasan',
            'tugas_pesawat.penugasan_pesawat.permohonan.pemohon',
            'tugas_pesawat.penugasan_pesawat.permohonan.agensi',
            'tugas_pesawat.penugasan_pesawat.permohonan.negeri',
            'tugas_pesawat.penugasan_pesawat.permohonan.lokasi',
            'tugas_pesawat.penugasan_pesawat.permohonan.pengkalan',
            'tugas_pesawat.penugasan_pesawat.departure_arrival'
        )->first();

        // return $brief;
        return view('brief.print', compact('brief'));
    }
}
