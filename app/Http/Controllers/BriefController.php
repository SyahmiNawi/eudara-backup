<?php

namespace App\Http\Controllers;

use App\Models\Brief;
use Illuminate\Http\Request;
use App\Models\Repository\BriefRepository;
use App\Models\Repository\PermohonanRepository;
use App\Models\Repository\TugasPesawatRepository;

class BriefController extends Controller
{
    protected $tugas_pesawat;
    protected $permohonan;
    protected $mission_brief;

    public function __construct(
        TugasPesawatRepository $tugas_pesawat,
        PermohonanRepository $permohonan,
        BriefRepository $mission_brief
    ){
        $this->permohonan = $permohonan;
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

        return view('brief.index');
    }

    public function list()
    {
        return view('brief.form');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $id = $request->route('id');
        $tugas_pesawat = $this->tugas_pesawat->getQuery()->where('id', $id)->with('penugasan_pesawat.permohonan', 'brief')->first();

        if(isset($tugas_pesawat->brief->id)){
            return redirect()->route('mission_brief.edit', $tugas_pesawat->brief->id);
        }

        $permohonan = $this->permohonan->getQuery()->where('id', $tugas_pesawat->penugasan_pesawat->permohonan->id)->with(
            'agensi',
            'negeri',
            'pemohon.jawatans',
            'penugasan',
            'penugasan_pesawat'
        )->first();
        return view('brief.form', compact('id', 'permohonan', 'tugas_pesawat'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $tugas_pesawat = $this->tugas_pesawat->getQuery()->where('id', $request->tugas_pesawat_id)->with('penugasan_pesawat')->first();

        return redirect()->route('penugasan_pesawat.show', $tugas_pesawat->penugasan_pesawat->permohonan_id);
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
        $brief = $this->mission_brief->getQuery()->where('id', $id)->with('tugas_pesawat.penugasan_pesawat.permohonan')->first();
        $permohonan = $this->permohonan->getQuery()->where('id', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)->with(
            'agensi',
            'negeri',
            'pemohon.jawatans',
            'penugasan',
            'penugasan_pesawat'
        )->first();

        return view('brief.form', compact('brief', 'permohonan'));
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
        //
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
