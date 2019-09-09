<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\KasualtiRepository;
use App\Models\Repository\PermohonanRepository;

class KasualtiController extends Controller
{
    protected $permohonan;
    protected $kasualti;

    public function __construct(
        PermohonanRepository $permohonan,
        KasualtiRepository $kasualti
    ){
        $this->permohonan = $permohonan;
        $this->kasualti = $kasualti;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->kasualti->jsGrid($request, $request->route('id'));
        }

        $permohonan = $this->permohonan->getQuery()->where('id', $request->route('id'))->with('penugasan')->first();


        return view('casualties.index', compact('permohonan'));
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
        $kasualti = $this->kasualti->create($input);

        if ($request->wantsJson()) {
            return response()->success('Kasualti berjaya ditambah.');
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
        $kasualti = $this->kasualti->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Kasualti berjaya diubah.');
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
        $this->kasualti->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Kasualti berjaya dipadam.');
        }  
    }
}
