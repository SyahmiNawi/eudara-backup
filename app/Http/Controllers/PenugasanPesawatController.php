<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Brief;
use App\Models\Catatan;
use App\Models\AnakKapal;
use App\Jobs\BriefEmailJob;
use App\Models\TugasPesawat;
use Illuminate\Http\Request;
use App\Models\PermohonanLog;
use Illuminate\Support\Carbon;
use App\Jobs\PenugasanEmailJob;
use App\Models\DepartureArrival;
use App\Models\PenugasanPesawat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PenugasanRequest;
use App\Models\Repository\LogsRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\PenugasanPesawatRepository;

class PenugasanPesawatController extends Controller
{
    protected $permohonan;
    protected $penugasan_pesawat;
    protected $logs;

    public function __construct(
        PermohonanRepository $permohonan,
        LogsRepository $logs,
        PenugasanPesawatRepository $penugasan_pesawat
    ){
        $this->permohonan = $permohonan;
        $this->logs = $logs;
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
            return $this->penugasan_pesawat->jsGrid($request);
        }

        return view('penugasan.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = $request->route('id');
        $permohonan = $this->permohonan->getQuery()->where('id', $request->route('id'))->with(
            'agensi',
            'negeri',
            'pemohon.jawatans',
            'penugasan',
            'penugasan_pesawat'
        )->first();

        if(isset($permohonan->penugasan_pesawat->id))
        {
            return redirect()->route('penugasan_pesawat.edit', $permohonan->penugasan_pesawat->id);
        }

        return view('penugasan.form', compact('id', 'permohonan'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PenugasanRequest $request)
    {
        $penugasan_pesawat = PenugasanPesawat::create([
            'permohonan_id' => $request->route('id'),
            'maklumat' => $request->maklumat,
            'laporan_darat' => $request->laporan_darat ? 1 : 0,
            'cipta_pegawai_id' => Auth::user()->id
        ]);

        if($request->pesawat)
        {
            foreach ($request->pesawat as $key => $value) {
                $pesawat = TugasPesawat::create(
                    [
                        'penugasan_pesawat_id' => $penugasan_pesawat->id,
                        'pesawat_id' => $request->pesawat[$key],
                        'rujukan_pegawai_id' => $request->rujukan_pegawai[$key]
                    ]);

                $brief = Brief::create([
                    'tugas_pesawat_id' => $pesawat->id
                ]);
            }
        }

        if($request->tarikh_departure)
        {
            foreach ($request->tarikh_departure as $key => $value) {
                DepartureArrival::create(
                    [
                        'penugasan_pesawat_id' => $penugasan_pesawat->id,
                        'tarikh' => $request->tarikh_departure[$key],
                        'departure_do' => $request->departure_do[$key],
                        'departure_dc' => $request->departure_dc[$key],
                        'departure_lokasi' => $request->departure_lokasi[$key],
                        'departure_pax' => $request->departure_pax[$key],
                        'arrival_do' => $request->arrival_do[$key],
                        'arrival_dc' => $request->arrival_dc[$key],
                        'arrival_lokasi' => $request->arrival_lokasi[$key],
                        'arrival_pax' => $request->arrival_pax[$key]
                    ]);
            }
        }

        if($request->maklumat_kpd)
        {
            foreach ($request->maklumat_kpd as $key => $value) {
                Catatan::create(
                    [
                        'penugasan_pesawat_id' => $penugasan_pesawat->id,
                        'maklumat_kpd' => $request->maklumat_kpd[$key],
                        'penerima' => $request->penerima[$key],
                        'kwt' => $request->kwt[$key],
                        'diberitahu' => $request->diberitahu[$key]
                    ]);
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $request->route('id'),
            'pengguna_id' => Auth::user()->id,
            'message' => 'Penugasan Pesawat dicipta oleh '
        ]);

        $permohonan = $this->permohonan->find($penugasan_pesawat->permohonan_id);
        $ketua_pgou = User::withRole('ketua_pgou')->get();
        foreach ($ketua_pgou as $key => $value) {
            PenugasanEmailJob::dispatch($permohonan, $value, 'Permohonan baru telah dihantar untuk tindakan pihak Tuan/Puan :
<b>Kelulusan</b>.', 0);
        }

        return redirect()->route('penugasan_pesawat.show', $request->route('id'))->withMessage('Penugasan Pesawat berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $id = $request->route('id');
        $permohonan = $this->permohonan->getQuery()->where('id', $request->route('id'))->with(
            'agensi',
            'negeri',
            'pemohon.jawatans',
            'penugasan',
            'penugasan_pesawat'
        )->first();
        
        if(isset($permohonan->penugasan_pesawat->id))
        {
            $penugasan = $this->penugasan_pesawat->getQuery()->where('permohonan_id', $request->route('id'))->with(
                'permohonan.agensi',
                'permohonan.negeri',
                'permohonan.pemohon.jawatans',
                'permohonan.penugasan',
                'pesawat.pesawat',
                'pesawat.brief',
                'pesawat.pegawai',
                'departure_arrival',
                'catatan'
            )->first();

            $logs = $this->logs->getQuery()->where('permohonan_id', $penugasan->permohonan_id)->with('user.jawatans')->orderBy('created_at', 'desc')->take(20)->get();

            return view('penugasan.view', compact('penugasan', 'logs'));
        }

        return redirect()->route('penugasan_pesawat.create', $id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $penugasan_pesawat = $this->penugasan_pesawat->find($id);
        $permohonan = $this->permohonan->getQuery()->where('id', $penugasan_pesawat->permohonan_id)->with(
            'agensi',
            'negeri',
            'pemohon.jawatans',
            'penugasan'
        )->first();

        return view('penugasan.form', compact('penugasan_pesawat', 'permohonan'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PenugasanRequest $request, $id)
    {
        $penugasan_pesawat = $this->penugasan_pesawat->find($id);
        if($request->laporan_darat)
        {
            $this->penugasan_pesawat->update($id, ['laporan_darat' => 1, 'maklumat' => $request->maklumat]);
        } else {
            $this->penugasan_pesawat->update($id, ['laporan_darat' => 0, 'maklumat' => $request->maklumat]);
        }


        if($request->pesawat)
        {
            $pesawat = DB::table('tugas_pesawat')->where('penugasan_pesawat_id', $id)->pluck('id');
            
            foreach ($pesawat as $key => $value) {
                if(!in_array($value, $request->pesawat_id)){
                    $pesawat = DB::table('tugas_pesawat')->where('id', $value)->delete();
                }
            }

            foreach ($request->pesawat as $key => $value) {
                $pesawat = TugasPesawat::updateOrCreate(
                    [
                        'id' => $request->pesawat_id[$key]
                    ],
                    [
                        'penugasan_pesawat_id' => $id,
                        'pesawat_id' => $request->pesawat[$key],
                        'rujukan_pegawai_id' => $request->rujukan_pegawai[$key]
                    ]);

                $brief = Brief::where('tugas_pesawat_id', $pesawat->id)->first();
                if(!isset($brief))
                {
                    Brief::create([
                        'tugas_pesawat_id' => $pesawat->id
                    ]);
                }
            }
        } else {
            DB::table('tugas_pesawat')->where('penugasan_pesawat_id', $id)->delete();
        }

        if($request->tarikh_departure)
        {
            DB::table('departure_arrival')->where('penugasan_pesawat_id', $id)->delete();
            foreach ($request->tarikh_departure as $key => $value) {
                DepartureArrival::create(
                    [
                        'penugasan_pesawat_id' => $id,
                        'tarikh' => $request->tarikh_departure[$key],
                        'departure_do' => $request->departure_do[$key],
                        'departure_dc' => $request->departure_dc[$key],
                        'departure_lokasi' => $request->departure_lokasi[$key],
                        'departure_pax' => $request->departure_pax[$key],
                        'arrival_do' => $request->arrival_do[$key],
                        'arrival_dc' => $request->arrival_dc[$key],
                        'arrival_lokasi' => $request->arrival_lokasi[$key],
                        'arrival_pax' => $request->arrival_pax[$key]
                    ]);
            }
        }

        if($request->maklumat_kpd)
        {
            DB::table('catatan')->where('penugasan_pesawat_id', $id)->delete();
            foreach ($request->maklumat_kpd as $key => $value) {
                Catatan::create(
                    [
                        'penugasan_pesawat_id' => $id,
                        'maklumat_kpd' => $request->maklumat_kpd[$key],
                        'penerima' => $request->penerima[$key],
                        'kwt' => $request->kwt[$key],
                        'diberitahu' => $request->diberitahu[$key]
                    ]);
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $penugasan_pesawat->permohonan_id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Penugasan Pesawat dikemaskini oleh '
        ]);

        return redirect()->route('penugasan_pesawat.show', $penugasan_pesawat->permohonan_id)->withMessage('Penugasan Pesawat berjaya diubah.');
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

    public function lulus($id)
    {
        $penugasan_pesawat = $this->penugasan_pesawat->update($id, [
            'status' => 1,
            'sah_pegawai_id' => Auth::user()->id,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $penugasan_pesawat->permohonan_id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Penugasan Pesawat dilulus oleh '
        ]);

        $permohonan = $this->permohonan->getQuery()->where('id', $penugasan_pesawat->permohonan_id)->with('penugasan_pesawat.pesawat.pegawai')->first();

        $this->sendEmail($permohonan, 'dilulus.', 1, $id);

        return redirect()->route('penugasan_pesawat.show', $permohonan->id)->withMessage('Penugasan Pesawat dilulus.');
    }

    public function tidak_lulus($id)
    {
        $penugasan_pesawat = $this->penugasan_pesawat->update($id, [
            'status' => 2,
            'sah_pegawai_id' => Auth::user()->id,
        ]);

        PermohonanLog::create([
            'permohonan_id' => $penugasan_pesawat->permohonan_id,
            'pengguna_id' => Auth::user()->id,
            'message' => 'Penugasan Pesawat tidak dilulus oleh '
        ]);

        $permohonan = $this->permohonan->getQuery()->where('id', $penugasan_pesawat->permohonan_id)->with('penugasan_pesawat.pesawat.pegawai')->first();

        $this->sendEmail($permohonan, 'tidak dilulus.', 2, $id);

        return redirect()->route('penugasan_pesawat.show', ['id' => $id])->withMessage('Penugasan Pesawat tidak dilulus.');
    }

    public function sendEmail($permohonan, $message, $status, $id)
    {
        $pendaftaran = $permohonan->no_permohonan;

        $pgou = User::withRole('pgou')->get();
        $kpgou = User::withRole('ketua_pgou')->get();

        foreach ($pgou as $key => $value) {
            PenugasanEmailJob::dispatch($permohonan, $value, 'Penugasan Pesawat '. $pendaftaran .' ' .$message, $status);
        }

        foreach ($kpgou as $key => $value) {
            PenugasanEmailJob::dispatch($permohonan, $value, 'Penugasan Pesawat '. $pendaftaran .' ' .$message, $status);
        }

        
        if($status == 1)
        {
            foreach ($permohonan->penugasan_pesawat->pesawat as $key => $pesawat) {
                BriefEmailJob::dispatch($permohonan, $pesawat->pegawai, 'Penugasan Pesawat '. $pendaftaran .' telah diluluskan, anda ditugaskan untuk melengkapkan Mission Brief ', $pesawat->id);
            }
        }

    }

    function print($id)
    {
        $penugasan = $this->penugasan_pesawat->getQuery()->with(
            'pesawat.pesawat',
            'pesawat.pegawai',
            'pesawat.brief.crew.user',
            'permohonan.pengkalan',
            'departure_arrival',
            'catatan',
            'cipta_pegawai',
            'sah_pegawai'
        )->where('id',$id)->first();
        
        return view('penugasan.print', compact('penugasan'));
    }
}
