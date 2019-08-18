<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\KategoriPenggunaRepository;

class KategoriPenggunaController extends Controller
{
    protected $kategori_pengguna;

    public function __construct(KategoriPenggunaRepository $kategori_pengguna){
        $this->kategori_pengguna = $kategori_pengguna;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->kategori_pengguna->jsGrid($request);
        }

        return view('settings.kategori_pengguna');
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
        $kategori_pengguna = $this->kategori_pengguna->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Kategori has been successfully added.');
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
        $kategori_pengguna = $this->kategori_pengguna->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Kategori has been successfully edited.');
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
        $this->kategori_pengguna->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Kategori has been successfully deleted.');
        }    
    }
}
