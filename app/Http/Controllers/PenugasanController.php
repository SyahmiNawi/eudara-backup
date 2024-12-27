<?php

namespace App\Http\Controllers;

use App\Models\Repository\PenugasanKategoriRepository;
use Illuminate\Http\Request;
use App\Models\Repository\PenugasanRepository;

class PenugasanController extends Controller
{
    protected $penugasan;
    protected $kategori;

    public function __construct(PenugasanKategoriRepository $kategori, PenugasanRepository $penugasan){
        $this->penugasan = $penugasan;
        $this->kategori = $kategori;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $kategori = $this->kategori->getJsGridCategory();

        if ($request->wantsJson()) {
            return $this->penugasan->jsGrid($request);
        }

        return view('settings.v2.penugasan', compact('kategori'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->penugasan->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Penugasan has been successfully added.');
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
        $this->penugasan->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Penugasan has been successfully edited.');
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
        $this->penugasan->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Penugasan has been successfully deleted.');
        }
    }
}
