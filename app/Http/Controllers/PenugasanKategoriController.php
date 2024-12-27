<?php

namespace App\Http\Controllers;

use App\Models\Repository\PenugasanKategoriRepository;
use Illuminate\Http\Request;

class PenugasanKategoriController extends Controller
{
    protected $kategori;
    public function __construct(PenugasanKategoriRepository $kategori){
        $this->kategori = $kategori;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->kategori->jsGrid($request);
        }

        return view('settings.v2.penugasan_kategori');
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
        $this->kategori->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Penugasan Kategori has been successfully added.');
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
        $this->kategori->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Penugasan Kategori has been successfully edited.');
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
        $this->kategori->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Penugasan Kategori has been successfully deleted.');
        }
    }
}
