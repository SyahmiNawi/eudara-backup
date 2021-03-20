<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\PenumpangRepository;
use App\Models\Repository\PermohonanRepository;

class PenumpangController extends Controller
{
    protected $permohonan;
    protected $penumpang;

    public function __construct(
        PermohonanRepository $permohonan,
        PenumpangRepository $penumpang
    ){
        $this->permohonan = $permohonan;
        $this->penumpang = $penumpang;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->penumpang->jsGridCombine($request, $request->route('id'));
        }

        $permohonan = $this->permohonan->getQuery()->where('id', $request->route('id'))->with('penugasan')->first();


        return view('passangers.index', compact('permohonan'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $input['permohonan_id'] = $request->route('id');
        $penumpang = $this->penumpang->create($input);

        if ($request->wantsJson()) {
            return response()->success('Penumpang berjaya ditambah.');
        }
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
        //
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
        $penumpang = $this->penumpang->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Penumpang berjaya diubah.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $this->penumpang->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Penumpang berjaya dipadam.');
        }  
    }

    public function pengisytiharan(Request $request)
    {
        $permohonan = $this->permohonan->getQuery()->where('id',$request->route('id'))->with('penugasan', 'penumpang','kasualti', 'penugasan_pesawat.departure_arrival', 'penugasan_pesawat.pesawat.pesawat')->first();
        return view('passangers.pengisytiharan', compact('permohonan'));
    }

    public function pelepasan(Request $request)
    {
        $permohonan = $this->permohonan->getQuery()->where('id',$request->route('id'))->with('penugasan', 'penumpang', 'kasualti', 'penugasan_pesawat.departure_arrival', 'penugasan_pesawat.pesawat.pesawat')->first();

        return view('passangers.pelepasan', compact('permohonan'));
    }

    public function pengisytiharan_en(Request $request)
    {
        $permohonan = $this->permohonan->getQuery()->where('id',$request->route('id'))->with('penugasan', 'penumpang','kasualti', 'penugasan_pesawat.departure_arrival', 'penugasan_pesawat.pesawat.pesawat')->first();
        return view('passangers.pengisytiharan_en', compact('permohonan'));
    }

    public function pelepasan_en(Request $request)
    {
        $permohonan = $this->permohonan->getQuery()->where('id',$request->route('id'))->with('penugasan', 'penumpang', 'kasualti', 'penugasan_pesawat.departure_arrival', 'penugasan_pesawat.pesawat.pesawat')->first();

        return view('passangers.pelepasan_en', compact('permohonan'));
    }
}
