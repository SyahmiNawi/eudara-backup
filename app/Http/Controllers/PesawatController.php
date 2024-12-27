<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repository\PesawatRepository;

class PesawatController extends Controller
{
    protected $pesawat;

    public function __construct(PesawatRepository $pesawat){
        $this->pesawat = $pesawat;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return $this->pesawat->jsGrid($request);
        }

        return view('settings.v2.pesawat');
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
        $pesawat = $this->pesawat->create($request->all());

        if ($request->wantsJson()) {
            return response()->success('Pesawat has been successfully added.');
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
        $pesawat = $this->pesawat->update($id, $request->all());

        if ($request->wantsJson()) {
            return response()->success('Pesawat has been successfully edited.');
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
        $this->pesawat->delete($id);

        if ($request->wantsJson()) {
            return response()->success('Pesawat has been successfully deleted.');
        }
    }
}
