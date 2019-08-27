<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use App\Models\AnakKapal;
use App\Models\TugasPesawat;
use Illuminate\Http\Request;
use App\Models\DepartureArrival;
use App\Models\PenugasanPesawat;
use Illuminate\Support\Facades\DB;
use App\Models\Repository\PermohonanRepository;

class PenugasanPesawatController extends Controller
{
    protected $permohonan;
    protected $penugasan_pesawat;

    public function __construct(
        PermohonanRepository $permohonan,
        PenugasanPesawat $penugasan_pesawat
    ){
        $this->permohonan = $permohonan;
        $this->penugasan_pesawat = $penugasan_pesawat;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('penugasan.form');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = $request->route('id');
        $permohonan = $this->permohonan->getQuery()->where('id', $request->route('id'))->with('penugasan_pesawat')->first();
        if($permohonan->penugasan_pesawat)
        {
            return redirect()->route('penugasan_pesawat.edit', $permohonan->penugasan_pesawat->id);
        }

        return view('penugasan.form', compact('id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $penugasan_pesawat = PenugasanPesawat::create([
            'permohonan_id' => $request->route('id')
        ]);

        if($request->pesawat)
        {
            foreach ($request->pesawat as $key => $value) {
                TugasPesawat::create(
                    [
                        'penugasan_pesawat_id' => $penugasan_pesawat->id,
                        'pesawat_id' => $request->pesawat[$key],
                        'rujukan_pegawai_id' => $request->rujukan_pegawai[$key]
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

        if($request->catatan)
        {
            foreach ($request->catatan as $key => $value) {
                Catatan::create(
                    [
                        'penugasan_pesawat_id' => $penugasan_pesawat->id,
                        'catatan' => $request->catatan[$key],
                        'maklumat_kpd' => $request->maklumat_kpd[$key],
                        'penerima' => $request->penerima[$key],
                        'kwt' => $request->kwt[$key],
                        'diberitahu' => $request->diberitahu[$key]
                    ]);
            }
        }

        if($request->crew_id)
        {
            foreach ($request->crew_id as $key => $value) {
                AnakKapal::create(
                    [
                        'penugasan_pesawat_id' => $penugasan_pesawat->id,
                        'crew_id' => $request->crew_id[$key],
                        'catatan' => $request->catatan_crew[$key]
                    ]);
            }
        }

        return redirect()->route('permohonan.show', $request->route('id'))->withMessage('Penugasan Pesawat berjaya dicipta.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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

        return view('penugasan.form', compact('penugasan_pesawat'));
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
        $penugasan_pesawat = $this->penugasan_pesawat->find($id);

        if($request->pesawat)
        {
            DB::table('tugas_pesawat')->where('penugasan_pesawat_id', $id)->delete();
            foreach ($request->pesawat as $key => $value) {
                TugasPesawat::create(
                    [
                        'penugasan_pesawat_id' => $id,
                        'pesawat_id' => $request->pesawat[$key],
                        'rujukan_pegawai_id' => $request->rujukan_pegawai[$key]
                    ]);
            }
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

        if($request->catatan)
        {
            DB::table('catatan')->where('penugasan_pesawat_id', $id)->delete();
            foreach ($request->catatan as $key => $value) {
                Catatan::create(
                    [
                        'penugasan_pesawat_id' => $id,
                        'catatan' => $request->catatan[$key],
                        'maklumat_kpd' => $request->maklumat_kpd[$key],
                        'penerima' => $request->penerima[$key],
                        'kwt' => $request->kwt[$key],
                        'diberitahu' => $request->diberitahu[$key]
                    ]);
            }
        }

        if($request->crew_id)
        {
            DB::table('anak_kapal')->where('penugasan_pesawat_id', $id)->delete();
            foreach ($request->crew_id as $key => $value) {
                AnakKapal::create(
                    [
                        'penugasan_pesawat_id' => $id,
                        'crew_id' => $request->crew_id[$key],
                        'catatan' => $request->catatan_crew[$key]
                    ]);
            }
        }

        return redirect()->route('permohonan.show', $penugasan_pesawat->permohonan_id)->withMessage('Penugasan Pesawat berjaya diubah.');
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
}
