<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Mangsa;
use App\Models\Jentera;
use App\Models\Peralatan;
use App\Models\PegawaiDarat;
use Illuminate\Http\Request;
use App\Models\PermohonanLog;
use App\Jobs\LaporanSiapEmailJob;
use Illuminate\Support\Facades\DB;
use App\Models\Repository\LogsRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\LaporanDaratRepository;

class LaporanDaratController extends Controller
{
    protected $permohonan;
    protected $penugasan_pesawat;
    protected $logs;
    protected $darat;
    protected $brief;

    public function __construct(
        PermohonanRepository $permohonan,
        LaporanDaratRepository $darat,
        LogsRepository $logs
    ){
        $this->permohonan = $permohonan;
        $this->logs = $logs;
        $this->darat = $darat;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->darat->jsGrid($request);
        }

        return view('laporan.darat.v2.index');
    }

    public function list()
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = $request->route('id');

        $permohonan = $this->permohonan->getQuery()->where('id', $id)->with(
            'penugasan',
            'lokasi',
            'pengkalan',
            'pemohon.negeris'
        )->first();

        return view('laporan.darat.v2.form', compact('id', 'permohonan'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $id = $request->route('id');
        $laporan = $this->darat->create([
            'permohonan_id' => $id,
            'user_id' => \Auth::user()->id,
            'keterangan' => $request->keterangan ?? null
        ]);

        if($request->jenis){
            foreach ($request->jenis as $key => $value) {
                Jentera::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'jenis' => $request->jenis[$key],
                        'kuantiti' => $request->kuantiti_jentera[$key] ?? 0,
                        'catatan' => $request->catatan_jentera[$key] ?? '-'
                    ]);
            }
        }

        if($request->peralatan){
            foreach ($request->peralatan as $key => $value) {
                Peralatan::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'peralatan' => $request->peralatan[$key],
                        'kuantiti' => $request->kuantiti_peralatan[$key] ?? 0,
                        'catatan' => $request->catatan_peralatan[$key] ?? '-'
                    ]);
            }
        }

        if($request->nama_pegawai){
            foreach ($request->nama_pegawai as $key => $value) {
                PegawaiDarat::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'nama' => $request->nama_pegawai[$key],
                        'tugas' => $request->tugas[$key] ?? '-',
                        'catatan' => $request->catatan_pegawai[$key] ?? '-'
                    ]);
            }
        }

        if($request->nama_mangsa){
            foreach ($request->nama_mangsa as $key => $value) {
                Mangsa::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'nama' => $request->nama_mangsa[$key],
                        'umur' => $request->umur[$key] ?? 0,
                        'jantina' => $request->jantina[$key] ?? '-',
                        'catatan' => $request->catatan_mangsa[$key] ?? '-'
                    ]);
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $id,
            'pengguna_id' => \Auth::user()->id,
            'message' => 'Laporan Pasukan Khas Udara dicipta oleh '
        ]);

        //email ke ketua pgou pilot dah isi laporan udara
        $kpgou = User::withRole('ketua_pgou')->get();
        $permohonan = $this->permohonan->getQuery()->where('id', $id)->first();
        foreach ($kpgou as $key => $value) {
            LaporanSiapEmailJob::dispatch($permohonan, $value, 'Laporan Operasi Khas Udara bagi permohonan '.$permohonan->no_permohonan, $laporan->id, \Auth::user(), 2);
        }

        return redirect()->route('laporan_darat.show', $id)->withMessage('Laporan Pasukan Khas Udara berjaya dicipta');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $laporan = $this->darat->getQuery()->where('permohonan_id', $id)->with(
            'jentera',
            'mangsa',
            'pegawai',
            'peralatan',
            'permohonan.penugasan',
            'permohonan.lokasi',
            'permohonan.pengkalan',
            'permohonan.pemohon.negeris'
        )->first();

        if(!isset($laporan->id)){
            return redirect()->route('laporan_darat.create', $id);
        }

        $logs = $this->logs->getQuery()->where('permohonan_id', $laporan->permohonan->id)->with('user.jawatans')->orderBy('created_at', 'desc')->take(20)->get();

        return view('laporan.darat.v2.view', compact('laporan', 'logs'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $laporan = $this->darat->getQuery()->where('id', $id)->first();

        $permohonan = $this->permohonan->getQuery()->where('id', $laporan->permohonan_id)->with(
            'penugasan',
            'lokasi',
            'pengkalan',
            'pemohon.negeris',
            'laporan_darat'
        )->first();

        return view('laporan.darat.v2.form', compact('permohonan'));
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
        $laporan = $this->darat->update($id, $request->all());

        if($request->jenis){
            DB::table('jentera')->where('laporan_darat_id', $laporan->id)->delete();
            foreach ($request->jenis as $key => $value) {
                Jentera::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'jenis' => $request->jenis[$key],
                        'kuantiti' => $request->kuantiti_jentera[$key] ?? 0,
                        'catatan' => $request->catatan_jentera[$key] ?? '-'
                    ]);
            }
        }

        if($request->peralatan){
            DB::table('peralatan')->where('laporan_darat_id', $laporan->id)->delete();
            foreach ($request->peralatan as $key => $value) {
                Peralatan::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'peralatan' => $request->peralatan[$key],
                        'kuantiti' => $request->kuantiti_peralatan[$key] ?? 0,
                        'catatan' => $request->catatan_peralatan[$key] ?? '-'
                    ]);
            }
        }

        if($request->nama_pegawai){
            DB::table('pegawai_darat')->where('laporan_darat_id', $laporan->id)->delete();
            foreach ($request->nama_pegawai as $key => $value) {
                PegawaiDarat::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'nama' => $request->nama_pegawai[$key],
                        'tugas' => $request->tugas[$key] ?? '-',
                        'catatan' => $request->catatan_pegawai[$key] ?? '-'
                    ]);
            }
        }

        if($request->nama_mangsa){
            DB::table('mangsa')->where('laporan_darat_id', $laporan->id)->delete();
            foreach ($request->nama_mangsa as $key => $value) {
                Mangsa::create(
                    [
                        'laporan_darat_id' => $laporan->id,
                        'nama' => $request->nama_mangsa[$key],
                        'umur' => $request->umur[$key] ?? 0,
                        'jantina' => $request->jantina[$key] ?? '-',
                        'catatan' => $request->catatan_mangsa[$key] ?? '-'
                    ]);
            }
        }

        PermohonanLog::create([
            'permohonan_id' => $laporan->permohonan_id,
            'pengguna_id' => \Auth::user()->id,
            'message' => 'Laporan Pasukan Khas Udara dikemaskini oleh '
        ]);

        return redirect()->route('laporan_darat.show', $laporan->permohonan_id)->withMessage('Laporan Pasukan Khas Udara berjaya dikemaskini');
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
        $laporan = $this->darat->getQuery()->where('permohonan_id', $id)->with(
            'jentera',
            'mangsa',
            'pegawai',
            'peralatan',
            'permohonan.penugasan',
            'permohonan.lokasi',
            'permohonan.pengkalan',
            'permohonan.pemohon.negeris'
        )->first();

        return view('laporan.darat.cetak', compact('laporan'));
    }
}
